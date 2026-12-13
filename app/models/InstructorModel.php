<?php

require_once __DIR__ . '/BaseModel.php';

class InstructorModel extends BaseModel {

    public function listar(): array {

        $sql = "
            SELECT
                ins_id,
                ins_nombre,
                ins_apellido_paterno,
                ins_apellido_materno,
                ins_nombre_completo,
                ins_especialidad,
                ins_telefono,
                ins_correo,
                ins_estado,
                ses_id
            FROM instructores
            ORDER BY ins_apellido_paterno, ins_nombre
        ";

        return $this->consultarTodos($sql);

    }

    public function listarActivos(): array {

        $sql = "
            SELECT
                ins_id,
                ins_nombre,
                ins_apellido_paterno,
                ins_apellido_materno,
                ins_nombre_completo,
                ins_especialidad,
                ins_telefono,
                ins_correo,
                ins_estado
            FROM instructores
            WHERE ins_estado = 'ACTIVO'
            ORDER BY ins_apellido_paterno, ins_nombre
        ";

        return $this->consultarTodos($sql);

    }

    public function obtenerPorId(int $id): ?array {

        $sql = "
            SELECT *
            FROM instructores
            WHERE ins_id = :id
        ";

        return $this->consultarUno($sql, [
            'id' => $id
        ]);

    }

    public function crear(array $datos): int {

        $sql = "
            INSERT INTO instructores (
                ins_nombre,
                ins_apellido_paterno,
                ins_apellido_materno,
                ins_especialidad,
                ins_telefono,
                ins_correo,
                ses_id
            ) VALUES (
                :nombre,
                :apellido_paterno,
                :apellido_materno,
                :especialidad,
                :telefono,
                :correo,
                :ses_id
            )
        ";

        return $this->ejecutar($sql, [
            'nombre' => trim($datos['ins_nombre']),
            'apellido_paterno' => trim($datos['ins_apellido_paterno']),
            'apellido_materno' => $datos['ins_apellido_materno'] ?? null,
            'especialidad' => $datos['ins_especialidad'] ?? null,
            'telefono' => $datos['ins_telefono'] ?? null,
            'correo' => $datos['ins_correo'] ?? null,
            'ses_id' => $datos['ses_id']
        ]);

    }

    public function actualizar(int $id, array $datos): int {

        $sql = "
            UPDATE instructores
            SET
                ins_nombre = :nombre,
                ins_apellido_paterno = :apellido_paterno,
                ins_apellido_materno = :apellido_materno,
                ins_especialidad = :especialidad,
                ins_telefono = :telefono,
                ins_correo = :correo
            WHERE ins_id = :id
        ";

        return $this->ejecutar($sql, [
            'nombre' => trim($datos['ins_nombre']),
            'apellido_paterno' => trim($datos['ins_apellido_paterno']),
            'apellido_materno' => $datos['ins_apellido_materno'] ?? null,
            'especialidad' => $datos['ins_especialidad'] ?? null,
            'telefono' => $datos['ins_telefono'] ?? null,
            'correo' => $datos['ins_correo'] ?? null,
            'id' => $id
        ]);

    }

    public function darDeBaja(int $id): int {

        $sql = "
            UPDATE instructores
            SET ins_estado = 'INACTIVO'
            WHERE ins_id = :id
              AND ins_estado = 'ACTIVO'
        ";

        return $this->ejecutar($sql, [
            'id' => $id
        ]);

    }

    public function reactivar(int $id): int {

        $sql = "
            UPDATE instructores
            SET ins_estado = 'ACTIVO'
            WHERE ins_id = :id
              AND ins_estado = 'INACTIVO'
        ";

        return $this->ejecutar($sql, [
            'id' => $id
        ]);

    }

    public function asignarCuenta(int $id, int $usuarioId): int {
        return $this->ejecutar(
            'UPDATE instructores SET usr_id = :usr WHERE ins_id = :id',
            ['usr' => $usuarioId, 'id' => $id]
        );
    }

}