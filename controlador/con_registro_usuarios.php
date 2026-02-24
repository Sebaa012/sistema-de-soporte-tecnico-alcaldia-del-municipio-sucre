<?php 
session_start();
if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'ADMINISTRADOR') {
    die("Acceso denegado: Se requieren privilegios de administrador.");
}

require "../modelo/mod_conexion.php";
require "../modelo/mod_usuario.php";

$rol = $_POST['rol'];
$pri_nombre = $_POST['pri_nombre'];
$seg_nombre = $_POST['seg_nombre'];
$pri_apellido = $_POST['pri_apellido'];
$seg_apellido = $_POST['seg_apellido'];
$cedula = $_POST['cedula'];
$telefono = $_POST['telefono'];
$clave = $_POST['clave'];

$conexion = new Conexion();
$conexion_db = $conexion->getConexion();

$usuario = new Usuarios($conexion_db);
$registro = $usuario->registrarUsuario($rol, $pri_nombre, $seg_nombre, $pri_apellido, $seg_apellido, $cedula, $telefono, $clave);

header("Location: /vista/vis_registro.php?registro=" . urlencode($registro));
exit();

?>