<?php
declare(strict_types=1);

require_once __DIR__ . '/controller.php';
require_once __DIR__ . '/../model/Producto.php';
require_once __DIR__ . '/../model/Unidad.php';
require_once __DIR__ . '/../model/Categoria.php';
require_once __DIR__ . '/../model/Stock.php';
require_once __DIR__ . '/../model/Notificacion.php';

/**
 * Productos disponibles del donante y catálogo que administra el admin.
 */
class ProductoController extends Controller
{
    private const MIOS = 'index.php?controller=Producto&action=index';
    private const CATALOGO = 'index.php?controller=Producto&action=catalogo';

    /** Lo que cargó el donante que inició sesión. */
    public function index(): void
    {
        $items = (new Stock())->listado((int)$_SESSION['user']['id']);
        $sinUbicacion = !Usuario::tieneUbicacion((new Usuario())->find($_SESSION['user']['id']));

        $this->render('products.index', compact('items', 'sinUbicacion'));
    }

    public function create(): void
    {
        $this->formulario(null);
    }

    public function edit(): void
    {
        $this->formulario($this->propio($_GET['id'] ?? 0));
    }

    public function store(): void
    {
        $this->guardar(null);
    }

    public function update(): void
    {
        $this->guardar($this->propio($_POST['id'] ?? 0));
    }

    public function destroy(): void
    {
        $this->soloPost(self::MIOS);
        (new Stock())->delete($this->propio($_POST['id'] ?? 0)['id_stock']);
        $this->volver(self::MIOS, 'Producto eliminado.', true);
    }

    public function catalogo(): void
    {
        $productos = Producto::all(500, 0);
        usort($productos, static fn($a, $b) => strcasecmp($a['nom_producto'], $b['nom_producto']));
        $editar = isset($_GET['id']) ? (new Producto())->encontrarPorId($_GET['id']) : null;
        $unidades = (new Unidad())->activas();
        $categorias = (new Categoria())->todas();

        $this->render('admin.catalogo_de_productos', compact('productos', 'editar', 'unidades', 'categorias'));
    }

    /** Alta o modificación de un producto del catálogo. */
    public function guardarCatalogo(): void
    {
        $this->soloPost(self::CATALOGO);

        $id = (int)($_POST['id'] ?? 0);
        $nombre = trim((string)($_POST['nombre'] ?? ''));
        $unidad = trim((string)($_POST['unidad'] ?? ''));
        $categorias = array_column((new Categoria())->todas(), 'nombre', 'id');
        $categoria = (int)($_POST['categoria'] ?? 0);

        if ($nombre === '' || mb_strlen($nombre) > 80 || !in_array($unidad, array_column((new Unidad())->activas(), 'abreviatura'), true) || !isset($categorias[$categoria])) {
            $this->volver(self::CATALOGO, 'Completá nombre, categoría y unidad.');
        }

        foreach (Producto::all(1000, 0) as $otro) {
            if ($otro['id_producto'] !== $id && mb_strtolower($otro['nom_producto']) === mb_strtolower($nombre)) {
                $this->volver(self::CATALOGO, 'Ya existe un producto con ese nombre.');
            }
        }

        $producto = new Producto();

        if ($id > 0) {
            $producto->actualizarProducto($id, $nombre, $unidad, null, null, null, null, $categoria, $categorias[$categoria]);
        } else {
            $producto->crear($nombre, $unidad, null, null, null, 'DISPONIBLE', $categoria, $categorias[$categoria]);
        }

        $this->volver(self::CATALOGO, 'Catálogo actualizado.', true);
    }

    public function eliminarCatalogo(): void
    {
        $this->soloPost(self::CATALOGO);

        try {
            (new Producto())->eliminarPorId((int)($_POST['id'] ?? 0));
        } catch (\PDOException $e) {
            $this->volver(self::CATALOGO, 'No se puede eliminar: hay donantes con ese producto cargado.');
        }

        $this->volver(self::CATALOGO, 'Producto eliminado del catálogo.', true);
    }

    private function formulario(?array $item): void
    {
        $catalogo = Producto::all(1000, 0);
        usort($catalogo, static fn($a, $b) => strcasecmp($a['nom_producto'], $b['nom_producto']));

        $this->render('products.product_load', compact('item', 'catalogo'));
    }

    private function guardar(?array $item): void
    {
        $this->soloPost(self::MIOS);

        $donante = (int)$_SESSION['user']['id'];
        $formulario = 'index.php?controller=Producto&action=' . ($item ? 'edit&id=' . $item['id_stock'] : 'create');
        $producto = (new Producto())->encontrarPorId((int)($_POST['producto'] ?? 0));
        $cantidad = filter_var($_POST['cantidad'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100000]]);
        $vencimiento = trim((string)($_POST['vencimiento'] ?? ''));
        $fecha = \DateTime::createFromFormat('Y-m-d', $vencimiento);

        if (!$producto || $cantidad === false) {
            $this->volver($formulario, 'Elegí un producto del catálogo y una cantidad entera mayor que cero.');
        }

        if (!$fecha || $fecha->format('Y-m-d') !== $vencimiento || $vencimiento < date('Y-m-d')) {
            $this->volver($formulario, 'La fecha de vencimiento no puede estar vacía ni ser anterior a hoy.');
        }

        $stock = new Stock();
        $stock->asegurarDonante($donante);
        $datos = [
            'id_producto' => $producto['id_producto'],
            'cantidad' => $cantidad,
            'fecha_vencimiento' => $vencimiento,
            'descripcion' => mb_substr(trim((string)($_POST['descripcion'] ?? '')), 0, 255),
            'update_at' => date('Y-m-d H:i:s'),
        ];

        if ($item) {
            $stock->update($item['id_stock'], $datos);
            $this->volver(self::MIOS, 'Producto actualizado.', true);
        }

        $stock->insert($datos + ['id_donante' => $donante, 'create_at' => date('Y-m-d H:i:s')]);

        $avisados = (new Notificacion())->publicar(
            $donante,
            $stock->listado($donante)[0]['nom_comercial'],
            "$cantidad {$producto['unidad']} de {$producto['nom_producto']}"
        );

        $this->volver(self::MIOS, "Producto publicado. Receptores avisados: $avisados.", true);
    }

    /** El registro pedido, solo si es del donante que inició sesión. */
    private function propio($id): array
    {
        $item = (new Stock())->find((int)$id);

        if (!$item || (int)$item['id_donante'] !== (int)$_SESSION['user']['id']) {
            $this->volver(self::MIOS, 'Producto no encontrado.');
        }

        return $item;
    }

    private function soloPost(string $url): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->redirect($url);
        }
    }
}
