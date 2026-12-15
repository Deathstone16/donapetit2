<?php
declare(strict_types=1);

require_once __DIR__ . '/controller.php';
require_once __DIR__ . '/../model/Notificacion.php';

/**
 * Avisos del receptor y su radio de interés.
 */
class NotificacionController extends Controller
{
    private const URL = 'index.php?controller=Notificacion&action=index';

    public function index(): void
    {
        $avisos = new Notificacion();
        $id = (int)$_SESSION['user']['id'];
        $radio = $avisos->radioDe($id);
        $lista = $avisos->leer($id);

        $this->render('home.notificaciones', compact('lista', 'radio'));
    }

    public function guardarRadio(): void
    {
        $km = filter_var($_POST['radio'] ?? '', FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0.5, 'max_range' => 100]]);

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || $km === false) {
            $this->volver(self::URL, 'El radio va de 0.5 a 100 km.');
        }

        (new Notificacion())->guardarRadioDe((int)$_SESSION['user']['id'], $km);
        $this->volver(self::URL, 'Radio guardado.', true);
    }
}
