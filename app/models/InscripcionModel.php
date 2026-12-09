
<?php

require_once __DIR__ . '/BaseModel.php';

class InscripcionModel extends BaseModel {

    public function listar(): array {

        $sql = "
            SELECT
                i.inc_id,
                i.inc_fecha,
                i.inc_estado,
                i.soc_id,
                i.sea_id,
                i.ses_id,
                s.soc_nombre_completo,
                t.tse_nombre,
                sa.sea_fecha,
                sa.sea_hora_inicio,
                sa.sea_hora_fin
            FROM inscripciones i,
                 socios s,
                 sesiones_alberca sa,
                 tipos_sesion t
            WHERE i.soc_id = s.soc_id
              AND i.sea_id = sa.sea_id
              AND sa.tse_id = t.tse_id
            ORDER BY i.inc_fecha DESC
        ";

        return $this->consultarTodos($sql);

    }

    public function obtenerPorId(int $id): ?array {

        $sql = "
            SELECT *
            FROM inscripciones
            WHERE inc_id = :id
        ";

        return $this->consultarUno($sql, [
            'id' => $id
        ]);

    }

    public function listarPorSocio(int $socioId): array {

        $sql = "
            SELECT
                i.inc_id,
                i.inc_fecha,
                i.inc_estado,
                i.sea_id,
                sa.sea_fecha,
                sa.sea_hora_inicio,
                sa.sea_hora_fin,
                t.tse_nombre
            FROM inscripciones i,
                 sesiones_alberca sa,
                 tipos_sesion t
            WHERE i.sea_id = sa.sea_id
              AND sa.tse_id = t.tse_id
              AND i.soc_id = :socio_id
            ORDER BY i.inc_fecha DESC
        ";

        return $this->consultarTodos($sql, [
            'socio_id' => $socioId
        ]);

    }

    public function listarPorSesion(int $sesionAlbercaId): array {

        $sql = "
            SELECT
                i.inc_id,
                i.inc_fecha,
                i.inc_estado,
                s.soc_id,
                s.soc_nombre_completo,
                s.soc_telefono,
                s.soc_correo
            FROM inscripciones i, socios s
            WHERE i.soc_id = s.soc_id
              AND i.sea_id = :sea_id
            ORDER BY s.soc_apellido_paterno, s.soc_nombre
        ";

        return $this->consultarTodos($sql, [
            'sea_id' => $sesionAlbercaId
        ]);

    }

    public function crear(array $datos): int {

        $sql = "
            INSERT INTO inscripciones (
                soc_id,
                sea_id,
                ses_id
            ) VALUES (
                :soc_id,
                :sea_id,
                :ses_id
            )
        ";

        return $this->ejecutar($sql, [
            'soc_id' => $datos['soc_id'],
            'sea_id' => $datos['sea_id'],
            'ses_id' => $datos['ses_id']
        ]);

    }

    public function cancelar(int $id): int {

        $sql = "
            UPDATE inscripciones
            SET inc_estado = 'CANCELADA'
            WHERE inc_id = :id
              AND inc_estado = 'ACTIVA'
        ";

        return $this->ejecutar($sql, [
            'id' => $id
        ]);

    }

}
