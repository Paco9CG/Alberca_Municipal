<?php

function app_tabla(array $filas, array $columnas, ?callable $acciones = null): void {
    if (!$filas) {
        echo '<p><em>No hay registros.</em></p>';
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
            echo '<td>' . app_html($fila[$clave] ?? '') . '</td>';
        }
        if ($acciones) {
            echo '<td>';
            $acciones($fila);
            echo '</td>';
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
    echo '<button>' . app_html($texto) . '</button></form> ';
}

function app_opciones(array $filas, string $valor, string $texto, $actual = null): void {
    foreach ($filas as $fila) {
        $marcado = (string) $actual === (string) $fila[$valor] ? ' selected' : '';
        echo '<option value="' . app_html($fila[$valor]) . '"' . $marcado . '>' . app_html($fila[$texto]) . '</option>';
    }
}