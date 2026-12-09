<?php

require_once __DIR__ . '/env.php';

function obtenerConexion() {

    if (!extension_loaded('oci8')) {
        throw new RunTimeException('La extensión OCI8 no está habilitada.');
    }
    
    $rutaWallet = 'C:\\oracle_wallet\\Wallet_ALBERCA_MUNICIPAL';

    if (!is_dir($rutaWallet)) {
        throw new RunTimeException('No se encontró la carpeta del Wallet');
    }

    putenv('TNS_ADMIN=' . $rutaWallet);

    $usuario = getenv('ALBERCA_DB_USER');
    $contrasena = getenv('ALBERCA_DB_PASSWORD');
    
    if ($usuario === false || $contrasena === false || $usuario === '' || $contrasena === '') {
        throw new RunTimeException('No se encontraron las credenciales de Oracle.');
    }

    $conexion = @oci_connect($usuario, $contrasena, 'albercamunicipal_low', 'AL32UTF8');

    if (!$conexion) {
    $error = oci_error();

    $mensaje = $error ? $error['message'] : 'Oracle no proporcionó detalles del error.';

    throw new RunTimeException(
        'Error de conexión Oracle: ' . $mensaje
    );
}

    return $conexion;
}