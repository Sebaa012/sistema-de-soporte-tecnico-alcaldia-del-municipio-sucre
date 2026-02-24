<?php 
require("../modelo/mod_conexion.php");
require("../modelo/mod_ticket.php");

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$telf_tick = $_POST['telf_tick'];
$departamento = $_POST['departamento'];
$oficina = $_POST['oficina'];
$piso = $_POST['piso'];
$problema = $_POST['problema'];
$detalle = $_POST['detalle'];

$conexion = new Conexion();
$conexion_db = $conexion->getConexion();

$ticket = new Ticket($conexion_db);
$registro = $ticket->agregarTicket($nombre, $apellido, $telf_tick, $departamento, $oficina, $piso, $problema, $detalle);

if ($registro) {
    header('location: ../vista/vis_menu.php?success=1');
} else {
    header('location: ../vista/vis_menu.php?error=1');
}
exit();

?>