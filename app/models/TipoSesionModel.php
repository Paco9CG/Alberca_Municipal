
<?php

require_once __DIR__ . '/BaseModel.php';

class TipoSesionModel extends BaseModel {

    public function listar(): array {

        $sql = "
            SELECT
                tse_id,
                tse_nombre,
                tse_descripcion,
                tse_duracion_min,
                tse_estado,
                ses_id
            FROM tipos_sesion
            ORDER BY tse_nombre
        ";

        return $this->consultarTodos($sql);

    }

    public function listarActivos(): array {

        $sql = "
            SELECT
                tse_id,
                tse_nombre,
                tse_descripcion,
                tse_duracion_min,
                tse_estado
            FROM tipos_sesion
            WHERE tse_estado = 'ACTIVO'
            ORDER BY tse_nombre
        ";

        return $this->consultarTodos($sql);

    }

    public function obtenerPorId(int $id): ?array {

        $sql = "
            SELECT *
            FROM tipos_sesion
            WHERE tse_id = :id
        ";

        return $this->consultarUno($sql, [
            'id' => $id
        ]);

    }

    public function crear(array $datos): int {

        $sql = "
            INSERT INTO tipos_sesion (
                tse_nombre,
                tse_descripcion,
                tse_duracion_min,
                ses_id
            ) VALUES (
                :nombre,
                :descripcion,
                :duracion,
                :ses_id
            )
        ";

        return $this->ejecutar($sql, [
            'nombre' => trim($datos['tse_nombre']),
            'descripcion' => $datos['tse_descripcion'] ?? null,
            'duracion' => $datos['tse_duracion_min'],
            'ses_id' => $datos['ses_id']
        ]);

    }

    public function actualizar(int $id, array $datos): int {

        $sql = "
            UPDATE tipos_sesion
            SET
                tse_nombre = :nombre,
                tse_descripcion = :descripcion,
                tse_duracion_min = :duracion
            WHERE tse_id = :id
        ";

        return $this->ejecutar($sql, [
            'nombre' => trim($datos['tse_nombre']),
            'descripcion' => $datos['tse_descripcion'] ?? null,
            'duracion' => $datos['tse_duracion_min'],
            'id' => $id
        ]);

    }

    public function cambiarEstado(int $id, string $estado): int {

        $sql = "
            UPDATE tipos_sesion
            SET tse_estado = :estado
            WHERE tse_id = :id
        ";

        return $this->ejecutar($sql, [
            'estado' => strtoupper(trim($estado)),
            'id' => $id
        ]);

    }

}
