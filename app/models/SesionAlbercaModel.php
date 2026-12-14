<?php

require_once __DIR__ . '/BaseModel.php';

class SesionAlbercaModel extends BaseModel {

    // Vista con join y función
    public function listar(): array {
        return $this->consultarTodos(
            'SELECT v.*, ROUND(s.sea_duracion_minutos) AS duracion
               FROM v_sesiones_ocupacion v
               JOIN sesiones_alberca s ON s.sea_id = v.sea_id
              ORDER BY v.fecha, v.hora_inicio'
        );
    }

    public function listarProgramadas(): array {
        return $this->consultarTodos(
            "SELECT * FROM v_sesiones_ocupacion WHERE estado = 'PROGRAMADA' ORDER BY fecha, hora_inicio"
        );
    }

    // Subconsulta en WHERE: ocupación mayor que el promedio
    public function listarSobrePromedio(): array {
        return $this->consultarTodos(
            'SELECT v.actividad, v.fecha, v.hora_inicio, v.inscritos, v.cupo
               FROM v_sesiones_ocupacion v
              WHERE v.inscritos / v.cupo > (SELECT AVG(s.sea_inscritos / s.sea_cupo) FROM sesiones_alberca s)
              ORDER BY v.fecha, v.hora_inicio'
        );
    }

    public function agendaInstructor(int $usuarioId): array {
        return $this->consultarTodos(
            'SELECT v.sea_id, v.actividad, v.fecha, v.hora_inicio, v.hora_fin,
                    ROUND(s.sea_duracion_minutos) AS duracion, v.inscritos, v.estado
               FROM v_sesiones_ocupacion v
               JOIN sesiones_alberca s ON s.sea_id = v.sea_id
              WHERE v.instructor_usr_id = :usr ORDER BY v.fecha, v.hora_inicio',
            ['usr' => $usuarioId]
        );
    }

    public function asistencia(int $sesionId, int $usuarioId): array {
        return $this->consultarTodos(
            'SELECT socio FROM v_lista_asistencia
              WHERE sea_id = :sea AND instructor_usr_id = :usr ORDER BY socio',
            ['sea' => $sesionId, 'usr' => $usuarioId]
        );
    }

    public function obtenerPorId(int $id): ?array {
        return $this->consultarUno(
            "SELECT sea_id, TO_CHAR(sea_fecha, 'YYYY-MM-DD') AS sea_fecha,
                    TO_CHAR(sea_hora_inicio, 'HH24:MI') AS sea_hora_inicio,
                    TO_CHAR(sea_hora_fin, 'HH24:MI') AS sea_hora_fin,
                    sea_cupo, sea_costo, sea_estado, ins_id, tse_id
               FROM sesiones_alberca WHERE sea_id = :id",
            ['id' => $id]
        );
    }

    private function parametros(array $datos): array {
        return [
            'fecha' => $datos['sea_fecha'],
            'inicio' => $datos['sea_fecha'] . ' ' . $datos['sea_hora_inicio'],
            'fin' => $datos['sea_fecha'] . ' ' . $datos['sea_hora_fin'],
            'cupo' => $datos['sea_cupo'],
            'costo' => ($datos['sea_costo'] ?? '') === '' ? 0 : $datos['sea_costo'],
            'ins_id' => $datos['ins_id'],
            'tse_id' => $datos['tse_id'],
        ];
    }

    public function crear(array $datos): int {
        return $this->ejecutar(
            "INSERT INTO sesiones_alberca (sea_fecha, sea_hora_inicio, sea_hora_fin, sea_cupo,
                    sea_costo, ins_id, tse_id, ses_id)
             VALUES (TO_DATE(:fecha, 'YYYY-MM-DD'), TO_DATE(:inicio, 'YYYY-MM-DD HH24:MI'),
                    TO_DATE(:fin, 'YYYY-MM-DD HH24:MI'), :cupo, :costo, :ins_id, :tse_id, :ses_id)",
            $this->parametros($datos) + ['ses_id' => $datos['ses_id']]
        );
    }

    public function actualizar(int $id, array $datos): int {
        return $this->ejecutar(
            "UPDATE sesiones_alberca SET sea_fecha = TO_DATE(:fecha, 'YYYY-MM-DD'),
                    sea_hora_inicio = TO_DATE(:inicio, 'YYYY-MM-DD HH24:MI'),
                    sea_hora_fin = TO_DATE(:fin, 'YYYY-MM-DD HH24:MI'),
                    sea_cupo = :cupo, sea_costo = :costo, ins_id = :ins_id, tse_id = :tse_id
              WHERE sea_id = :id",
            $this->parametros($datos) + ['id' => $id]
        );
    }

    public function cambiarEstado(int $id, string $estado): int {
        return $this->ejecutar(
            'UPDATE sesiones_alberca SET sea_estado = :estado WHERE sea_id = :id',
            ['estado' => strtoupper(trim($estado)), 'id' => $id]
        );
    }
}