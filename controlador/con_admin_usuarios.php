<?php 
require_once '../modelo/mod_conexion.php';
require_once '../modelo/mod_administrador.php';

$conexion = new Conexion();
$conexion_db = $conexion->getConexion();

$admin = new Administrador($conexion_db);
$tecnicos = $admin->listarTecnico();

require_once ('../vista/vis_lista_tecnicos.php')

?>