
<?php

require_once __DIR__ . '/BaseModel.php';

class UsuarioModel extends BaseModel {

    public function listar(): array {

        $sql = "
            SELECT
                usr_id,
                usr_nombre,
                usr_creado,
                ses_id
            FROM usuarios
            ORDER BY usr_nombre
        ";

        return $this->consultarTodos($sql);

    }

    public function obtenerPorId(int $id): ?array {

        $sql = "
            SELECT
                usr_id,
                usr_nombre,
                usr_creado,
                ses_id
            FROM usuarios
            WHERE usr_id = :id
        ";

        return $this->consultarUno($sql, [
            'id' => $id
        ]);

    }

    public function obtenerPorNombre(string $nombre): ?array {

        $sql = "
            SELECT
                usr_id,
                usr_nombre,
                usr_pwd,
                usr_creado,
                ses_id
            FROM usuarios
            WHERE usr_nombre = :nombre
        ";

        return $this->consultarUno($sql, [
            'nombre' => trim($nombre)
        ]);

    }

    public function crear(array $datos): int {

        $sql = "
            INSERT INTO usuarios (
                usr_nombre,
                usr_pwd,
                ses_id
            ) VALUES (
                :nombre,
                :contrasena,
                :ses_id
            )
        ";

        return $this->ejecutar($sql, [
            'nombre' => trim($datos['usr_nombre']),
            'contrasena' => $datos['usr_pwd'],
            'ses_id' => $datos['ses_id']
        ]);

    }

    public function actualizar(int $id, array $datos): int {

        $sql = "
            UPDATE usuarios
            SET usr_nombre = :nombre
            WHERE usr_id = :id
        ";

        return $this->ejecutar($sql, [
            'nombre' => trim($datos['usr_nombre']),
            'id' => $id
        ]);

    }

    public function actualizarContrasena(
        int $id,
        string $contrasena
    ): int {

        $sql = "
            UPDATE usuarios
            SET usr_pwd = :contrasena
            WHERE usr_id = :id
        ";

        return $this->ejecutar($sql, [
            'contrasena' => $contrasena,
            'id' => $id
        ]);

    }

}
