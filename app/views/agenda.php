<?php
$modelo = new SesionAlbercaModel();
$usuarioId = (int) $_SESSION['usr_id'];
$ver = (int) ($_GET['ver'] ?? 0);
?>
<h2>Mi agenda</h2>
<?php app_tabla($modelo->agendaInstructor($usuarioId), [
    'ACTIVIDAD' => 'Actividad', 'FECHA' => 'Fecha', 'HORA_INICIO' => 'Inicio',
    'HORA_FIN' => 'Fin', 'DURACION' => 'Minutos', 'INSCRITOS' => 'Inscritos', 'ESTADO' => 'Estado',
], function (array $f) {
    echo '<a href="index.php?p=agenda&ver=' . (int) $f['SEA_ID'] . '">Lista de asistencia</a>';
});
if ($ver > 0) {
    echo '<h3>Lista de asistencia</h3>';
    app_tabla($modelo->asistencia($ver, $usuarioId), ['SOCIO' => 'Socio']);
}