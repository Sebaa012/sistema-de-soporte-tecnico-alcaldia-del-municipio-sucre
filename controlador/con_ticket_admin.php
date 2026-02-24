<?php
session_start();

require ('../modelo/mod_conexion.php');
require "../modelo/mod_administrador.php";
require "../modelo/mod_ticket.php";

$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'ADMINISTRADOR';

$conexion = new Conexion();
$conexion_db = $conexion->getConexion();

$tecnico = new Administrador($conexion_db);
$tecnicos = $tecnico->verTecnico();

$ticket = new Ticket($conexion_db);
$tickets = $ticket->obtenerTicketsActivos($rol);


if (is_string($tickets)) {
    $tickets = json_decode($tickets, true);
    if (isset($tickets['error']) || isset($tickets['message'])) {
        $tickets = array(); 
    }
}

require_once "../vista/vis_ticket_admin.php";
?>