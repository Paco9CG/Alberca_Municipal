<?php

require_once __DIR__ . '/../models/TipoSesionModel.php';
require_once __DIR__ . '/BaseController.php';

class TipoSesionController extends BaseController {

    private TipoSesionModel $modelo;

    public function __construct() {

        parent::__construct();
        
        $this->modelo = new TipoSesionModel($this->conexion);
    }

    public function index(): array {
        return $this->responder(true, 'Listado de tipos de sesión.', $this->modelo->listar());
    }

    public function activos(): array {
        return $this->responder(true, 'Tipos de sesión activos.', $this->modelo->listarActivos());
    }

    public function show(int $id): array {

        $tipo = $this->modelo->obtenerPorId($id);

        return $this->responder(
            $tipo !== null,
            $tipo ? 'Tipo de sesión encontrado.' : 'Tipo de sesión no encontrado.',
            $tipo
        );
    }

    public function store(array $datos): array {

        try {

            if (!$this->validarDatosRequeridos($datos, [
                'tse_nombre',
                'tse_duracion_min'
            ])) {
                return $this->responder(false, 'Completa los campos obligatorios.');
            }

            if (!filter_var($datos['tse_duracion_min'], FILTER_VALIDATE_INT) ||
                (int) $datos['tse_duracion_min'] <= 0) {
                return $this->responder(false, 'La duración debe ser un entero mayor que cero.');
            }

            $datos['ses_id'] = $this->obtenerSesionId();

            $filas = $this->modelo->crear($datos);
            $this->modelo->confirmarTransaccion();

            return $this->responder($filas > 0, 'Resultado del registro.', $filas);

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}

            $this->registrarError($error);
            return $this->responder(false, 'No se pudo registrar el tipo de sesión.');

        }
    }

    public function update(int $id, array $datos): array {

        try {

            if (!$this->validarDatosRequeridos($datos, [
                'tse_nombre',
                'tse_duracion_min'
            ])) {
                return $this->responder(false, 'Completa los campos obligatorios.');
            }

            if (!filter_var($datos['tse_duracion_min'], FILTER_VALIDATE_INT) ||
                (int) $datos['tse_duracion_min'] <= 0) {
                return $this->responder(false, 'La duración debe ser un entero mayor que cero.');
            }

            $filas = $this->modelo->actualizar($id, $datos);
            $this->modelo->confirmarTransaccion();

            return $this->responder($filas > 0, 'Resultado de la actualización.', $filas);

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}

            $this->registrarError($error);
            return $this->responder(false, 'No se pudo actualizar el tipo de sesión.');

        }
    }

    public function cambiarEstado(int $id, string $estado): array {

        try {

            $estado = strtoupper(trim($estado));

            if (!in_array($estado, ['ACTIVO', 'INACTIVO'], true)) {
                return $this->responder(false, 'Estado no permitido.');
            }

            $filas = $this->modelo->cambiarEstado($id, $estado);
            $this->modelo->confirmarTransaccion();

            return $this->responder($filas > 0, 'Resultado del cambio de estado.');

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}

            $this->registrarError($error);
            return $this->responder(false, 'No se pudo cambiar el estado.');

        }
    }

}
