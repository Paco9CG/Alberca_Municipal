<?php
$controlador = new SocioController();
$editar = isset($_GET['editar']) ? ($controlador->show((int) $_GET['editar'])['datos'] ?? null) : null;
$campos = [
    'soc_nombre' => ['Nombre', 'text', 'required maxlength="60"'],
    'soc_apellido_paterno' => ['Apellido paterno', 'text', 'required maxlength="40"'],
    'soc_apellido_materno' => ['Apellido materno', 'text', 'maxlength="40"'],
    'soc_curp' => ['CURP', 'text', 'required minlength="18" maxlength="18"'],
    'soc_fecha_nacimiento' => ['Nacimiento', 'date', 'required max="' . date('Y-m-d') . '"'],
    'soc_telefono' => ['Teléfono', 'tel', 'maxlength="15"'],
    'soc_correo' => ['Correo', 'email', 'maxlength="254"'],
];
?>
<h2>Socios</h2>
<form method="post">
    <fieldset>
        <legend><?= $editar ? 'Editar socio' : 'Nuevo socio' ?></legend>
        <?= app_campo_csrf() ?>
        <input type="hidden" name="accion" value="socio.guardar">
        <input type="hidden" name="id" value="<?= (int) ($editar['SOC_ID'] ?? 0) ?>">
        <?php foreach ($campos as $nombre => [$titulo, $tipo, $reglas]): ?>
            <label><?= $titulo ?> <input type="<?= $tipo ?>" name="<?= $nombre ?>" <?= $reglas ?>
                value="<?= app_html($editar[strtoupper($nombre)] ?? '') ?>"></label>
        <?php endforeach ?>
        <button>Guardar</button>
    </fieldset>
</form>
<?php app_tabla($controlador->index()['datos'], [
    'SOC_NOMBRE_COMPLETO' => 'Nombre', 'SOC_CURP' => 'CURP', 'SOC_TELEFONO' => 'Teléfono',
    'SOC_ESTADO' => 'Estado', 'ACTIVAS' => 'Inscripciones activas',
], function (array $f) {
    if ($f['SOC_ESTADO'] !== 'ACTIVO') {
        app_boton('socio.reactivar', ['id' => $f['SOC_ID']], 'Reactivar');
        return;
    }
    echo '<a href="index.php?p=socios&editar=' . (int) $f['SOC_ID'] . '">Editar</a> ';
    if ($f['SOC_ESTADO'] === 'ACTIVO') {
        app_boton('socio.baja', ['id' => $f['SOC_ID']], 'Dar de baja');
    }
});