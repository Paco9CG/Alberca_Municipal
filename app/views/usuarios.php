<?php
$usuarios = (new UsuarioController())->index()['datos'];
$roles = (new RolController())->index()['datos'];
$conexion = obtenerConexion();
?>
<h2>Usuarios</h2>
<form method="post">
    <fieldset>
        <legend>Nuevo usuario</legend>
        <?= app_campo_csrf() ?>
        <input type="hidden" name="accion" value="usuario.crear">
        <label>Usuario <input name="usr_nombre" maxlength="16" required></label>
        <label>Contraseña <input type="password" name="usr_pwd" minlength="8" required autocomplete="new-password"></label>
        <button>Crear</button>
    </fieldset>
</form>
<?php app_tabla($usuarios, ['USR_ID' => 'ID', 'USR_NOMBRE' => 'Usuario'], function (array $f) {
    echo '<form method="post" class="linea">' . app_campo_csrf()
        . '<input type="hidden" name="accion" value="usuario.clave">'
        . '<input type="hidden" name="id" value="' . (int) $f['USR_ID'] . '">'
        . '<input type="password" name="usr_pwd" minlength="8" required placeholder="Nueva contraseña">'
        . '<button>Cambiar</button></form>';
}); ?>

<h2>Roles</h2>
<form method="post">
    <?= app_campo_csrf() ?>
    <input type="hidden" name="accion" value="rol.crear">
    <label>Nuevo rol <input name="rol_nombre" maxlength="32" required></label>
    <button>Crear</button>
</form>
<form method="post">
    <fieldset>
        <legend>Asignar rol</legend>
        <?= app_campo_csrf() ?>
        <input type="hidden" name="accion" value="rol.asignar">
        <label>Usuario <select name="usr_id"><?php app_opciones($usuarios, 'USR_ID', 'USR_NOMBRE') ?></select></label>
        <label>Rol <select name="rol_id"><?php app_opciones($roles, 'ROL_ID', 'ROL_NOMBRE') ?></select></label>
        <label>Desde <input type="date" name="ur_inicio" value="<?= date('Y-m-d') ?>" required></label>
        <button>Asignar</button>
    </fieldset>
</form>
<?php app_tabla((new UsuarioRolModel($conexion))->listar(), [
    'USR_NOMBRE' => 'Usuario', 'ROL_NOMBRE' => 'Rol', 'UR_INICIO' => 'Desde', 'UR_FIN' => 'Hasta',
], function (array $f) {
    if (!isset($f['UR_FIN'])) {
        app_boton('rol.revocar', ['id' => $f['UR_ID']], 'Revocar');
    }
}); ?>

<h2>Permisos por rol</h2>
<form method="post">
    <fieldset>
        <legend>Nueva máscara (la más reciente es la vigente)</legend>
        <?= app_campo_csrf() ?>
        <input type="hidden" name="accion" value="permiso.crear">
        <label>Rol <select name="rol_id"><?php app_opciones($roles, 'ROL_ID', 'ROL_NOMBRE') ?></select></label><br>
        <?php foreach (APP_PERMISOS as $bit => $titulo): ?>
            <label><input type="checkbox" name="bits[]" value="<?= $bit ?>"> <?= $titulo ?></label>
        <?php endforeach ?>
        <button>Guardar</button>
    </fieldset>
</form>
<?php app_tabla((new PermisoController())->index()['datos'], [
    'ROL_NOMBRE' => 'Rol', 'PERM_PERMISOS' => 'Máscara', 'PERM_CREADO' => 'Fecha', 'USR_NOMBRE' => 'Quién',
]);