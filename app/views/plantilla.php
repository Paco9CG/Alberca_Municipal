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
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; color: #123; background: #f4f8fb; }
        header { background: #075985; color: #fff; padding: 12px 24px; }
        header a { color: #fff; margin-right: 14px; }
        main { max-width: 1100px; margin: auto; padding: 16px; }
        .tabla { overflow-x: auto; }
        table { border-collapse: collapse; width: 100%; background: #fff; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; font-size: 14px; }
        fieldset { background: #fff; border: 1px solid #cbd5e1; margin: 12px 0; }
        label { display: inline-block; margin: 4px 10px 4px 0; }
        input, select, button { padding: 5px; }
        .linea { display: inline; }
        .ok { background: #dcfce7; padding: 10px; }
        .error { background: #fee2e2; padding: 10px; }
    </style>
</head>
<body>
<header>
    <strong><?= app_html($config['name']) ?></strong>
    <?php if ($autenticado): ?>
        <nav>
            <a href="index.php?p=panel">Inicio</a>
            <?php foreach ($menu as $ruta => [$bit, $titulo]): ?>
                <?php if (!empty($puede[$bit])): ?><a href="index.php?p=<?= $ruta ?>"><?= $titulo ?></a><?php endif ?>
            <?php endforeach ?>
            <?= app_html($_SESSION['usr_nombre'] ?? '') ?>
            <?php app_boton('logout', [], 'Salir') ?>
        </nav>
    <?php endif ?>
</header>
<main>
    <?php if ($aviso): ?><p class="<?= app_html($aviso['tipo']) ?>"><?= app_html($aviso['texto']) ?></p><?php endif ?>
    <?php if ($errorGeneral !== ''): ?><p class="error"><?= app_html($errorGeneral) ?></p><?php endif ?>
    <?= $contenido ?>
</main>
</body>
</html>