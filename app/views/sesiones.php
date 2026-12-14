<?php
$controlador = new SesionAlbercaController();
$sesiones = $controlador->index()['datos'];
$ver = (int) ($_GET['ver'] ?? 0);
$editar = isset($_GET['editar']) ? $controlador->show((int) $_GET['editar'])['datos'] : null;
?>
<h2>Sesiones de alberca</h2>

<?php if ($puede[PERM_PROGRAMAR]): ?>
<form method="post">
    <fieldset>
        <legend><?= $editar ? 'Editar sesión' : 'Programar sesión' ?></legend>
        <?= app_campo_csrf() ?>
        <input type="hidden" name="accion" value="sesion.guardar">
        <input type="hidden" name="id" value="<?= (int) ($editar['SEA_ID'] ?? 0) ?>">
        <label>Actividad <select name="tse_id" required>
            <?php app_opciones((new TipoSesionController())->activos()['datos'], 'TSE_ID', 'TSE_NOMBRE', $editar['TSE_ID'] ?? null) ?>
        </select></label>
        <label>Instructor <select name="ins_id" required>
            <?php app_opciones((new InstructorModel())->listarActivos(), 'INS_ID', 'INS_NOMBRE_COMPLETO', $editar['INS_ID'] ?? null) ?>
        </select></label>
        <label>Fecha <input type="date" name="sea_fecha" required <?= $editar ? '' : 'min="' . date('Y-m-d') . '"' ?> value="<?= app_html($editar['SEA_FECHA'] ?? '') ?>"></label>
        <label>Inicio <input type="time" name="sea_hora_inicio" required value="<?= app_html($editar['SEA_HORA_INICIO'] ?? '') ?>"></label>
        <label>Fin <input type="time" name="sea_hora_fin" required value="<?= app_html($editar['SEA_HORA_FIN'] ?? '') ?>"></label>
        <label>Cupo <input type="number" name="sea_cupo" min="1" max="9999" required value="<?= app_html($editar['SEA_CUPO'] ?? '') ?>"></label>
        <label>Costo <input type="number" name="sea_costo" min="0" step="0.01" value="<?= app_html($editar['SEA_COSTO'] ?? '0') ?>"></label>
        <button>Guardar</button>
    </fieldset>
</form>
<?php endif ?>

<?php app_tabla($sesiones, [
    'ACTIVIDAD' => 'Actividad', 'INSTRUCTOR' => 'Instructor', 'FECHA' => 'Fecha',
    'HORA_INICIO' => 'Inicio', 'HORA_FIN' => 'Fin', 'DURACION' => 'Minutos', 'CUPO' => 'Cupo', 'INSCRITOS' => 'Inscritos',
    'LIBRES' => 'Libres', 'COSTO' => 'Costo', 'ESTADO' => 'Estado',
], function (array $f) use ($puede) {
    echo '<a href="index.php?p=sesiones&ver=' . (int) $f['SEA_ID'] . '">Inscritos</a> ';
    if ($puede[PERM_PROGRAMAR]) {
        echo '<a href="index.php?p=sesiones&editar=' . (int) $f['SEA_ID'] . '">Editar</a> ';
        foreach (['PROGRAMADA' => 'Programar', 'FINALIZADA' => 'Finalizar', 'CANCELADA' => 'Cancelar'] as $estado => $texto) {
            if ($f['ESTADO'] !== $estado) {
                app_boton('sesion.estado', ['id' => $f['SEA_ID'], 'estado' => $estado], $texto);
            }
        }
    }
}); ?>

<?php if ($ver > 0): ?>
    <h3>Inscripciones de la sesión</h3>
    <?php if ($puede[PERM_INSCRIBIR]):
        $activos = array_filter((new SocioModel())->listar(), fn($s) => $s['SOC_ESTADO'] === 'ACTIVO'); ?>
        <form method="post">
            <?= app_campo_csrf() ?>
            <input type="hidden" name="accion" value="inscripcion.crear">
            <input type="hidden" name="sea_id" value="<?= $ver ?>">
            <label>Socio <select name="soc_id" required><?php app_opciones($activos, 'SOC_ID', 'SOC_NOMBRE_COMPLETO') ?></select></label>
            <button>Inscribir</button>
        </form>
        <?php app_tabla((new InscripcionController())->porSesion($ver)['datos'], [
            'SOC_NOMBRE_COMPLETO' => 'Socio', 'INC_FECHA' => 'Fecha', 'INC_ESTADO' => 'Estado',
        ], function (array $f) {
            if ($f['INC_ESTADO'] === 'ACTIVA') {
                app_boton('inscripcion.cancelar', ['id' => $f['INC_ID'], 'sea_id' => $f['SEA_ID']], 'Cancelar');
            }
        }); ?>
    <?php else: ?>
        <p>Tu rol no permite ver ni modificar las inscripciones.</p>
    <?php endif ?>
<?php endif ?>