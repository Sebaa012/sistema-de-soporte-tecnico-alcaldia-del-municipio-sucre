<?php
session_start();

require_once "../modelo/mod_conexion.php";
require_once "../modelo/mod_ticket.php";

$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'TECNICO';

$conexion = new Conexion();
$conexion_db = $conexion->getConexion();
$ticket = new Ticket($conexion_db);

$jsonstring = $ticket->obtenerTicketsActivos($rol);

echo $jsonstring;
?>