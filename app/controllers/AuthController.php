<?php
declare(strict_types=1);

require_once __DIR__ . '/controller.php';
require_once __DIR__ . '/../model/Usuario.php';
require_once __DIR__ . '/../model/codigo_verificacion.php';
require_once __DIR__ . '/../core/correo.php';

/**
 * Registro, inicio de sesión, recuperación de contraseña y cierre de sesión.
 */
class AuthController extends Controller
{
    private const LOGIN = 'index.php?controller=Auth&action=login';
    private const REGISTRO = 'index.php?controller=Auth&action=register';
    private const RECUPERAR = 'index.php?controller=Auth&action=recuperar';
    private const RESTABLECER = 'index.php?controller=Auth&action=restablecer';

    public function login(): void
    {
        $action = 'index.php?controller=Auth&action=authenticate';
        $registerUrl = self::REGISTRO;
        $forgotUrl = self::RECUPERAR;

        $this->render('auth.login', compact('action', 'registerUrl', 'forgotUrl'));
    }

    public function register(): void
    {
        $action = 'index.php?controller=Auth&action=store';
        $loginUrl = self::LOGIN;

        $this->render('auth.register', compact('action', 'loginUrl'));
    }

    public function authenticate(): void
    {
        $this->soloPost(self::LOGIN);

        $usuario = (new Usuario())->findByEmail($this->campo('email'));

        if (!$usuario || (string)$usuario['activo'] !== '1' || !password_verify((string)($_POST['password'] ?? ''), $usuario['Contraseña'])) {
            $this->volver(self::LOGIN, 'Email o contraseña incorrectos.');
        }

        $this->iniciarSesion((int)$usuario['id_usuario'], $usuario['Nombre'], $usuario['rol']);
    }

    public function store(): void
    {
        $this->soloPost(self::REGISTRO);

        $nombre = $this->campo('username');
        $email = $this->campo('email');
        $password = (string)($_POST['password'] ?? '');
        $rol = $this->campo('rol');
        $telefono = $this->campo('telefono');

        if ($nombre === '' || $telefono === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->volver(self::REGISTRO, 'Completá nombre, un email válido y teléfono.');
        }

        if (!Usuario::passwordValida($password)) {
            $this->volver(self::REGISTRO, Usuario::REGLA_PASSWORD);
        }

        // El rol admin no se puede elegir desde el formulario.
        if (!in_array($rol, ['donante', 'receptor'], true)) {
            $this->volver(self::REGISTRO, 'Elegí un rol.');
        }

        $direccion = [
            'nom_calle' => $this->campo('calle'),
            'num_calle' => $this->campo('numero'),
            'piso' => $this->campo('piso'),
            'departamento' => $this->campo('departamento'),
            'entre_calles' => $this->campo('entre_calles'),
            'ciudad' => $this->campo('ciudad'),
            'provincia' => $this->campo('provincia'),
            'codigo_postal' => $this->campo('codigo_postal'),
        ];
        $obligatorios = array_diff_key($direccion, ['piso' => 1, 'departamento' => 1]);

        if (in_array('', $obligatorios, true) || !ctype_digit($direccion['num_calle']) || strlen($direccion['num_calle']) > 6) {
            $this->volver(self::REGISTRO, 'Completá la dirección. El número de calle va solo con dígitos.');
        }

        $perfil = [];
        foreach ($rol === 'donante' ? ['nom_comercial', 'CUIT'] : ['nom_institucion', 'num_renacom', 'responsable'] as $campo) {
            $perfil[$campo] = $this->campo($campo);
        }

        if (in_array('', $perfil, true)) {
            $this->volver(self::REGISTRO, 'Completá los datos de tu rol.');
        }

        $usuarios = new Usuario();

        if ($usuarios->findByEmail($email)) {
            $this->volver(self::REGISTRO, 'Ya existe una cuenta con ese email.');
        }

        // Si no se permitió la ubicación, se guarda 0.
        $id = $usuarios->registrar(
            $nombre, $email, $password, $rol, $telefono,
            Usuario::coordenada($_POST['latitud'] ?? '', 90) ?? 0.0,
            Usuario::coordenada($_POST['longitud'] ?? '', 180) ?? 0.0,
            $direccion, $perfil
        );

        enviar_correo($email, 'Bienvenido a DonAppetit', "Hola $nombre, tu cuenta de $rol fue creada correctamente.");
        $_SESSION['flash'] = ['ok' => true, 'texto' => 'Cuenta creada. Te enviamos un correo de confirmación.'];

        $this->iniciarSesion($id, $nombre, $rol);
    }

    public function recuperar(): void
    {
        $this->render('auth.recuperar');
    }

    public function enviarCodigo(): void
    {
        $this->soloPost(self::RECUPERAR);

        $usuario = (new Usuario())->findByEmail($this->campo('email'));

        if (!$usuario) {
            $this->volver(self::RECUPERAR, 'No existe una cuenta con ese email.');
        }

        $codigo = (string)random_int(100000, 999999);
        (new CodigoVerificacion())->generar((int)$usuario['id_usuario'], $codigo);
        enviar_correo($usuario['Email'], 'Código de recuperación', "Tu código es $codigo. Vence en 10 minutos.");
        $_SESSION['recupero'] = (int)$usuario['id_usuario'];

        $this->volver(self::RESTABLECER, 'Te enviamos un código al correo.', true);
    }

    public function restablecer(): void
    {
        if (!isset($_SESSION['recupero'])) {
            $this->redirect(self::RECUPERAR);
        }

        $this->render('auth.restablecer');
    }

    public function guardarNueva(): void
    {
        $this->soloPost(self::RECUPERAR);

        $id = $_SESSION['recupero'] ?? null;

        if ($id === null) {
            $this->redirect(self::RECUPERAR);
        }

        $password = (string)($_POST['password'] ?? '');

        if (!Usuario::passwordValida($password)) {
            $this->volver(self::RESTABLECER, Usuario::REGLA_PASSWORD);
        }

        if (!(new CodigoVerificacion())->usar($id, $this->campo('codigo'))) {
            $this->volver(self::RESTABLECER, 'El código es incorrecto o venció.');
        }

        (new Usuario())->cambiarPassword($id, $password);
        unset($_SESSION['recupero']);

        $this->volver(self::LOGIN, 'Contraseña modificada. Ya podés iniciar sesión.', true);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->redirect(self::LOGIN);
    }

    private function campo(string $nombre): string
    {
        return trim((string)($_POST[$nombre] ?? ''));
    }

    private function soloPost(string $url): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->redirect($url);
        }
    }

    private function iniciarSesion(int $id, string $nombre, string $rol): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $id, 'name' => $nombre, 'rol' => $rol];

        $this->redirect('index.php?controller=Home&action=index');
    }
}
