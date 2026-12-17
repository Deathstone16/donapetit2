<?php
declare(strict_types=1);

require_once __DIR__ . '/controller.php';
require_once __DIR__ . '/../model/Usuario.php';
require_once __DIR__ . '/../model/Stock.php';
require_once __DIR__ . '/../model/Notificacion.php';

/**
 * Mapa de donantes con productos disponibles (Leaflet y OpenStreetMap).
 */
class MapController extends Controller
{
    private const MAPA = 'index.php?controller=Map&action=index';

    public function index(): void
    {
        $id = (int)$_SESSION['user']['id'];
        $usuario = (new Usuario())->find($id);
        $tieneUbicacion = Usuario::tieneUbicacion($usuario);
        $negocios = [];

        foreach ((new Stock())->disponibles() as $item) {
            $donante = (int)$item['id_donante'];

            if ($donante === $id || !Usuario::tieneUbicacion($item)) {
                continue;
            }

            $negocios[$donante] ??= [
                'id' => $donante,
                'nombre' => $item['nom_comercial'],
                'lat' => (float)$item['Latitud'],
                'lng' => (float)$item['Longitud'],
                'km' => $tieneUbicacion ? round(Usuario::distanciaKm($usuario, $item), 1) : null,
                'productos' => 0,
            ];
            $negocios[$donante]['productos']++;
        }

        usort($negocios, static fn($a, $b) => $a['km'] <=> $b['km']);
        $radio = (new Notificacion())->radioDe($id);

        $mapConfig = [
            // Sin ubicación guardada se muestra la ciudad de Corrientes.
            'center' => $tieneUbicacion
                ? ['lat' => (float)$usuario['Latitud'], 'lng' => (float)$usuario['Longitud']]
                : ['lat' => -27.4692, 'lng' => -58.8306],
            'tieneUbicacion' => $tieneUbicacion,
            'zoom' => 13,
            'radius' => $radio,
            'radiusMin' => 0.5,
            'radiusMax' => max(20, $radio),
            'radiusStep' => 0.5,
            'businesses' => $negocios,
        ];

        $this->render('statics.map', compact('mapConfig'));
    }

    /** Productos disponibles de un negocio elegido en el mapa. */
    public function negocio(): void
    {
        $items = (new Stock())->disponibles((int)($_GET['id'] ?? 0));

        if (!$items) {
            $this->volver(self::MAPA, 'Ese negocio no tiene productos disponibles.');
        }

        $donante = (new Usuario())->find($items[0]['id_donante']);

        $this->render('statics.negocio', compact('items', 'donante'));
    }

    public function guardarUbicacion(): void
    {
        $lat = Usuario::coordenada($_POST['latitud'] ?? '', 90);
        $lng = Usuario::coordenada($_POST['longitud'] ?? '', 180);

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || $lat === null || $lng === null) {
            $this->redirect(self::MAPA);
        }

        (new Usuario())->update($_SESSION['user']['id'], ['Latitud' => $lat, 'Longitud' => $lng]);
        $this->volver(self::MAPA, 'Ubicación guardada.', true);
    }
}
