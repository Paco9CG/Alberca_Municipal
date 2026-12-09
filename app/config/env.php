<?php

$envPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';

if (!file_exists($envPath)) {
    throw new RuntimeException('No se encontró el archivo .env del proyecto.');
}

$variables = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach ($variables as $variable) {

    $variable = trim($variable);

    if (str_starts_with($variable, '#')) {
        continue;
    }

    if (!str_contains($variable, '=')) {
        continue;
    }

    [$nombre, $valor] = explode('=', $variable, 2);

    $nombre = trim($nombre);
    $valor = trim($valor);

    $valor = trim($valor, "\"'");

    if ($nombre !== '') {
        putenv("$nombre=$valor");
        $_ENV[$nombre] = $valor;
        $_SERVER[$nombre] = $valor;
    }
}