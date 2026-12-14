<?php

require_once __DIR__ . '/BaseModel.php';

class BitacoraModel extends BaseModel {

    // Vista: bitácora con usuario e IP de la sesión
    public function listar(): array {
        return $this->consultarTodos(
            "SELECT v.fecha, v.usuario, v.ip, v.operacion, v.tabla,
                    CASE WHEN v.tabla = 'PERMISOS' THEN 'Cambio de permisos del rol ' ||
                        COALESCE((SELECT r.rol_nombre FROM roles r
                          WHERE r.rol_id = TO_NUMBER(REGEXP_SUBSTR(v.detalle, 'rol=([0-9]+)', 1, 1, NULL, 1))),
                            REGEXP_SUBSTR(v.detalle, 'rol=([^,]+)', 1, 1, NULL, 1))
                    WHEN v.tabla = 'USUARIOS_ROLES' THEN
                        CASE v.operacion WHEN 'INSERT' THEN 'Rol asignado a un usuario' ELSE 'Cambio en el rol de un usuario' END
                    ELSE REGEXP_REPLACE(REGEXP_REPLACE(REGEXP_REPLACE(v.detalle,
                        'curp=([A-Z0-9]{4})[A-Z0-9]{14}', 'curp=\\1**************'),
                        'tel=[^,|]*([0-9]{2})', 'tel=******\\1'),
                        '(\\(id=[0-9]+\\)|id=[0-9]+, )', '')
                    END AS detalle
               FROM v_bitacora v
              ORDER BY v.bit_id DESC FETCH FIRST 200 ROWS ONLY"
        );
    }
}