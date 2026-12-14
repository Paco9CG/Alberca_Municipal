<?php

require_once __DIR__ . '/../models/SocioModel.php';
require_once __DIR__ . '/BaseController.php';

class SocioController extends BaseController {

    private SocioModel $modelo;

    public function __construct() {

        parent::__construct();

        $this->modelo = new SocioModel($this->conexion);

    }

    public function index(): array {
        return $this->responder(
            true,
            'Listado de socios.',
            $this->modelo->listar()
        );
    }

    public function show(int $id): array {

        if (!$this->validarId($id)) {
            return $this->responder(false, 'Identificador inválido.');
        }

        $socio = $this->modelo->obtenerPorId($id);

        return $this->responder(
            $socio !== null,
            $socio ? 'Socio encontrado.' : 'Socio no encontrado.',
            $socio
        );
    }

    public function store(array $datos): array {

        try {

            if (!$this->validarDatosRequeridos($datos, [
                'soc_nombre',
                'soc_apellido_paterno',
                'soc_curp',
                'soc_fecha_nacimiento'
            ])) {
                return $this->responder(false, 'Completa los campos obligatorios.');
            }

            if (
                !app_longitud_valida($datos['soc_curp'], 18, 18)
            ) {
                return $this->responder(false, 'La CURP debe tener 18 caracteres.');
            }

            if ($this->modelo->obtenerPorCurp($datos['soc_curp'])) {
                return $this->responder(false, 'La CURP ya está registrada.');
            }

            if (!app_fecha_no_futura($datos['soc_fecha_nacimiento'])) {
                return $this->responder(false, 'La fecha de nacimiento no puede ser futura.');
            }

            if (
                !empty($datos['soc_correo']) &&
                !app_es_correo_valido($datos['soc_correo'])
            ) {
                return $this->responder(false, 'El correo electrónico no es válido.');
            }

            $datos['ses_id'] = $this->obtenerSesionId();

            $filas = $this->modelo->crear($datos);

            $this->modelo->confirmarTransaccion();

            return $this->responder(
                $filas > 0,
                $filas > 0 ? 'Socio registrado correctamente.' : 'No se pudo registrar el socio.'
            );

        } catch (Throwable $error) {

            try {
                $this->modelo->revertirTransaccion();
            } catch (Throwable $ignorado) {}

            $this->registrarError($error);

            return $this->responder(false, 'Ocurrió un error al registrar el socio.');

        }
    }

    public function update(int $id, array $datos): array {

        try {

            if (!$this->validarId($id)) {
                return $this->responder(false, 'Identificador inválido.');
            }

            if (!$this->validarDatosRequeridos($datos, [
                'soc_nombre',
                'soc_apellido_paterno',
                'soc_curp',
                'soc_fecha_nacimiento'
            ])) {
                return $this->responder(false, 'Completa los campos obligatorios.');
            }

            $socio = $this->modelo->obtenerPorId($id);

            if (!$socio || $socio['SOC_ESTADO'] !== 'ACTIVO') {
                return $this->responder(false, 'El socio no existe o está inactivo.');
            }

            $existente = $this->modelo->obtenerPorCurp($datos['soc_curp']);

            if ($existente && (int) $existente['SOC_ID'] !== $id) {
                return $this->responder(false, 'La CURP pertenece a otro socio.');
            }

            if (!app_fecha_no_futura($datos['soc_fecha_nacimiento'])) {
                return $this->responder(false, 'La fecha de nacimiento no puede ser futura.');
            }

            if (
                !empty($datos['soc_correo']) &&
                !app_es_correo_valido($datos['soc_correo'])
            ) {
                return $this->responder(false, 'El correo electrónico no es válido.');
            }

            $filas = $this->modelo->actualizar($id, $datos);

            $this->modelo->confirmarTransaccion();

            return $this->responder(
                $filas > 0,
                $filas > 0 ? 'Socio actualizado correctamente.' : 'No se realizaron cambios.'
            );

        } catch (Throwable $error) {

            try {
                $this->modelo->revertirTransaccion();
            } catch (Throwable $ignorado) {}

            $this->registrarError($error);

            return $this->responder(false, 'Ocurrió un error al actualizar el socio.');

        }
    }

    public function reactivar(int $id): array {

        try {

            if (!$this->validarId($id)) {
                return $this->responder(false, 'Identificador inválido.');
            }

            $filas = $this->modelo->reactivar($id);
            $this->modelo->confirmarTransaccion();

            return $this->responder(
                $filas > 0,
                $filas > 0 ? 'Socio reactivado correctamente.' : 'No se encontró un socio inactivo.'
            );

        } catch (Throwable $error) {

            try {
                $this->modelo->revertirTransaccion();
            } catch (Throwable $ignorado) {}

            $this->registrarError($error);

            return $this->responder(false, 'Ocurrió un error al reactivar al socio.');

        }
    }

    public function destroy(int $id): array {

        try {

            if (!$this->validarId($id)) {
                return $this->responder(false, 'Identificador inválido.');
            }

            $filas = $this->modelo->darDeBaja($id);

            $this->modelo->confirmarTransaccion();

            return $this->responder(
                $filas > 0,
                $filas > 0 ? 'Socio dado de baja correctamente.' : 'No se encontró un socio activo.'
            );

        } catch (Throwable $error) {

            try {
                $this->modelo->revertirTransaccion();
            } catch (Throwable $ignorado) {}

            $this->registrarError($error);

            return $this->responder(false, 'Ocurrió un error al dar de baja al socio.');

        }
    }

}