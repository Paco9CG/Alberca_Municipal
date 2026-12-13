<?php

require_once __DIR__ . '/BaseModel.php';

class PermisoModel extends BaseModel {

    private const BASE = "SELECT p.perm_id, p.rol_id, r.rol_nombre, p.perm_permisos,
            TO_CHAR(p.perm_creado, 'YYYY-MM-DD HH24:MI') AS perm_creado, u.usr_nombre
       FROM permisos p
       JOIN roles r ON r.rol_id = p.rol_id
       JOIN sesiones s ON s.ses_id = p.ses_id
       JOIN usuarios u ON u.usr_id = s.usr_id";

    public function listar(): array {
        return $this->consultarTodos(self::BASE . ' ORDER BY r.rol_nombre, p.perm_id DESC');
    }

    public function obtenerPorId(int $id): ?array {
        return $this->consultarUno(self::BASE . ' WHERE p.perm_id = :id', ['id' => $id]);
    }

    public function listarPorRol(int $rolId): array {
        return $this->consultarTodos(self::BASE . ' WHERE p.rol_id = :rol ORDER BY p.perm_id DESC', ['rol' => $rolId]);
    }

    // Cada cambio es una fila nueva (historial)
    public function crear(array $datos): int {
        return $this->ejecutar(
            'INSERT INTO permisos (perm_permisos, ses_id, rol_id) VALUES (:mascara, :ses_id, :rol_id)',
            ['mascara' => $datos['perm_permisos'], 'ses_id' => $datos['ses_id'], 'rol_id' => $datos['rol_id']]
        );
    }

    public function tienePermiso(int $usuarioId, int $bit): bool {
        $fila = $this->consultarUno(
            'SELECT fn_tiene_permiso(:usr, :bit) AS permitido FROM dual',
            ['usr' => $usuarioId, 'bit' => $bit]
        );
        return (int) ($fila['PERMITIDO'] ?? 0) === 1;
    }
}