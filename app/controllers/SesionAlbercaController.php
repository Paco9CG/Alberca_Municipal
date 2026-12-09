
<?php

require_once __DIR__ . '/../models/SesionAlbercaModel.php';
require_once __DIR__ . '/BaseController.php';

class SesionAlbercaController extends BaseController {

    private SesionAlbercaModel $modelo;

    public function __construct() {
        $this->modelo = new SesionAlbercaModel();
    }

    public function index(): array {
        return $this->responder(true, 'Listado de sesiones de alberca.', $this->modelo->listar());
    }

    public function programadas(): array {
        return $this->responder(true, 'Sesiones programadas.', $this->modelo->listarProgramadas());
    }

    public function show(int $id): array {

        $sesion = $this->modelo->obtenerPorId($id);

        return $this->responder(
            $sesion !== null,
            $sesion ? 'Sesión encontrada.' : 'Sesión no encontrada.',
            $sesion
        );
    }

    private function validarDatos(array $datos): bool {

        if (!$this->validarDatosRequeridos($datos, [
            'sea_fecha',
            'sea_hora_inicio',
            'sea_hora_fin',
            'sea_cupo',
            'ins_id',
            'tse_id'
        ])) {
            return false;
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $datos['sea_fecha'])) {
            return false;
        }

        if (!preg_match('/^\d{2}:\d{2}$/', $datos['sea_hora_inicio']) ||
            !preg_match('/^\d{2}:\d{2}$/', $datos['sea_hora_fin'])) {
            return false;
        }

        if ($datos['sea_hora_fin'] <= $datos['sea_hora_inicio']) {
            return false;
        }

        if (!filter_var($datos['sea_cupo'], FILTER_VALIDATE_INT) ||
            (int) $datos['sea_cupo'] <= 0) {
            return false;
        }

        if (isset($datos['sea_costo']) &&
            (!is_numeric($datos['sea_costo']) || (float) $datos['sea_costo'] < 0)) {
            return false;
        }

        return true;

    }

    public function store(array $datos): array {

        try {

            if (!$this->validarDatos($datos)) {
                return $this->responder(false, 'Los datos de la sesión son inválidos.');
            }

            $datos['ses_id'] = $this->obtenerSesionId();

            $filas = $this->modelo->crear($datos);
            $this->modelo->confirmarTransaccion();

            return $this->responder($filas > 0, 'Resultado del registro de la sesión.', $filas);

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}

            $this->registrarError($error);
            return $this->responder(false, 'No se pudo registrar la sesión de alberca.');

        }
    }

    public function update(int $id, array $datos): array {

        try {

            if (!$this->validarDatos($datos)) {
                return $this->responder(false, 'Los datos de la sesión son inválidos.');
            }

            $filas = $this->modelo->actualizar($id, $datos);
            $this->modelo->confirmarTransaccion();

            return $this->responder($filas > 0, 'Resultado de la actualización.', $filas);

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}

            $this->registrarError($error);
            return $this->responder(false, 'No se pudo actualizar la sesión.');

        }
    }

    public function cambiarEstado(int $id, string $estado): array {

        try {

            $estado = strtoupper(trim($estado));

            if (!in_array($estado, [
                'PROGRAMADA',
                'CANCELADA',
                'FINALIZADA'
            ], true)) {
                return $this->responder(false, 'Estado no permitido.');
            }

            $filas = $this->modelo->cambiarEstado($id, $estado);
            $this->modelo->confirmarTransaccion();

            return $this->responder($filas > 0, 'Resultado del cambio de estado.');

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}

            $this->registrarError($error);
            return $this->responder(false, 'No se pudo cambiar el estado de la sesión.');

        }
    }

}
