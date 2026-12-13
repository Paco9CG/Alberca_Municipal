<?php

require_once __DIR__ . '/../models/PermisoModel.php';
require_once __DIR__ . '/BaseController.php';

class PermisoController extends BaseController {

    private PermisoModel $modelo;

    public function __construct() {
        parent::__construct();
        $this->modelo = new PermisoModel($this->conexion);
    }

    public function index(): array {
        return $this->responder(true, 'Historial de permisos.', $this->modelo->listar());
    }

    public function store(array $datos): array {

        try {

            if (!$this->validarDatosRequeridos($datos, ['rol_id'])) {
                return $this->responder(false, 'Selecciona un rol.');
            }

            // Los permisos marcados se unen en una máscara hexadecimal
            $mascara = 0;
            foreach ((array) ($datos['bits'] ?? []) as $bit) {
                if (array_key_exists((int) $bit, APP_PERMISOS)) {
                    $mascara |= (int) $bit;
                }
            }

            $this->modelo->crear([
                'perm_permisos' => str_pad(strtoupper(dechex($mascara)), 32, '0', STR_PAD_LEFT),
                'rol_id' => (int) $datos['rol_id'],
                'ses_id' => $this->obtenerSesionId(),
            ]);
            $this->modelo->confirmarTransaccion();

            return $this->responder(true, 'Permisos registrados en el historial.');

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}
            $this->registrarError($error);

            return $this->responder(false, 'No se pudo registrar el permiso.');

        }
    }
}