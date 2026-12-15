<?php
declare(strict_types=1);

require_once __DIR__ . '/controller.php';
require_once __DIR__ . '/../model/Usuario.php';

/**
 * Acciones sobre la cuenta del usuario que inicio sesion.
 */
class CuentaController extends Controller
{
    public function cambiarPassword(): void
    {
        $mensaje = $_SESSION['cuenta_mensaje'] ?? null;
        unset($_SESSION['cuenta_mensaje']);

        $this->render('auth.cambiar_password', compact('mensaje'));
    }

    public function guardarPassword(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->redirect('index.php?controller=Cuenta&action=cambiarPassword');
        }

        $actual = (string)($_POST['actual'] ?? '');
        $nueva = (string)($_POST['nueva'] ?? '');
        $repetida = (string)($_POST['repetida'] ?? '');

        $usuarios = new Usuario();
        $usuario = $usuarios->find($_SESSION['user']['id']);

        if (!$usuario || !password_verify($actual, $usuario['Contraseña'])) {
            $this->volver(false, 'La contraseña actual no es correcta.');
        }

        if (strlen($nueva) < 8) {
            $this->volver(false, 'La contraseña nueva debe tener al menos 8 caracteres.');
        }

        if ($nueva !== $repetida) {
            $this->volver(false, 'Las contraseñas nuevas no coinciden.');
        }

        $usuarios->cambiarPassword((int)$usuario['id_usuario'], $nueva);
        session_regenerate_id(true);

        $this->volver(true, 'Contraseña actualizada.');
    }

    private function volver(bool $ok, string $texto): void
    {
        $_SESSION['cuenta_mensaje'] = ['ok' => $ok, 'texto' => $texto];
        $this->redirect('index.php?controller=Cuenta&action=cambiarPassword');
    }
}
