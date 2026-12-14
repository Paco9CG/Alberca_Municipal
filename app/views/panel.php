<h2>Inicio</h2>
<?php if (!empty($puede[PERM_VER_SESIONES])):
    $resumen = (new DashboardController())->index(); ?>
    <ul class="cifras">
        <?php foreach (($resumen['datos'] ?? []) as $clave => $total): ?>
            <li><?= app_html(ucfirst(str_replace('_', ' ', $clave))) ?> <strong><?= (int) $total ?></strong></li>
        <?php endforeach ?>
    </ul>
    <h3>Sesiones con ocupación mayor que el promedio</h3>
    <?php app_tabla((new SesionAlbercaModel())->listarSobrePromedio(), [
        'ACTIVIDAD' => 'Actividad', 'FECHA' => 'Fecha', 'HORA_INICIO' => 'Hora',
        'INSCRITOS' => 'Inscritos', 'CUPO' => 'Cupo']); ?>
<?php elseif (!empty($puede[PERM_AGENDA])): ?>
    <p>Consulta tus clases en <a href="index.php?p=agenda">Mi agenda</a>.</p>
<?php else: ?>
    <p>Tu usuario no tiene un rol con permisos vigentes.</p>
<?php endif ?>