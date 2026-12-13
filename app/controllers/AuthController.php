<?php

require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/SesionModel.php';
require_once __DIR__ . '/BaseController.php';

class AuthController extends BaseController {

    private UsuarioModel $modeloUsuario;
    private SesionModel $modeloSesion;

    public function __construct() {
        parent::__construct();
        $this->modeloUsuario = new UsuarioModel($this->conexion);
        $this->modeloSesion = new SesionModel($this->conexion);
    }

    public function login(array $datos): array {

        if (!$this->validarDatosRequeridos($datos, ['usr_nombre', 'usr_pwd'])) {
            return $this->responder(false, 'Debes proporcionar tu usuario y contraseña.');
        }

        try {

            $usuario = $this->modeloUsuario->obtenerPorNombre($datos['usr_nombre']);

            if (
                !$usuario ||
                !hash_equals($usuario['USR_PWD'], app_hash_pwd((int) $usuario['USR_ID'], $datos['usr_pwd']))
            ) {
                return $this->responder(false, 'Usuario o contraseña incorrectos.');
            }

            // Transacción: cerrar la sesión anterior y abrir la nueva
            $token = bin2hex(random_bytes(16));
            $this->modeloSesion->cerrarAbiertas((int) $usuario['USR_ID']);
            $this->modeloSesion->crear((int) $usuario['USR_ID'], $token, $_SERVER['REMOTE_ADDR'] ?? '');
            $sesion = $this->modeloSesion->obtenerPorToken($token);
            $this->modeloSesion->confirmarTransaccion();

            session_regenerate_id(true);
            $_SESSION['usr_id'] = (int) $usuario['USR_ID'];
            $_SESSION['usr_nombre'] = $usuario['USR_NOMBRE'];
            $_SESSION['ses_id'] = (int) $sesion['SES_ID'];

            return $this->responder(true, 'Bienvenido, ' . $usuario['USR_NOMBRE'] . '.');

        } catch (Throwable $error) {

            try { $this->modeloSesion->revertirTransaccion(); } catch (Throwable $ignorado) {}
            $this->registrarError($error);

            return $this->responder(false, 'No se pudo iniciar la sesión.');

        }
    }

    public function logout(): array {

        try {

            if (isset($_SESSION['ses_id'])) {
                $this->modeloSesion->cerrar((int) $_SESSION['ses_id']);
                $this->modeloSesion->confirmarTransaccion();
            }

            $_SESSION = [];
            session_regenerate_id(true);

            return $this->responder(true, 'La sesión se cerró correctamente.');

        } catch (Throwable $error) {

            try { $this->modeloSesion->revertirTransaccion(); } catch (Throwable $ignorado) {}
            $this->registrarError($error);

            return $this->responder(false, 'Ocurrió un error al cerrar la sesión.');

        }
    }

    // Comprueba que la sesión siga abierta en la base
    public function verificarAutenticacion(): bool {

        if (!$this->validarSesion()) {
            return false;
        }

        $activa = $this->modeloSesion->tocar($this->obtenerSesionId()) === 1;
        $this->modeloSesion->confirmarTransaccion();

        return $activa;

    }
}