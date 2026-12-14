<?php

// El búfer permite redirigir aunque algún archivo tenga líneas antes de <?php
ob_start();

require_once __DIR__ . '/../app/helpers/html.php';
require_once __DIR__ . '/../app/helpers/csrf.php';
require_once __DIR__ . '/../app/helpers/validaciones.php';
require_once __DIR__ . '/../app/helpers/seguridad.php';
require_once __DIR__ . '/../app/helpers/interfaz.php';

$config = require_once __DIR__ . '/../app/config/app.php';

date_default_timezone_set($config['timezone']);

// Los detalles técnicos van al log, no a la pantalla
ini_set('display_errors', '0');
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Strict']);
}

foreach (['Auth', 'Dashboard', 'Socio', 'SesionAlberca', 'Inscripcion', 'Instructor',
          'TipoSesion', 'Usuario', 'Rol', 'Permiso', 'Bitacora'] as $nombre) {
    require_once __DIR__ . "/../app/controllers/{$nombre}Controller.php";
}

function ir(string $pagina): never {
    header('Location: index.php?p=' . urlencode($pagina));
    exit;
}

function avisar(array $r): void {
    $_SESSION['mensaje'] = ['tipo' => $r['exito'] ? 'ok' : 'error', 'texto' => $r['mensaje']];
}

$pagina = (string) ($_GET['p'] ?? 'panel');
$errorGeneral = '';
$contenido = '';
$puede = [];
$autenticado = false;
$nivel = ob_get_level();

try {

    $auth = new AuthController();
    $esPost = $_SERVER['REQUEST_METHOD'] === 'POST';
    $accion = (string) ($_POST['accion'] ?? '');

    if ($esPost && !app_validar_token_csrf($_POST['csrf_token'] ?? null)) {
        avisar(['exito' => false, 'mensaje' => 'El formulario expiró. Intenta de nuevo.']);
        ir($pagina);
    }

    if ($esPost && $accion === 'login') {
        avisar($auth->login($_POST));
        ir('panel');
    }

    if (isset($_SESSION['ses_id']) && !$auth->verificarAutenticacion()) {
        $auth->logout();
        avisar(['exito' => false, 'mensaje' => 'Tu sesión terminó. Entra de nuevo.']);
        ir('login');
    }

    $autenticado = isset($_SESSION['ses_id']);

    if (!$autenticado) {
        $pagina = 'login';
    } else {

        $conexion = obtenerConexion();
        // Los triggers de bitácora leen esta sesión
        oci_set_client_identifier($conexion, (string) $_SESSION['ses_id']);

        $permisos = new PermisoModel($conexion);
        foreach (array_keys(APP_PERMISOS) as $bit) {
            $puede[$bit] = $permisos->tienePermiso((int) $_SESSION['usr_id'], $bit);
        }

        $id = (int) ($_POST['id'] ?? 0);
        $acciones = [
            'socio.guardar' => [PERM_SOCIOS, 'socios', fn() => $id
                ? (new SocioController())->update($id, $_POST) : (new SocioController())->store($_POST)],
            'socio.baja' => [PERM_SOCIOS, 'socios', fn() => (new SocioController())->destroy($id)],
            'socio.reactivar' => [PERM_SOCIOS, 'socios', fn() => (new SocioController())->reactivar($id)],
            'inscripcion.crear' => [PERM_INSCRIBIR, 'sesiones', fn() => (new InscripcionController())->store($_POST)],
            'inscripcion.cancelar' => [PERM_INSCRIBIR, 'sesiones', fn() => (new InscripcionController())->cancelar($id)],
            'sesion.guardar' => [PERM_PROGRAMAR, 'sesiones', fn() => $id
                ? (new SesionAlbercaController())->update($id, $_POST) : (new SesionAlbercaController())->store($_POST)],
            'sesion.estado' => [PERM_PROGRAMAR, 'sesiones', fn() => (new SesionAlbercaController())->cambiarEstado($id, $_POST['estado'] ?? '')],
            'instructor.crear' => [PERM_CATALOGOS, 'catalogos', fn() => (new InstructorController())->store($_POST)],
            'instructor.baja' => [PERM_CATALOGOS, 'catalogos', fn() => (new InstructorController())->baja($id)],
            'instructor.reactivar' => [PERM_CATALOGOS, 'catalogos', fn() => (new InstructorController())->reactivar($id)],
            'instructor.cuenta' => [PERM_USUARIOS, 'catalogos', fn() => (new InstructorController())->asignarCuenta($id, (int) ($_POST['usr_id'] ?? 0))],
            'tipo.crear' => [PERM_CATALOGOS, 'catalogos', fn() => (new TipoSesionController())->store($_POST)],
            'tipo.estado' => [PERM_CATALOGOS, 'catalogos', fn() => (new TipoSesionController())->cambiarEstado($id, $_POST['estado'] ?? '')],
            'usuario.crear' => [PERM_USUARIOS, 'usuarios', fn() => (new UsuarioController())->store($_POST)],
            'usuario.clave' => [PERM_USUARIOS, 'usuarios', fn() => (new UsuarioController())->cambiarContrasena($id, $_POST['usr_pwd'] ?? '')],
            'rol.asignar' => [PERM_USUARIOS, 'usuarios', fn() => (new UsuarioController())->asignarRol((int) ($_POST['usr_id'] ?? 0), $_POST)],
            'rol.revocar' => [PERM_USUARIOS, 'usuarios', fn() => (new UsuarioController())->revocarRol($id)],
            'permiso.crear' => [PERM_USUARIOS, 'usuarios', fn() => (new PermisoController())->store($_POST)],
        ];

        if ($esPost) {

            if ($accion === 'logout') {
                avisar($auth->logout());
                ir('login');
            }

            if (!isset($acciones[$accion]) || !$puede[$acciones[$accion][0]]) {
                avisar(['exito' => false, 'mensaje' => 'Tu rol no permite esa operación.']);
                ir('panel');
            }

            avisar($acciones[$accion][2]());
            $regreso = $acciones[$accion][1];
            if (str_starts_with($accion, 'inscripcion.') && !empty($_POST['sea_id'])) {
                header('Location: index.php?p=sesiones&ver=' . (int) $_POST['sea_id']);
                exit;
            }
            ir($regreso);
        }

        $paginas = [
            'panel' => null,
            'socios' => PERM_SOCIOS,
            'sesiones' => PERM_VER_SESIONES,
            'catalogos' => PERM_CATALOGOS,
            'agenda' => PERM_AGENDA,
            'usuarios' => PERM_USUARIOS,
            'bitacora' => PERM_BITACORA,
        ];

        if (!array_key_exists($pagina, $paginas) || ($paginas[$pagina] !== null && !$puede[$paginas[$pagina]])) {
            $pagina = 'panel';
        }
    }

    // La vista se genera antes de imprimir para poder mostrar errores completos
    ob_start();
    require __DIR__ . "/../app/views/{$pagina}.php";
    $contenido = ob_get_clean();

} catch (Throwable $error) {

    while (ob_get_level() > $nivel) {
        ob_end_clean();
    }
    error_log($error->getMessage());
    $errorGeneral = app_mensaje_oracle($error) ?: ($config['debug']
        ? $error->getMessage()
        : 'No fue posible completar la solicitud.');
}

require __DIR__ . '/../app/views/plantilla.php';