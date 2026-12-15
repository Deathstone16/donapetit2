<?php
// Genera cuentas y productos de ejemplo. Solo se ejecuta desde la consola:
//   C:\xampp\php\php.exe datos_demo.php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

date_default_timezone_set('America/Argentina/Buenos_Aires');
require_once __DIR__ . '/app/model/Usuario.php';
require_once __DIR__ . '/app/model/Producto.php';
require_once __DIR__ . '/app/model/Categoria.php';
require_once __DIR__ . '/app/model/Stock.php';

$usuarios = new Usuario();
$clave = 'Demo.1234';
$direccion = static fn(string $calle, string $numero): array => [
    'nom_calle' => $calle, 'num_calle' => $numero, 'entre_calles' => 'Ejemplo y Ejemplo',
    'ciudad' => 'Corrientes', 'provincia' => 'Corrientes', 'codigo_postal' => '3400',
];

if ($usuarios->findByEmail('admin@demo.com')) {
    exit("Los datos de demostracion ya estan cargados.\n");
}

$usuarios->crear('Admin Demo', 'admin@demo.com', $clave, 'admin', '', 0, 0, '1');
$usuarios->registrar('Comedor Demo', 'comedor@demo.com', $clave, 'receptor', '3794000001', -27.4692, -58.8306,
    $direccion('Junin', '100'), ['nom_institucion' => 'Comedor Demo', 'num_renacom' => '0001', 'responsable' => 'Responsable Demo']);

$categorias = array_column((new Categoria())->todas(), 'id', 'nombre');
$catalogo = new Producto();
$ids = [];
foreach ([['Pan frances', 'kg', 'Panificados'], ['Leche entera', 'lts', 'Lácteos'], ['Arroz', 'kg', 'Granos y Cereales'], ['Manzanas', 'kg', 'Frutas'], ['Tomate en lata', 'u', 'Enlatados']] as [$nombre, $unidad, $categoria]) {
    $ids[$nombre] = (int)$catalogo->crear($nombre, $unidad, null, null, null, 'DISPONIBLE', $categorias[$categoria], $categoria);
}

$negocios = [
    ['Super Demo Centro', 'super1@demo.com', -27.4660, -58.8340, ['Pan frances' => 12, 'Leche entera' => 30]],
    ['Super Demo Sur', 'super2@demo.com', -27.4890, -58.8240, ['Manzanas' => 20, 'Arroz' => 15, 'Tomate en lata' => 48]],
];
$stock = new Stock();
foreach ($negocios as [$nombre, $email, $lat, $lng, $productos]) {
    $id = $usuarios->registrar($nombre, $email, $clave, 'donante', '3794000002', $lat, $lng,
        $direccion('San Martin', '200'), ['nom_comercial' => $nombre, 'CUIT' => '30-00000000-0']);
    foreach ($productos as $producto => $cantidad) {
        $stock->insert(['id_donante' => $id, 'id_producto' => $ids[$producto], 'cantidad' => $cantidad,
            'fecha_vencimiento' => date('Y-m-d', strtotime('+30 days')), 'create_at' => date('Y-m-d H:i:s'), 'update_at' => date('Y-m-d H:i:s')]);
    }
}
echo "Datos de demostracion cargados.\n";
