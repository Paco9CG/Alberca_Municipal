<?php

require_once __DIR__ . '/BaseModel.php';

// Historial de asignaciones de roles (tabla USUARIOS_ROLES)
class UsuarioRolModel extends BaseModel {

    private const BASE = "SELECT ur.ur_id, ur.usr_id, u.usr_nombre, r.rol_nombre,
            TO_CHAR(ur.ur_inicio, 'YYYY-MM-DD HH24:MI') AS ur_inicio,
            TO_CHAR(ur.ur_fin, 'YYYY-MM-DD HH24:MI') AS ur_fin
       FROM usuarios_roles ur
       JOIN usuarios u ON u.usr_id = ur.usr_id
       JOIN roles r ON r.rol_id = ur.rol_id";

    public function listar(): array {
        return $this->consultarTodos(self::BASE . ' ORDER BY u.usr_nombre, ur.ur_id DESC');
    }

    public function listarPorUsuario(int $usuarioId): array {
        return $this->consultarTodos(self::BASE . ' WHERE ur.usr_id = :id ORDER BY ur.ur_id DESC', ['id' => $usuarioId]);
    }

    public function listarPorRol(int $rolId): array {
        return $this->consultarTodos(self::BASE . ' WHERE ur.rol_id = :id ORDER BY ur.ur_id DESC', ['id' => $rolId]);
    }

    public function crear(array $datos): int {
        return $this->ejecutar(
            "INSERT INTO usuarios_roles (ur_inicio, usr_id, rol_id, ses_id)
             VALUES (TO_DATE(:inicio, 'YYYY-MM-DD'), :usr_id, :rol_id, :ses_id)",
            ['inicio' => $datos['ur_inicio'], 'usr_id' => $datos['usr_id'],
             'rol_id' => $datos['rol_id'], 'ses_id' => $datos['ses_id']]
        );
    }

    public function revocar(int $asignacionId): int {
        return $this->ejecutar(
            'UPDATE usuarios_roles SET ur_fin = SYSDATE WHERE ur_id = :id AND ur_fin IS NULL',
            ['id' => $asignacionId]
        );
    }
}