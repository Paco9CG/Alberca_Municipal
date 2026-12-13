<h2>Bitácora</h2>
<?php app_tabla((new BitacoraController())->index()['datos'], [
    'FECHA' => 'Fecha', 'USUARIO' => 'Usuario', 'IP' => 'IP', 'SES_ID' => 'Sesión',
    'OPERACION' => 'Operación', 'TABLA' => 'Tabla', 'DETALLE' => 'Antes / después',
]);