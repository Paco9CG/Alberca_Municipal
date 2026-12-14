<h2>Iniciar sesión</h2>
<form method="post">
    <?= app_campo_csrf() ?>
    <input type="hidden" name="accion" value="login">
    <label>Usuario <input name="usr_nombre" maxlength="16" required autofocus></label>
    <label>Contraseña <input type="password" name="usr_pwd" required></label>
    <button>Entrar</button>
</form>
<p class="vacio">¿No tienes una cuenta? Comunícate con el administrador para que la cree.</p>