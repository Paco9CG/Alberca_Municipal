<h2>Bitácora</h2>
<?php app_tabla((new BitacoraController())->index()['datos'], [
    'FECHA' => 'Fecha', 'USUARIO' => 'Usuario', 'IP' => 'IP', 
    'OPERACION' => 'Operación', 'TABLA' => 'Tabla', 'DETALLE' => 'Antes / después',
]);