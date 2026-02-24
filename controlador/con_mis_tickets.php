<?php 
session_start();
if(!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'TECNICO') {
    header("Location: vis_inicio_sesion.php");
    exit();
}

require "../modelo/mod_conexion.php";
require "../modelo/mod_ticket.php";

$cedula = $_SESSION['usuario'];

$conexion = new Conexion();
$conexion_db = $conexion->getConexion();

$ticket = new Ticket($conexion_db);
$jsonstring = $ticket->misTickets($cedula);

echo $jsonstring;


?>