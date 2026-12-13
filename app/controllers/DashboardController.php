<?php

require_once __DIR__ . '/../models/SocioModel.php';
require_once __DIR__ . '/../models/InstructorModel.php';
require_once __DIR__ . '/../models/TipoSesionModel.php';
require_once __DIR__ . '/../models/SesionAlbercaModel.php';
require_once __DIR__ . '/../models/InscripcionModel.php';
require_once __DIR__ . '/BaseController.php';

class DashboardController extends BaseController {
    
    private SocioModel $modeloSocio;
    private InstructorModel $modeloInstructor;
    private TipoSesionModel $modeloTipoSesion;
    private SesionAlbercaModel $modeloSesionAlberca;
    private InscripcionModel $modeloInscripcion;

    public function __construct() {

        parent::__construct();

        $this->modeloSocio = new SocioModel($this->conexion);
        $this->modeloInstructor = new InstructorModel($this->conexion);
        $this->modeloTipoSesion = new TipoSesionModel($this->conexion);
        $this->modeloSesionAlberca = new SesionAlbercaModel($this->conexion);
        $this->modeloInscripcion = new InscripcionModel($this->conexion);
    }

    public function index(): array {

        try {

            $socios = $this->modeloSocio->listar();
            $instructores = $this->modeloInstructor->listarActivos();
            $tipos = $this->modeloTipoSesion->listarActivos();
            $sesiones = $this->modeloSesionAlberca->listarProgramadas();
            $inscripciones = $this->modeloInscripcion->listar();

            $inscripcionesActivas = array_filter(
                $inscripciones,
                fn($registro) => $registro['INC_ESTADO'] === 'ACTIVA'
            );

            $estadisticas = [
                'socios' => count($socios),
                'instructores_activos' => count($instructores),
                'tipos_sesion_activos' => count($tipos),
                'sesiones_programadas' => count($sesiones),
                'inscripciones_activas' => count($inscripcionesActivas)
            ];

            return $this->responder(
                true,
                'Información del panel principal.',
                $estadisticas
            );

        } catch (Throwable $error) {

            $this->registrarError($error);

            return $this->responder(
                false,
                'No fue posible cargar la información del panel.'
            );

        }
    }

}
