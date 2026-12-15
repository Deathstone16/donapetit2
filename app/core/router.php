<?php
/**
 * Router principal de la aplicacion DonAppetit.
 */

$controller = $_GET['controller'] ?? 'Home';
$action = $_GET['action'] ?? 'index';

$controllerClass = $controller . 'Controller';
$controllerFile = __DIR__ . '/../controllers/' . $controllerClass . '.php';

if (!file_exists($controllerFile)) {
    http_response_code(404);
    echo '<h2>Controlador no encontrado: ' . htmlspecialchars($controllerClass, ENT_QUOTES, 'UTF-8') . '</h2>';
    return;
}

require_once $controllerFile;

if (!class_exists($controllerClass)) {
    http_response_code(500);
    echo '<h2>Clase de controlador inexistente: ' . htmlspecialchars($controllerClass, ENT_QUOTES, 'UTF-8') . '</h2>';
    return;
}

$controllerInstance = new $controllerClass();

if (!method_exists($controllerInstance, $action)) {
    http_response_code(404);
    echo '<h2>Accion no disponible: ' . htmlspecialchars($action, ENT_QUOTES, 'UTF-8') . '</h2>';
    return;
}

// Control de acceso. Se compara en minusculas porque PHP acepta
// nombres de clases y metodos con cualquier combinacion de mayusculas.
$ruta = strtolower($controller . '/' . $action);

if (strtolower($controller) !== 'auth') {
    if (!isset($_SESSION['user']['id'])) {
        header('Location: index.php?controller=Auth&action=login');
        exit;
    }

    // Que rol puede entrar a cada pantalla. Lo que no esta en la lista es para cualquier usuario.
    $permisos = [
        'admin' => ['admin', 'estadistica', 'home/statics', 'producto/catalogo', 'producto/guardarcatalogo', 'producto/eliminarcatalogo'],
        'donante' => ['producto/index', 'producto/create', 'producto/store', 'producto/edit', 'producto/update', 'producto/destroy'],
        'receptor' => ['notificacion'],
    ];

    foreach ($permisos as $rol => $rutas) {
        $restringida = in_array($ruta, $rutas, true) || in_array(strtolower($controller), $rutas, true);

        if ($restringida && $_SESSION['user']['rol'] !== $rol) {
            http_response_code(403);
            echo "<h2>Esta pagina es solo para el rol $rol.</h2>";
            return;
        }
    }
}

$controllerInstance->$action();
