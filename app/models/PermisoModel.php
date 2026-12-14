<?php

require_once __DIR__ . '/BaseModel.php';

class PermisoModel extends BaseModel {

    // La máscara se traduce a nombres en la base; no se devuelve a la aplicación
    private const BASE = "SELECT r.rol_nombre,
        NVL(SUBSTR(
            CASE WHEN BITAND(TO_NUMBER(p.perm_permisos, 'XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX'), 1) > 0 THEN ', Socios' END ||
            CASE WHEN BITAND(TO_NUMBER(p.perm_permisos, 'XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX'), 2) > 0 THEN ', Inscribir y cancelar' END ||
            CASE WHEN BITAND(TO_NUMBER(p.perm_permisos, 'XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX'), 4) > 0 THEN ', Programar sesiones' END ||
            CASE WHEN BITAND(TO_NUMBER(p.perm_permisos, 'XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX'), 8) > 0 THEN ', Instructores y actividades' END ||
            CASE WHEN BITAND(TO_NUMBER(p.perm_permisos, 'XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX'), 16) > 0 THEN ', Mi agenda (instructor)' END ||
            CASE WHEN BITAND(TO_NUMBER(p.perm_permisos, 'XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX'), 32) > 0 THEN ', Usuarios y permisos' END ||
            CASE WHEN BITAND(TO_NUMBER(p.perm_permisos, 'XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX'), 64) > 0 THEN ', Bitácora' END ||
            CASE WHEN BITAND(TO_NUMBER(p.perm_permisos, 'XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX'), 128) > 0 THEN ', Ver sesiones' END
        , 3), 'Sin permisos') AS permisos,
            CASE WHEN p.perm_id = (SELECT MAX(x.perm_id) FROM permisos x WHERE x.rol_id = p.rol_id)
                 THEN 'Vigente' ELSE 'Anterior' END AS vigencia,
            TO_CHAR(p.perm_creado, 'YYYY-MM-DD HH24:MI') AS perm_creado, u.usr_nombre
       FROM permisos p
       JOIN roles r ON r.rol_id = p.rol_id
       JOIN sesiones s ON s.ses_id = p.ses_id
       JOIN usuarios u ON u.usr_id = s.usr_id";

    public function listar(): array {
        return $this->consultarTodos(self::BASE . ' ORDER BY r.rol_nombre, p.perm_id DESC');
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