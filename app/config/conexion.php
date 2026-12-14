<?php

require_once __DIR__ . '/env.php';

function obtenerConexion() {

    static $conexion = null;
    static $cierreRegistrado = false;

    if (!extension_loaded('oci8')) {
        throw new RuntimeException('La extensión OCI8 no está habilitada.');
    }

    if ($conexion === null) {

        $rutaWallet = getenv('ALBERCA_WALLET_DIR')
            ?: 'C:\\oracle_wallet\\Wallet_ALBERCA_MUNICIPAL';

        if (!is_dir($rutaWallet)) {
            throw new RuntimeException('No se encontró la carpeta del Wallet.');
        }

        putenv('TNS_ADMIN=' . $rutaWallet);

        $usuario = getenv('ALBERCA_DB_USER');
        $contrasena = getenv('ALBERCA_DB_PASSWORD');

        if ($usuario === false || $contrasena === false || $usuario === '' || $contrasena === '') {
            throw new RuntimeException('No se encontraron las credenciales de Oracle.');
        }

        $conexion = @oci_connect($usuario, $contrasena, 'albercamunicipal_low', 'AL32UTF8');

        if (!$conexion) {
            $error = oci_error();
            $mensaje = $error ? $error['message'] : 'Oracle no proporcionó detalles del error.';
            $conexion = null;

            throw new RuntimeException('Error de conexión Oracle: ' . $mensaje);
        }

        // La conexión se comparte durante la petición y se cierra al terminar.
        if (!$cierreRegistrado) {
            register_shutdown_function(static function () use (&$conexion) {
                if ($conexion !== null) {
                    @oci_close($conexion);
                    $conexion = null;
                }
            });
            $cierreRegistrado = true;
        }
    }

    // Cada operación y cada disparador deben identificar al usuario que actúa,
    // no al usuario que originalmente creó el registro.
    if (isset($_SESSION['ses_id'])) {
        if (!oci_set_client_identifier($conexion, (string) $_SESSION['ses_id'])) {
            $error = oci_error($conexion);
            throw new RuntimeException(
                'No se pudo identificar la sesión de aplicación en Oracle: ' .
                ($error['message'] ?? 'error desconocido')
            );
        }
    }

    return $conexion;
}
