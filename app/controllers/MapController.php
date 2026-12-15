<?php
declare(strict_types=1);

require_once __DIR__ . '/controller.php';
require_once __DIR__ . '/../model/Usuario.php';

/**
 * Controlador para la vista del mapa de donantes.
 *
 * Renderiza la vista Tailwind con Leaflet y configuración del mapa.
 */
class MapController extends Controller
{
    /**
     * Muestra el mapa centrado en la ubicación guardada del usuario.
     *
     * @return void
     */
    public function index(): void
    {
        $usuario = (new Usuario())->find($_SESSION['user']['id']);
        $lat = (float)($usuario['Latitud'] ?? 0);
        $lng = (float)($usuario['Longitud'] ?? 0);
        $tieneUbicacion = $lat != 0.0 || $lng != 0.0;

        $mapConfig = [
            // Sin ubicación guardada se muestra Buenos Aires.
            'center' => $tieneUbicacion ? ['lat' => $lat, 'lng' => $lng] : ['lat' => -34.6037, 'lng' => -58.3816],
            'tieneUbicacion' => $tieneUbicacion,
            'zoom' => 14,
            'radius' => 2.5,
            'radiusMin' => 0.5,
            'radiusMax' => 5,
            'radiusStep' => 0.5,
            // Datos de ejemplo: todavía no salen de la base.
            'businesses' => [
                ['nombre' => 'Supermercado El Molino', 'distancia' => '820 m', 'detalle' => '5 productos disponibles', 'estado' => 'online'],
                ['nombre' => 'Supermercado La Esquina', 'distancia' => '950 m', 'detalle' => '10 productos disponibles', 'estado' => 'online'],
                ['nombre' => 'Supermercado Don Pedro', 'distancia' => '1.4 km', 'detalle' => 'Sin stock', 'estado' => 'offline'],
            ],
        ];

        $this->render('statics.map', compact('mapConfig'));
    }

    /**
     * Guarda la ubicación actual que envía el navegador.
     *
     * @return void
     */
    public function guardarUbicacion(): void
    {
        $lat = Usuario::coordenada($_POST['latitud'] ?? '', 90);
        $lng = Usuario::coordenada($_POST['longitud'] ?? '', 180);

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && $lat !== null && $lng !== null) {
            (new Usuario())->update($_SESSION['user']['id'], ['Latitud' => $lat, 'Longitud' => $lng]);
        }

        $this->redirect('index.php?controller=Map&action=index');
    }
}
