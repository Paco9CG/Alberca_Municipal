<?php

require_once __DIR__ . '/../config/conexion.php';

class BaseModel {

    protected $conexion;

    public function __construct($conexion = null) {

        $this->conexion = $conexion ?? obtenerConexion();

    }

    protected function prepararConsulta(
        string $sql,
        array &$parametros
    ) {

        $sentencia = oci_parse($this->conexion, $sql);

        if (!$sentencia) {

            $error = oci_error($this->conexion);

            throw new RuntimeException(
                'Error al preparar la consulta: ' .
                ($error['message'] ?? 'Error desconocido.')
            );

        }

        foreach ($parametros as $nombre => &$valor) {

            $nombreParametro = str_starts_with($nombre, ':')
                ? $nombre
                : ':' . $nombre;

            if (!oci_bind_by_name(
                $sentencia,
                $nombreParametro,
                $valor
            )) {

                $error = oci_error($sentencia);

                oci_free_statement($sentencia);

                throw new RuntimeException(
                    'Error al vincular un parámetro: ' .
                    ($error['message'] ?? 'Error desconocido.')
                );

            }

        }

        unset($valor);

        return $sentencia;

    }

    protected function consultarTodos(
        string $sql,
        array $parametros = []
    ): array {

        $sentencia = $this->prepararConsulta(
            $sql,
            $parametros
        );

        if (!oci_execute($sentencia, OCI_NO_AUTO_COMMIT)) {

            $error = oci_error($sentencia);

            oci_free_statement($sentencia);

            throw new RuntimeException(
                'Error al ejecutar la consulta: ' .
                ($error['message'] ?? 'Error desconocido.')
            );

        }

        $resultados = [];

        while ($fila = oci_fetch_assoc($sentencia)) {
            $resultados[] = $fila;
        }

        oci_free_statement($sentencia);

        return $resultados;

    }

    protected function consultarUno(
        string $sql,
        array $parametros = []
    ): ?array {

        $sentencia = $this->prepararConsulta(
            $sql,
            $parametros
        );

        if (!oci_execute($sentencia, OCI_NO_AUTO_COMMIT)) {

            $error = oci_error($sentencia);

            oci_free_statement($sentencia);

            throw new RuntimeException(
                'Error al ejecutar la consulta: ' .
                ($error['message'] ?? 'Error desconocido.')
            );

        }

        $resultado = oci_fetch_assoc($sentencia) ?: null;

        oci_free_statement($sentencia);

        return $resultado;

    }

    protected function ejecutar(
        string $sql,
        array $parametros = []
    ): int {

        $sentencia = $this->prepararConsulta(
            $sql,
            $parametros
        );

        if (!oci_execute($sentencia, OCI_NO_AUTO_COMMIT)) {

            $error = oci_error($sentencia);

            oci_free_statement($sentencia);

            throw new RuntimeException(
                'Error al ejecutar la operación: ' .
                ($error['message'] ?? 'Error desconocido.')
            );

        }

        $filasAfectadas = oci_num_rows($sentencia);

        oci_free_statement($sentencia);

        return $filasAfectadas;

    }

    public function confirmarTransaccion(): bool {

        if (!oci_commit($this->conexion)) {

            $error = oci_error($this->conexion);

            throw new RuntimeException(
                'Error al confirmar la transacción: ' .
                ($error['message'] ?? 'Error desconocido.')
            );

        }

        return true;

    }

    public function revertirTransaccion(): bool {

        if (!oci_rollback($this->conexion)) {

            $error = oci_error($this->conexion);

            throw new RuntimeException(
                'Error al revertir la transacción: ' .
                ($error['message'] ?? 'Error desconocido.')
            );

        }

        return true;

    }

}