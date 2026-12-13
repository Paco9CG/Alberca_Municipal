<?php

require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/UsuarioRolModel.php';
require_once __DIR__ . '/BaseController.php';

class UsuarioController extends BaseController {

    private UsuarioModel $modelo;
    private UsuarioRolModel $modeloRoles;

    public function __construct() {
        parent::__construct();
        $this->modelo = new UsuarioModel($this->conexion);
        $this->modeloRoles = new UsuarioRolModel($this->conexion);
    }

    public function index(): array {
        return $this->responder(true, 'Listado de usuarios.', $this->modelo->listar());
    }

    public function store(array $datos): array {

        try {

            $nombre = trim($datos['usr_nombre'] ?? '');

            if (!app_longitud_valida($nombre, 1, 16)) {
                return $this->responder(false, 'El nombre debe tener entre 1 y 16 caracteres.');
            }

            if (strlen($datos['usr_pwd'] ?? '') < 8) {
                return $this->responder(false, 'La contraseña debe tener al menos 8 caracteres.');
            }

            // Transacción: alta y luego el hash, que usa el usr_id generado
            $this->modelo->crear([
                'usr_nombre' => $nombre,
                'usr_pwd' => str_repeat('0', 32),
                'ses_id' => $this->obtenerSesionId(),
            ]);
            $id = (int) $this->modelo->obtenerPorNombre($nombre)['USR_ID'];
            $this->modelo->actualizarContrasena($id, app_hash_pwd($id, $datos['usr_pwd']));
            $this->modelo->confirmarTransaccion();

            return $this->responder(true, 'Usuario registrado. Ahora asígnale un rol.');

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}
            $this->registrarError($error);

            return $this->responder(false, 'No se pudo registrar el usuario.');

        }
    }

    public function cambiarContrasena(int $id, string $contrasena): array {

        try {

            if (strlen($contrasena) < 8) {
                return $this->responder(false, 'La contraseña debe tener al menos 8 caracteres.');
            }

            $filas = $this->modelo->actualizarContrasena($id, app_hash_pwd($id, $contrasena));
            $this->modelo->confirmarTransaccion();

            return $this->responder($filas > 0, 'Cambio de contraseña procesado.');

        } catch (Throwable $error) {

            try { $this->modelo->revertirTransaccion(); } catch (Throwable $ignorado) {}
            $this->registrarError($error);

            return $this->responder(false, 'No se pudo cambiar la contraseña.');

        }
    }

    public function asignarRol(int $id, array $datos): array {

        try {

            if (!$this->validarDatosRequeridos($datos, ['rol_id', 'ur_inicio'])) {
                return $this->responder(false, 'Debes indicar el rol y la fecha de inicio.');
            }

            $datos['usr_id'] = $id;
            $datos['ses_id'] = $this->obtenerSesionId();

            $this->modeloRoles->crear($datos);
            $this->modeloRoles->confirmarTransaccion();

            return $this->responder(true, 'Rol asignado.');

        } catch (Throwable $error) {

            try { $this->modeloRoles->revertirTransaccion(); } catch (Throwable $ignorado) {}
            $this->registrarError($error);

            return $this->responder(false, 'No se pudo asignar el rol.');

        }
    }

    public function revocarRol(int $id): array {

        try {

            $filas = $this->modeloRoles->revocar($id);
            $this->modeloRoles->confirmarTransaccion();

            return $this->responder($filas > 0, $filas > 0 ? 'Rol revocado.' : 'No hay una asignación vigente.');

        } catch (Throwable $error) {

            try { $this->modeloRoles->revertirTransaccion(); } catch (Throwable $ignorado) {}
            $this->registrarError($error);

            return $this->responder(false, 'No se pudo revocar el rol.');

        }
    }
}