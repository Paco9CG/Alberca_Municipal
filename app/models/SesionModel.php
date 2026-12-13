<?php

require_once __DIR__ . '/BaseModel.php';

// Sesiones de la aplicación (tabla SESIONES)
class SesionModel extends BaseModel {

    // Solo una sesión abierta por usuario
    public function cerrarAbiertas(int $usuarioId): int {
        return $this->ejecutar(
            'UPDATE sesiones SET ses_fin = SYSDATE WHERE usr_id = :usr AND ses_fin IS NULL',
            ['usr' => $usuarioId]
        );
    }

    public function crear(int $usuarioId, string $token, string $ip): int {
        return $this->ejecutar(
            'INSERT INTO sesiones (ses_token, usr_id, ses_ip) VALUES (:token, :usr, :ip)',
            ['token' => $token, 'usr' => $usuarioId, 'ip' => substr($ip, 0, 15)]
        );
    }

    public function obtenerPorToken(string $token): ?array {
        return $this->consultarUno(
            'SELECT ses_id FROM sesiones WHERE ses_token = :token',
            ['token' => $token]
        );
    }

    // Devuelve 0 si la sesión se cerró o pasó 30 minutos sin actividad
    public function tocar(int $sesionId): int {
        return $this->ejecutar(
            'UPDATE sesiones SET ses_ultima_actividad = SYSDATE
              WHERE ses_id = :id AND ses_fin IS NULL
                AND ses_ultima_actividad > SYSDATE - 30 / 1440',
            ['id' => $sesionId]
        );
    }

    public function cerrar(int $sesionId): int {
        return $this->ejecutar(
            'UPDATE sesiones SET ses_fin = SYSDATE WHERE ses_id = :id AND ses_fin IS NULL',
            ['id' => $sesionId]
        );
    }
}