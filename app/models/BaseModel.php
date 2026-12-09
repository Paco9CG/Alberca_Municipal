
<?php

require_once __DIR__ . '/../config/conexion.php';

class BaseModel {

    protected $conexion;

    public function __construct() {

        $this->conexion = obtenerConexion();

    }

    /**
     * Prepara una consulta y vincula sus parámetros.
     * El arreglo se recibe por referencia para conservar
     * las variables hasta que OCI8 ejecute la sentencia.
     */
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

    /**
     * Devuelve todos los registros de una consulta.
     */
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

    /**
     * Devuelve un solo registro.
     */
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

    /**
     * Ejecuta INSERT, UPDATE o DELETE.
     * No confirma la transacción automáticamente.
     */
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

}