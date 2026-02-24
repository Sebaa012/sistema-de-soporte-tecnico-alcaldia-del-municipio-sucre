<?php 
session_start();
if(!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'TECNICO') {
    exit("Acceso no autorizado");
}

require("../modelo/mod_conexion.php");
require("../modelo/mod_usuario.php");

if(!empty($_POST['ID']) && !empty($_SESSION['usuario']) ){

$cedula = $_SESSION['usuario'];
$id= $_POST['ID'];

$conexion  = new Conexion() ;
$conexion_db = $conexion->getConexion();

$usuario = new Usuarios($conexion_db);
$resuelto = $usuario->ticketPendiente($id,$cedula);

}else{
    echo "No guarda id";
}


?>