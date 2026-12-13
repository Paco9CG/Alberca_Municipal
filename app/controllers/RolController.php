<?php

require_once __DIR__ . '/../models/RolModel.php';
require_once __DIR__ . '/../models/UsuarioRolModel.php';
require_once __DIR__ . '/../models/PermisoModel.php';
require_once __DIR__ . '/BaseController.php';

class RolController extends BaseController {

    private RolModel $modelo;
    private UsuarioRolModel $modeloUsuarios;
    private PermisoModel $modeloPermisos;

    public function __construct() {

        parent::__construct();
        
        $this->modelo = new RolModel($this->conexion);
        $this->modeloUsuarios = new UsuarioRolModel($this->conexion);
        $this->modeloPermisos = new PermisoModel($this->conexion);
    }

    public function index(): array {
        return $this->responder(true, 'Listado de roles.', $this->modelo->listar());
    }

    public function show(int $id): array {

        $rol = $this->modelo->obtenerPorId($id);

        if ($rol === null) {
            return $this->responder(false, 'Rol no encontrado.');
        }

        $rol['USUARIOS'] = $this->modeloUsuarios->listarPorRol($id);
        $rol['PERMISOS'] = $this->modeloPermisos->listarPorRol($id);

        return $this->responder(true, 'Rol encontrado.', $rol);
    }

    public function store(array $datos): array {

        try {

            if (!$this->validarDatosRequeridos($datos, ['rol_nombre'])) {
                return $this->responder(false, 'Debes indicar el nombre del rol.');
            }

            if (!app_longitud_valida($datos['rol_nombre'], 1, 32)) {
                return $this->responder(false, 'El nombre del rol debe tener máximo 32 caracteres.');
            }

            if ($this->modelo->obtenerPorNombre($datos['rol_nombre'])) {
                return $this->responder(false, 'Ya existe un rol con ese nombre.');
            }

            $datos['ses_id'] = $this->obtenerSesionId();

            $filas = $this->modelo->crear($datos);
            $this->modelo->confirmarTransaccion();

            return $this->responder($filas > 0, 'Resultado del registro del rol.');

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}

            $this->registrarError($error);

            return $this->responder(false, 'No se pudo registrar el rol.');

        }
    }

    public function update(int $id, array $datos): array {

        try {

            if (!$this->validarDatosRequeridos($datos, ['rol_nombre'])) {
                return $this->responder(false, 'Debes indicar el nombre del rol.');
            }

            if (!app_longitud_valida($datos['rol_nombre'], 1, 32)) {
                return $this->responder(false, 'El nombre del rol debe tener máximo 32 caracteres.');
            }

            $existente = $this->modelo->obtenerPorNombre($datos['rol_nombre']);

            if ($existente && (int) $existente['ROL_ID'] !== $id) {
                return $this->responder(false, 'Ya existe otro rol con ese nombre.');
            }

            $filas = $this->modelo->actualizar($id, $datos);
            $this->modelo->confirmarTransaccion();

            return $this->responder($filas > 0, 'Resultado de la actualización del rol.');

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}

            $this->registrarError($error);

            return $this->responder(false, 'No se pudo actualizar el rol.');

        }
    }

}
