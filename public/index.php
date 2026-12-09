<?php

require_once __DIR__ . '/../app/helpers/html.php';
require_once __DIR__ . '/../app/helpers/csrf.php';
require_once __DIR__ . '/../app/helpers/validaciones.php';

$config = require_once __DIR__ . '/../app/config/app.php';

date_default_timezone_set($config['timezone']);

if ($config['debug']) {

    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    error_reporting(E_ALL);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>
<html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?= app_html($config['name']) ?></title>
    </head>

    <body>
        <h1><?= app_html($config['name']) ?></h1>
        <p>El sistema está funcionando correctamente</p>
        <p>Bienvenido a ALBERCA_MUNICIPAL</p>
    </body>
</html>