<?php
declare(strict_types=1);

date_default_timezone_set('America/Argentina/Buenos_Aires');
ini_set('display_errors', '0'); // los errores quedan en el log de Apache

session_start();

require_once __DIR__ . '/../app/core/router.php';