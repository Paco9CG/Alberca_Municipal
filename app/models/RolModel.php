<?php

require_once __DIR__ . '/BaseModel.php';

class RolModel extends BaseModel {

    public function listar(): array {
        return $this->consultarTodos('SELECT rol_id, rol_nombre FROM roles ORDER BY rol_nombre');
    }
}