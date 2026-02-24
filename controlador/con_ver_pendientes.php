<?php 
session_start();
require_once "../modelo/mod_conexion.php";
require_once "../modelo/mod_administrador.php";

$conexion = new Conexion();
$db = $conexion->getConexion();
$admin = new Administrador($db);

echo json_encode([
    'pendientes' => $admin->obtenerResolucionesPendientes(),
    'tecnicos' => $admin->verTecnico()
]);
?>