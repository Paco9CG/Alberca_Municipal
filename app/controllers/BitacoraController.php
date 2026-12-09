<?php

require_once __DIR__ . '/../models/BitacoraModel.php';
require_once __DIR__ . '/BaseController.php';

class BitacoraController extends BaseController {

    private BitacoraModel $modelo;

    public function __construct() {
        $this->modelo = new BitacoraModel();
    }

    public function index(): array {
        return $this->responder(true, 'Historial de operaciones.', $this->modelo->listar());
    }

    public function show(int $id): array {

        $registro = $this->modelo->obtenerPorId($id);

        return $this->responder(
            $registro !== null,
            $registro ? 'Registro encontrado.' : 'Registro no encontrado.',
            $registro
        );
    }

    public function porSesion(int $sesionId): array {

        return $this->responder(
            true,
            'Operaciones de la sesión.',
            $this->modelo->listarPorSesion($sesionId)
        );
    }

    public function porTabla(string $tabla): array {

        return $this->responder(
            true,
            'Operaciones de la tabla.',
            $this->modelo->listarPorTabla($tabla)
        );
    }

    public function registrar(
        string $operacion,
        string $tabla,
        ?string $descripcion = null
    ): array {

        try {

            $datos = [
                'bit_operacion' => $operacion,
                'bit_tabla' => $tabla,
                'bit_descripcion' => $descripcion,
                'ses_id' => $this->obtenerSesionId()
            ];

            $filas = $this->modelo->registrar($datos);
            $this->modelo->confirmarTransaccion();

            return $this->responder($filas > 0, 'Resultado del registro en bitácora.');

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}

            $this->registrarError($error);

            return $this->responder(false, 'No se pudo registrar la operación en bitácora.');

        }
    }

}
