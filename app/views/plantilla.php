<?php
$aviso = $_SESSION['mensaje'] ?? null;
unset($_SESSION['mensaje']);
$menu = [
    'socios' => [PERM_SOCIOS, 'Socios'],
    'sesiones' => [PERM_VER_SESIONES, 'Sesiones'],
    'catalogos' => [PERM_CATALOGOS, 'Catálogos'],
    'agenda' => [PERM_AGENDA, 'Mi agenda'],
    'usuarios' => [PERM_USUARIOS, 'Usuarios y permisos'],
    'bitacora' => [PERM_BITACORA, 'Bitácora'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= app_html($config['name']) ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="<?= $autenticado ? '' : 'pg-login' ?>">
<header>
    <div class="barra">
        <span class="marca"><?= app_html($config['name']) ?></span>
        <?php if ($autenticado): ?>
            <div class="sesion"><?= app_html($_SESSION['usr_nombre'] ?? '') ?> <?php app_boton('logout', [], 'Salir') ?></div>
        <?php endif ?>
    </div>
    <?php if ($autenticado): ?>
        <nav>
            <?php foreach (['panel' => [null, 'Inicio']] + $menu as $ruta => [$bit, $titulo]): ?>
                <?php if ($bit === null || !empty($puede[$bit])): ?><a href="index.php?p=<?= $ruta ?>"<?= $pagina === $ruta ? ' aria-current="page"' : '' ?>><?= $titulo ?></a><?php endif ?>
            <?php endforeach ?>
        </nav>
    <?php endif ?>
</header>
<div class="carril"></div>
<main>
    <?php if ($aviso): ?><p class="<?= app_html($aviso['tipo']) ?>"><?= app_html($aviso['texto']) ?></p><?php endif ?>
    <?php if ($errorGeneral !== ''): ?><p class="error"><?= app_html($errorGeneral) ?></p><?php endif ?>
    <?= $contenido ?>
</main>
</body>
</html>