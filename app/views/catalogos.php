<?php
$instructores = (new InstructorController())->index()['datos'];
$usuarios = $puede[PERM_USUARIOS] ? (new UsuarioController())->index()['datos'] : [];
?>
<h2>Instructores</h2>
<form method="post">
    <fieldset>
        <legend>Nuevo instructor</legend>
        <?= app_campo_csrf() ?>
        <input type="hidden" name="accion" value="instructor.crear">
        <label>Nombre <input name="ins_nombre" maxlength="60" required></label>
        <label>Apellido paterno <input name="ins_apellido_paterno" maxlength="40" required></label>
        <label>Apellido materno <input name="ins_apellido_materno" maxlength="40"></label>
        <label>Especialidad <input name="ins_especialidad" maxlength="80"></label>
        <label>Teléfono <input name="ins_telefono" maxlength="15"></label>
        <label>Correo <input type="email" name="ins_correo" maxlength="254"></label>
        <button>Guardar</button>
    </fieldset>
</form>
<?php app_tabla($instructores, [
    'INS_NOMBRE_COMPLETO' => 'Nombre', 'INS_ESPECIALIDAD' => 'Especialidad', 'INS_ESTADO' => 'Estado',
], function (array $f) use ($usuarios) {
    $activo = $f['INS_ESTADO'] === 'ACTIVO';
    app_boton($activo ? 'instructor.baja' : 'instructor.reactivar', ['id' => $f['INS_ID']], $activo ? 'Baja' : 'Reactivar');
    if ($usuarios) {
        echo '<form method="post" class="linea">' . app_campo_csrf()
            . '<input type="hidden" name="accion" value="instructor.cuenta">'
            . '<input type="hidden" name="id" value="' . (int) $f['INS_ID'] . '"><select name="usr_id">';
        app_opciones($usuarios, 'USR_ID', 'USR_NOMBRE');
        echo '</select><button>Ligar cuenta</button></form>';
    }
}); ?>

<h2>Actividades</h2>
<form method="post">
    <fieldset>
        <legend>Nueva actividad</legend>
        <?= app_campo_csrf() ?>
        <input type="hidden" name="accion" value="tipo.crear">
        <label>Nombre <input name="tse_nombre" maxlength="60" required></label>
        <label>Descripción <input name="tse_descripcion" maxlength="300"></label>
        <label>Duración (min) <input type="number" name="tse_duracion_min" min="1" max="9999" required></label>
        <button>Guardar</button>
    </fieldset>
</form>
<?php app_tabla((new TipoSesionController())->index()['datos'], [
    'TSE_NOMBRE' => 'Nombre', 'TSE_DURACION_MIN' => 'Minutos', 'TSE_ESTADO' => 'Estado',
], function (array $f) {
    $nuevo = $f['TSE_ESTADO'] === 'ACTIVO' ? 'INACTIVO' : 'ACTIVO';
    app_boton('tipo.estado', ['id' => $f['TSE_ID'], 'estado' => $nuevo], $nuevo === 'ACTIVO' ? 'Activar' : 'Desactivar');
});