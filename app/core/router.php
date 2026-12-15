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

    $soloAdmin = strtolower($controller) === 'admin'
        || in_array($ruta, ['producto/catalogo', 'producto/storecatalogitem', 'home/statics'], true);

    if ($soloAdmin && $_SESSION['user']['rol'] !== 'admin') {
        http_response_code(403);
        echo '<h2>Solo un administrador puede ver esta pagina.</h2>';
        return;
    }
}

$controllerInstance->$action();
