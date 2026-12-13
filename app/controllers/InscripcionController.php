<?php

require_once __DIR__ . '/../models/InscripcionModel.php';
require_once __DIR__ . '/BaseController.php';

class InscripcionController extends BaseController {

    private InscripcionModel $modelo;

    public function __construct() {
        parent::__construct();
        $this->modelo = new InscripcionModel($this->conexion);
    }

    public function porSesion(int $sesionAlbercaId): array {
        return $this->responder(true, 'Inscritos.', $this->modelo->listarPorSesion($sesionAlbercaId));
    }

    // El COMMIT lo hace quien llama al procedimiento (la aplicación)
    public function store(array $datos): array {

        try {

            if (!$this->validarDatosRequeridos($datos, ['soc_id', 'sea_id'])) {
                return $this->responder(false, 'Selecciona el socio y la sesión.');
            }

            $this->modelo->inscribir((int) $datos['soc_id'], (int) $datos['sea_id'], $this->obtenerSesionId());
            $this->modelo->confirmarTransaccion();

            return $this->responder(true, 'Socio inscrito.');

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}
            $this->registrarError($error);

            return $this->responder(false, 'No se realizó la inscripción.');

        }
    }

    public function cancelar(int $id): array {

        try {

            $this->modelo->cancelar($id, $this->obtenerSesionId());
            $this->modelo->confirmarTransaccion();

            return $this->responder(true, 'Inscripción cancelada.');

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}
            $this->registrarError($error);

            return $this->responder(false, 'No se canceló la inscripción.');

        }
    }
}