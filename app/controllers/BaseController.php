<?php

require_once __DIR__ . '/../config/conexion.php';

class BaseController {

    protected $conexion;
    private string $detalleError = '';

    public function __construct() {

        $this->conexion = obtenerConexion();

    }

    protected function obtenerSesionId(): int {

        if (
            !isset($_SESSION['ses_id']) ||
            !filter_var($_SESSION['ses_id'], FILTER_VALIDATE_INT)
        ) {
            throw new RuntimeException(
                'No existe una sesión de aplicación válida.'
            );
        }

        return (int) $_SESSION['ses_id'];

    }

    protected function obtenerUsuarioId(): int {

        if (
            !isset($_SESSION['usr_id']) ||
            !filter_var($_SESSION['usr_id'], FILTER_VALIDATE_INT)
        ) {
            throw new RuntimeException(
                'No existe un usuario autenticado.'
            );
        }

        return (int) $_SESSION['usr_id'];

    }

    protected function validarSesion(): bool {

        return isset($_SESSION['usr_id'], $_SESSION['ses_id']);

    }

    protected function validarCSRF(): bool {

        return app_validar_token_csrf(
            $_POST['csrf_token'] ?? null
        );

    }

    protected function validarMetodo(string $metodo): bool {

        return strtoupper($_SERVER['REQUEST_METHOD'] ?? '') ===
            strtoupper($metodo);

    }

    protected function responder(
        bool $exito,
        string $mensaje,
        $datos = null
    ): array {

        // Si Oracle rechazó la operación, su motivo llega a la pantalla
        if (!$exito && $this->detalleError !== '') {
            $mensaje .= ' ' . $this->detalleError;
        }

        return [
            'exito' => $exito,
            'mensaje' => $mensaje,
            'datos' => $datos
        ];

    }

    protected function establecerMensaje(
        string $tipo,
        string $mensaje
    ): void {

        $_SESSION['mensaje'] = [
            'tipo' => $tipo,
            'texto' => $mensaje
        ];

    }

    protected function obtenerMensaje(): ?array {

        $mensaje = $_SESSION['mensaje'] ?? null;

        unset($_SESSION['mensaje']);

        return $mensaje;

    }

    protected function redireccionar(string $ruta): never {

        header('Location: ' . $ruta);
        exit;

    }

    protected function validarId(int $id): bool {

        return $id > 0;

    }

    protected function validarDatosRequeridos(
        array $datos,
        array $campos
    ): bool {

        foreach ($campos as $campo) {

            if (
                !array_key_exists($campo, $datos) ||
                !app_es_requerido($datos[$campo])
            ) {
                return false;
            }

        }

        return true;

    }

    protected function registrarError(Throwable $error): void {

        $this->detalleError = app_mensaje_oracle($error);

        error_log(
            get_class($error) . ': ' . $error->getMessage()
        );

    }

}