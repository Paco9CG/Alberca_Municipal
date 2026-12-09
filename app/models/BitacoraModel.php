
<?php

require_once __DIR__ . '/BaseModel.php';

class BitacoraModel extends BaseModel {

    public function listar(): array {

        $sql = "
            SELECT
                bit_id,
                bit_fecha,
                bit_operacion,
                bit_tabla,
                bit_descripcion,
                ses_id
            FROM bitacora
            ORDER BY bit_fecha DESC
        ";

        return $this->consultarTodos($sql);

    }

    public function obtenerPorId(int $id): ?array {

        $sql = "
            SELECT *
            FROM bitacora
            WHERE bit_id = :id
        ";

        return $this->consultarUno($sql, [
            'id' => $id
        ]);

    }

    public function listarPorSesion(int $sesionId): array {

        $sql = "
            SELECT
                bit_id,
                bit_fecha,
                bit_operacion,
                bit_tabla,
                bit_descripcion,
                ses_id
            FROM bitacora
            WHERE ses_id = :ses_id
            ORDER BY bit_fecha DESC
        ";

        return $this->consultarTodos($sql, [
            'ses_id' => $sesionId
        ]);

    }

    public function listarPorTabla(string $tabla): array {

        $sql = "
            SELECT
                bit_id,
                bit_fecha,
                bit_operacion,
                bit_tabla,
                bit_descripcion,
                ses_id
            FROM bitacora
            WHERE bit_tabla = :tabla
            ORDER BY bit_fecha DESC
        ";

        return $this->consultarTodos($sql, [
            'tabla' => strtoupper(trim($tabla))
        ]);

    }

    public function registrar(array $datos): int {

        $sql = "
            INSERT INTO bitacora (
                bit_operacion,
                bit_tabla,
                bit_descripcion,
                ses_id
            ) VALUES (
                :operacion,
                :tabla,
                :descripcion,
                :ses_id
            )
        ";

        return $this->ejecutar($sql, [
            'operacion' => strtoupper(trim($datos['bit_operacion'])),
            'tabla' => strtoupper(trim($datos['bit_tabla'])),
            'descripcion' => $datos['bit_descripcion'] ?? null,
            'ses_id' => $datos['ses_id']
        ]);

    }

}
