<?php

require_once __DIR__ . '/../models/InstructorModel.php';
require_once __DIR__ . '/BaseController.php';

class InstructorController extends BaseController {

    private InstructorModel $modelo;

    public function __construct() {
        parent::__construct();
        $this->modelo = new InstructorModel($this->conexion);
    }

    public function index(): array {
        return $this->responder(true, 'Listado de instructores.', $this->modelo->listar());
    }

    private function operar(callable $operacion, string $mensaje): array {

        try {

            $filas = $operacion();
            $this->modelo->confirmarTransaccion();

            return $this->responder($filas > 0, $mensaje);

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}
            $this->registrarError($error);

            return $this->responder(false, 'No se pudo completar la operación.');

        }
    }

    public function store(array $datos): array {

        if (!$this->validarDatosRequeridos($datos, ['ins_nombre', 'ins_apellido_paterno'])) {
            return $this->responder(false, 'Indica nombre y apellido paterno.');
        }

        return $this->operar(function () use ($datos) {
            $datos['ses_id'] = $this->obtenerSesionId();
            return $this->modelo->crear($datos);
        }, 'Instructor registrado.');
    }

    public function baja(int $id): array {
        return $this->operar(fn() => $this->modelo->darDeBaja($id), 'Instructor dado de baja.');
    }

    public function reactivar(int $id): array {
        return $this->operar(fn() => $this->modelo->reactivar($id), 'Instructor reactivado.');
    }

    public function asignarCuenta(int $id, int $usuarioId): array {
        return $this->operar(fn() => $this->modelo->asignarCuenta($id, $usuarioId), 'Cuenta ligada al instructor.');
    }
}