<?php
declare(strict_types=1);

require_once __DIR__ . '/controller.php';
require_once __DIR__ . '/../model/Usuario.php';

/**
 * Controlador de autenticación: login y registro.
 *
 * Provee acciones para renderizar los formularios de acceso y registro
 * utilizando las vistas Tailwind existentes en app/view/auth.
 */
class AuthController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión.
     *
     * @return void
     */
    public function login(): void
    {
        $action = 'index.php?controller=Auth&action=authenticate';
        $registerUrl = 'index.php?controller=Auth&action=register';
        $forgotUrl = '#';
        $error = $this->tomarError();

        $this->render('auth.login', compact('action', 'registerUrl', 'forgotUrl', 'error'));
    }

    /**
     * Muestra el formulario de registro de usuario.
     *
     * @return void
     */
    public function register(): void
    {
        $action = 'index.php?controller=Auth&action=store';
        $loginUrl = 'index.php?controller=Auth&action=login';
        $error = $this->tomarError();

        $this->render('auth.register', compact('action', 'loginUrl', 'error'));
    }

    /**
     * Procesa el inicio de sesión (simulado/placeholder).
     * Implementación mínima: establece usuario en sesión y redirige.
     *
     * @return void
     */
    public function authenticate(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->redirect('index.php?controller=Auth&action=login');
        }

        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $usuario = (new Usuario())->findByEmail($email);

        if (!$usuario || (string)$usuario['activo'] !== '1' || !password_verify($password, $usuario['Contraseña'])) {
            $this->volverConError('login', 'Email o contraseña incorrectos.');
        }

        $this->iniciarSesion((int)$usuario['id_usuario'], $usuario['Nombre'], $usuario['rol']);
    }

    /**
     * Procesa el registro (simulado/placeholder).
     * En un caso real, persistiría en la base y validaría datos.
     *
     * @return void
     */
    public function store(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->redirect('index.php?controller=Auth&action=register');
        }

        $nombre = trim((string)($_POST['username'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $rol = (string)($_POST['rol'] ?? '');
        $direccion = trim((string)($_POST['calle'] ?? ''));

        if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            $this->volverConError('register', 'Completá nombre, un email válido y una contraseña de al menos 8 caracteres.');
        }

        // El rol admin no se puede elegir desde el formulario.
        if (!in_array($rol, ['donante', 'receptor'], true)) {
            $this->volverConError('register', 'Elegí un rol.');
        }

        if (!preg_match('/^(.+?)\s+(\d{1,6})$/u', $direccion, $partes)) {
            $this->volverConError('register', 'En "Calle y numero" poné la calle seguida del número, por ejemplo: San Martin 123.');
        }

        $telefono = trim((string)($_POST['telefono'] ?? ''));
        $campos = $rol === 'donante'
            ? ['nom_comercial', 'CUIT']
            : ['nom_institucion', 'num_renacom', 'responsable'];
        $perfil = [];

        foreach ($campos as $campo) {
            $perfil[$campo] = trim((string)($_POST[$campo] ?? ''));
        }

        if ($telefono === '' || in_array('', $perfil, true)) {
            $this->volverConError('register', 'Completá el teléfono y los datos de tu rol.');
        }

        $usuarios = new Usuario();

        if ($usuarios->findByEmail($email)) {
            $this->volverConError('register', 'Ya existe una cuenta con ese email.');
        }

        // Si no se permitió la ubicación, o llega un valor fuera de rango, se guarda 0.
        $latitud = Usuario::coordenada($_POST['latitud'] ?? '', 90) ?? 0.0;
        $longitud = Usuario::coordenada($_POST['longitud'] ?? '', 180) ?? 0.0;

        $id = $usuarios->registrar(
            $nombre, $email, $password, $rol, $partes[1], (int)$partes[2],
            $latitud, $longitud, $telefono, $perfil
        );

        $this->iniciarSesion($id, $nombre, $rol);
    }

    private function iniciarSesion(int $id, string $nombre, string $rol): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $id, 'name' => $nombre, 'rol' => $rol];

        $this->redirect('index.php?controller=Home&action=index');
    }

    private function volverConError(string $accion, string $mensaje): void
    {
        $_SESSION['auth_error'] = $mensaje;
        $this->redirect('index.php?controller=Auth&action=' . $accion);
    }

    private function tomarError(): ?string
    {
        $error = $_SESSION['auth_error'] ?? null;
        unset($_SESSION['auth_error']);

        return $error;
    }

    /**
     * Cierra la sessi��n actual y redirige al login.
     */
    public function logout(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        $this->redirect('index.php?controller=Auth&action=login');
    }
}
