<?php

require_once __DIR__ . '/BaseModel.php';

// Usuarios de la aplicación (tabla USUARIOS); no son cuentas de Oracle
class UsuarioModel extends BaseModel {

    public function listar(): array {
        return $this->consultarTodos(
            'SELECT usr_id, usr_nombre FROM usuarios ORDER BY usr_nombre'
        );
    }

    public function obtenerPorNombre(string $nombre): ?array {
        return $this->consultarUno(
            'SELECT usr_id, usr_nombre, usr_pwd FROM usuarios WHERE usr_nombre = :nombre',
            ['nombre' => trim($nombre)]
        );
    }

    public function crear(array $datos): int {
        return $this->ejecutar(
            'INSERT INTO usuarios (usr_nombre, usr_pwd, ses_id) VALUES (:nombre, :pwd, :ses_id)',
            ['nombre' => $datos['usr_nombre'], 'pwd' => $datos['usr_pwd'], 'ses_id' => $datos['ses_id']]
        );
    }

    public function actualizarContrasena(int $id, string $hash): int {
        return $this->ejecutar(
            'UPDATE usuarios SET usr_pwd = :pwd WHERE usr_id = :id',
            ['pwd' => $hash, 'id' => $id]
        );
    }
}