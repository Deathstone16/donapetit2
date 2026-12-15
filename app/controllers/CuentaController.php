<?php
declare(strict_types=1);

require_once __DIR__ . '/controller.php';
require_once __DIR__ . '/../model/Usuario.php';

/**
 * Acciones sobre la cuenta del usuario que inicio sesion.
 */
class CuentaController extends Controller
{
    private const URL = 'index.php?controller=Cuenta&action=cambiarPassword';

    public function cambiarPassword(): void
    {
        $this->render('auth.cambiar_password');
    }

    public function guardarPassword(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->redirect(self::URL);
        }

        $nueva = (string)($_POST['nueva'] ?? '');
        $usuarios = new Usuario();
        $usuario = $usuarios->find($_SESSION['user']['id']);

        if (!$usuario || !password_verify((string)($_POST['actual'] ?? ''), $usuario['Contraseña'])) {
            $this->volver(self::URL, 'La contraseña actual no es correcta.');
        }

        if (!Usuario::passwordValida($nueva)) {
            $this->volver(self::URL, Usuario::REGLA_PASSWORD);
        }

        if ($nueva !== (string)($_POST['repetida'] ?? '')) {
            $this->volver(self::URL, 'Las contraseñas nuevas no coinciden.');
        }

        $usuarios->cambiarPassword((int)$usuario['id_usuario'], $nueva);
        session_regenerate_id(true);

        $this->volver(self::URL, 'Contraseña actualizada.', true);
    }
}
