<?php

require_once __DIR__ . '/BaseModel.php';

class InscripcionModel extends BaseModel {

    private const BASE = "SELECT i.inc_id, TO_CHAR(i.inc_fecha, 'YYYY-MM-DD HH24:MI') AS inc_fecha,
            i.inc_estado, i.sea_id, s.soc_nombre_completo, t.tse_nombre,
            TO_CHAR(sa.sea_fecha, 'YYYY-MM-DD') AS sea_fecha
       FROM inscripciones i
       JOIN socios s ON s.soc_id = i.soc_id
       JOIN sesiones_alberca sa ON sa.sea_id = i.sea_id
       JOIN tipos_sesion t ON t.tse_id = sa.tse_id";

    public function listar(): array {
        return $this->consultarTodos(self::BASE . ' ORDER BY i.inc_fecha DESC');
    }

    public function listarPorSesion(int $sesionAlbercaId): array {
        return $this->consultarTodos(
            self::BASE . ' WHERE i.sea_id = :sea ORDER BY s.soc_apellido_paterno, s.soc_nombre',
            ['sea' => $sesionAlbercaId]
        );
    }

    // La regla vive en la base: aquí solo se llama al procedimiento
    public function inscribir(int $socioId, int $sesionAlbercaId, int $sesionId): void {
        $this->ejecutar(
            'BEGIN prc_inscribir_socio(:soc, :sea, :ses); END;',
            ['soc' => $socioId, 'sea' => $sesionAlbercaId, 'ses' => $sesionId]
        );
    }

    public function cancelar(int $id, int $sesionId): void {
        $this->ejecutar('BEGIN prc_cancelar_inscripcion(:id, :ses); END;', ['id' => $id, 'ses' => $sesionId]);
    }
}