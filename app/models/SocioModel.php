<?php

require_once __DIR__ . '/BaseModel.php';

class SocioModel extends BaseModel {

    private const COLUMNAS = "s.soc_id, s.soc_nombre, s.soc_apellido_paterno, s.soc_apellido_materno,
        s.soc_nombre_completo, s.soc_curp, TO_CHAR(s.soc_fecha_nacimiento, 'YYYY-MM-DD') AS soc_fecha_nacimiento,
        s.soc_telefono, s.soc_correo, s.soc_estado";

    // Subconsulta en columna: inscripciones activas de cada socio
    public function listar(): array {
        return $this->consultarTodos(
            "SELECT s.soc_id, s.soc_nombre_completo,
                    RPAD(SUBSTR(s.soc_curp, 1, 4), 18, '*') AS soc_curp,
                    s.soc_telefono, s.soc_estado,
                    (SELECT COUNT(*) FROM inscripciones i
                      WHERE i.soc_id = s.soc_id AND i.inc_estado = 'ACTIVA') AS activas
               FROM socios s
              ORDER BY s.soc_apellido_paterno, s.soc_nombre"
        );
    }

    public function obtenerPorId(int $id): ?array {
        return $this->consultarUno(
            'SELECT ' . self::COLUMNAS . ' FROM socios s WHERE s.soc_id = :id',
            ['id' => $id]
        );
    }

    public function obtenerPorCurp(string $curp): ?array {
        return $this->consultarUno(
            'SELECT soc_id FROM socios WHERE soc_curp = :curp',
            ['curp' => strtoupper(trim($curp))]
        );
    }

    private function parametros(array $datos): array {
        return [
            'nombre' => trim($datos['soc_nombre']),
            'paterno' => trim($datos['soc_apellido_paterno']),
            'materno' => trim($datos['soc_apellido_materno'] ?? ''),
            'curp' => strtoupper(trim($datos['soc_curp'])),
            'nacimiento' => $datos['soc_fecha_nacimiento'],
            'telefono' => trim($datos['soc_telefono'] ?? ''),
            'correo' => trim($datos['soc_correo'] ?? ''),
        ];
    }

    public function crear(array $datos): int {
        return $this->ejecutar(
            "INSERT INTO socios (soc_nombre, soc_apellido_paterno, soc_apellido_materno, soc_curp,
                    soc_fecha_nacimiento, soc_telefono, soc_correo, ses_id)
             VALUES (:nombre, :paterno, :materno, :curp, TO_DATE(:nacimiento, 'YYYY-MM-DD'),
                    :telefono, :correo, :ses_id)",
            $this->parametros($datos) + ['ses_id' => $datos['ses_id']]
        );
    }

    public function actualizar(int $id, array $datos): int {
        return $this->ejecutar(
            "UPDATE socios SET soc_nombre = :nombre, soc_apellido_paterno = :paterno,
                    soc_apellido_materno = :materno, soc_curp = :curp,
                    soc_fecha_nacimiento = TO_DATE(:nacimiento, 'YYYY-MM-DD'),
                    soc_telefono = :telefono, soc_correo = :correo
              WHERE soc_id = :id",
            $this->parametros($datos) + ['id' => $id]
        );
    }

    public function darDeBaja(int $id): int {
        return $this->ejecutar(
            "UPDATE socios SET soc_estado = 'INACTIVO' WHERE soc_id = :id AND soc_estado = 'ACTIVO'",
            ['id' => $id]
        );
    }

    public function reactivar(int $id): int {
        return $this->ejecutar(
            "UPDATE socios SET soc_estado = 'ACTIVO' WHERE soc_id = :id AND soc_estado <> 'ACTIVO'",
            ['id' => $id]
        );
    }

}