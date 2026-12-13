<?php

require_once __DIR__ . '/BaseModel.php';

class RolModel extends BaseModel {

    public function listar(): array {
        return $this->consultarTodos('SELECT rol_id, rol_nombre FROM roles ORDER BY rol_nombre');
    }

    public function obtenerPorId(int $id): ?array {
        return $this->consultarUno('SELECT rol_id, rol_nombre FROM roles WHERE rol_id = :id', ['id' => $id]);
    }

    public function obtenerPorNombre(string $nombre): ?array {
        return $this->consultarUno(
            'SELECT rol_id, rol_nombre FROM roles WHERE LOWER(rol_nombre) = LOWER(:nombre)',
            ['nombre' => trim($nombre)]
        );
    }

    public function crear(array $datos): int {
        return $this->ejecutar(
            'INSERT INTO roles (rol_nombre, ses_id) VALUES (:nombre, :ses_id)',
            ['nombre' => trim($datos['rol_nombre']), 'ses_id' => $datos['ses_id']]
        );
    }

    public function actualizar(int $id, array $datos): int {
        return $this->ejecutar(
            'UPDATE roles SET rol_nombre = :nombre WHERE rol_id = :id',
            ['nombre' => trim($datos['rol_nombre']), 'id' => $id]
        );
    }
}