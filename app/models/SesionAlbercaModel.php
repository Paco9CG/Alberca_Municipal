
<?php

require_once __DIR__ . '/BaseModel.php';

class SesionAlbercaModel extends BaseModel {

    public function listar(): array {

        $sql = "
            SELECT
                sa.sea_id,
                sa.sea_fecha,
                sa.sea_hora_inicio,
                sa.sea_hora_fin,
                sa.sea_duracion_minutos,
                sa.sea_cupo,
                sa.sea_costo,
                sa.sea_estado,
                sa.ins_id,
                sa.tse_id,
                sa.ses_id,
                i.ins_nombre_completo,
                t.tse_nombre
            FROM sesiones_alberca sa,
                 instructores i,
                 tipos_sesion t
            WHERE sa.ins_id = i.ins_id
              AND sa.tse_id = t.tse_id
            ORDER BY sa.sea_fecha, sa.sea_hora_inicio
        ";

        return $this->consultarTodos($sql);

    }

    public function listarProgramadas(): array {

        $sql = "
            SELECT
                sa.sea_id,
                sa.sea_fecha,
                sa.sea_hora_inicio,
                sa.sea_hora_fin,
                sa.sea_duracion_minutos,
                sa.sea_cupo,
                sa.sea_costo,
                sa.sea_estado,
                i.ins_nombre_completo,
                t.tse_nombre
            FROM sesiones_alberca sa,
                 instructores i,
                 tipos_sesion t
            WHERE sa.ins_id = i.ins_id
              AND sa.tse_id = t.tse_id
              AND sa.sea_estado = 'PROGRAMADA'
            ORDER BY sa.sea_fecha, sa.sea_hora_inicio
        ";

        return $this->consultarTodos($sql);

    }

    public function obtenerPorId(int $id): ?array {

        $sql = "
            SELECT *
            FROM sesiones_alberca
            WHERE sea_id = :id
        ";

        return $this->consultarUno($sql, [
            'id' => $id
        ]);

    }

    public function crear(array $datos): int {

        $sql = "
            INSERT INTO sesiones_alberca (
                sea_fecha,
                sea_hora_inicio,
                sea_hora_fin,
                sea_cupo,
                sea_costo,
                ins_id,
                tse_id,
                ses_id
            ) VALUES (
                TO_DATE(:fecha, 'YYYY-MM-DD'),
                TO_DATE(:hora_inicio, 'HH24:MI'),
                TO_DATE(:hora_fin, 'HH24:MI'),
                :cupo,
                :costo,
                :ins_id,
                :tse_id,
                :ses_id
            )
        ";

        return $this->ejecutar($sql, [
            'fecha' => $datos['sea_fecha'],
            'hora_inicio' => $datos['sea_hora_inicio'],
            'hora_fin' => $datos['sea_hora_fin'],
            'cupo' => $datos['sea_cupo'],
            'costo' => $datos['sea_costo'] ?? 0,
            'ins_id' => $datos['ins_id'],
            'tse_id' => $datos['tse_id'],
            'ses_id' => $datos['ses_id']
        ]);

    }

    public function actualizar(int $id, array $datos): int {

        $sql = "
            UPDATE sesiones_alberca
            SET
                sea_fecha = TO_DATE(:fecha, 'YYYY-MM-DD'),
                sea_hora_inicio = TO_DATE(:hora_inicio, 'HH24:MI'),
                sea_hora_fin = TO_DATE(:hora_fin, 'HH24:MI'),
                sea_cupo = :cupo,
                sea_costo = :costo,
                ins_id = :ins_id,
                tse_id = :tse_id
            WHERE sea_id = :id
        ";

        return $this->ejecutar($sql, [
            'fecha' => $datos['sea_fecha'],
            'hora_inicio' => $datos['sea_hora_inicio'],
            'hora_fin' => $datos['sea_hora_fin'],
            'cupo' => $datos['sea_cupo'],
            'costo' => $datos['sea_costo'] ?? 0,
            'ins_id' => $datos['ins_id'],
            'tse_id' => $datos['tse_id'],
            'id' => $id
        ]);

    }

    public function cambiarEstado(int $id, string $estado): int {

        $sql = "
            UPDATE sesiones_alberca
            SET sea_estado = :estado
            WHERE sea_id = :id
        ";

        return $this->ejecutar($sql, [
            'estado' => strtoupper(trim($estado)),
            'id' => $id
        ]);

    }

}
