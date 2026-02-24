<?php 
session_start();
if(!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'TECNICO') {
    exit("Acceso denegado");
}

require("../modelo/mod_conexion.php");
require("../modelo/mod_ticket.php");

if(!empty($_POST['ID']) && !empty($_SESSION['usuario']) ){

$cedula = $_SESSION['usuario'];
$id= $_POST['ID'];

$conexion  = new Conexion() ;
$conexion_db = $conexion->getConexion();

$ticket = new Ticket($conexion_db);
$registro = $ticket->estadoResolutivo($id,$cedula);

}else{
    echo "No guarda id";
}


?>