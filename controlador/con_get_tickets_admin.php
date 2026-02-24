<?php 
session_start();
if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'ADMINISTRADOR') {
    echo json_encode(["error" => "No autorizado"]);
    exit();
}

require_once "../modelo/mod_conexion.php";
require_once "../modelo/mod_administrador.php";
require_once "../modelo/mod_ticket.php";

$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'ADMINISTRADOR';

$conexion = new Conexion();
$conexion_db = $conexion->getConexion();

$admin = new Administrador($conexion_db);
$tecnicos = $admin->verTecnico();

$objTicket = new Ticket($conexion_db);
$tickets = $objTicket->obtenerTicketsActivos($rol);

if (is_string($tickets)) {
    $tickets = json_decode($tickets, true);
}

echo json_encode([
    'tickets' => is_array($tickets) ? $tickets : [],
    'tecnicos' => is_array($tecnicos) ? $tecnicos : []
]);
?>