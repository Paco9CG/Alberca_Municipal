<?php

require_once __DIR__ . '/../models/PermisoModel.php';
require_once __DIR__ . '/BaseController.php';

class PermisoController extends BaseController {

    private PermisoModel $modelo;

    public function __construct() {
        $this->modelo = new PermisoModel();
    }

    public function index(): array {
        return $this->responder(true, 'Listado de permisos.', $this->modelo->listar());
    }

    public function show(int $id): array {

        $permiso = $this->modelo->obtenerPorId($id);

        return $this->responder(
            $permiso !== null,
            $permiso ? 'Permiso encontrado.' : 'Permiso no encontrado.',
            $permiso
        );
    }

    public function porRol(int $rolId): array {

        return $this->responder(
            true,
            'Permisos del rol.',
            $this->modelo->listarPorRol($rolId)
        );
    }

    public function store(array $datos): array {

        try {

            if (!$this->validarDatosRequeridos($datos, [
                'perm_permisos',
                'rol_id'
            ])) {
                return $this->responder(false, 'Completa los campos obligatorios.');
            }

            if (!app_longitud_valida($datos['perm_permisos'], 32, 32)) {
                return $this->responder(false, 'La máscara de permisos debe contener 32 caracteres.');
            }

            $datos['ses_id'] = $this->obtenerSesionId();

            $filas = $this->modelo->crear($datos);
            $this->modelo->confirmarTransaccion();

            return $this->responder($filas > 0, 'Resultado del registro del permiso.');

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}

            $this->registrarError($error);

            return $this->responder(false, 'No se pudo registrar el permiso.');

        }
    }

    public function update(int $id, array $datos): array {

        try {

            if (!$this->validarDatosRequeridos($datos, ['perm_permisos'])) {
                return $this->responder(false, 'Debes indicar la máscara de permisos.');
            }

            if (!app_longitud_valida($datos['perm_permisos'], 32, 32)) {
                return $this->responder(false, 'La máscara debe contener 32 caracteres.');
            }

            $filas = $this->modelo->actualizar($id, $datos);
            $this->modelo->confirmarTransaccion();

            return $this->responder($filas > 0, 'Resultado de la actualización del permiso.');

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}

            $this->registrarError($error);

            return $this->responder(false, 'No se pudo actualizar el permiso.');

        }
    }

    public function destroy(int $id): array {

        try {

            $filas = $this->modelo->eliminar($id);
            $this->modelo->confirmarTransaccion();

            return $this->responder(
                $filas > 0,
                $filas > 0 ? 'Permiso eliminado.' : 'No se encontró el permiso.'
            );

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}

            $this->registrarError($error);

            return $this->responder(false, 'No se pudo eliminar el permiso.');

        }
    }

}
