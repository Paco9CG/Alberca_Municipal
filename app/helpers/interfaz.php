<?php

function app_tabla(array $filas, array $columnas, ?callable $acciones = null): void {
    if (!$filas) {
        echo '<p class="vacio">Aún no hay registros.</p>';
        return;
    }
    echo '<div class="tabla"><table><tr>';
    foreach ($columnas as $titulo) {
        echo '<th>' . app_html($titulo) . '</th>';
    }
    echo $acciones ? '<th>Acciones</th></tr>' : '</tr>';
    foreach ($filas as $fila) {
        echo '<tr>';
        foreach (array_keys($columnas) as $clave) {
            $valor = app_html($fila[$clave] ?? '');
            if (str_ends_with($clave, 'ESTADO') || $clave === 'VIGENCIA') {
                $tono = in_array($valor, ['ACTIVO', 'ACTIVA', 'PROGRAMADA', 'Vigente'], true) ? ' bien'
                    : (in_array($valor, ['CANCELADA', 'INACTIVO'], true) ? ' mal' : '');
                $valor = '<span class="estado' . $tono . '">' . $valor . '</span>';
            }
            echo '<td>' . $valor . '</td>';
        }
        if ($acciones) {
            echo '<td><div class="acciones">';
            $acciones($fila);
            echo '</div></td>';
        }
        echo '</tr>';
    }
    echo '</table></div>';
}

function app_boton(string $accion, array $campos, string $texto): void {
    echo '<form method="post" class="linea">' . app_campo_csrf();
    echo '<input type="hidden" name="accion" value="' . app_html($accion) . '">';
    foreach ($campos as $nombre => $valor) {
        echo '<input type="hidden" name="' . app_html($nombre) . '" value="' . app_html($valor) . '">';
    }
    $clase = preg_match('/baja|cancel|revocar|desactivar/i', $texto) ? ' class="peligro"' : '';
    echo '<button' . $clase . '>' . app_html($texto) . '</button></form> ';
}

function app_opciones(array $filas, string $valor, string $texto, $actual = null): void {
    foreach ($filas as $fila) {
        $marcado = (string) $actual === (string) $fila[$valor] ? ' selected' : '';
        echo '<option value="' . app_html($fila[$valor]) . '"' . $marcado . '>' . app_html($fila[$texto]) . '</option>';
    }
}