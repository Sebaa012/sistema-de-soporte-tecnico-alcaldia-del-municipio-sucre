<?php 
include ('../modelo/mod_conexion.php');
include ('../modelo/mod_usuario.php');

$cedula = $_POST['cedula'];
$clave = $_POST['clave'];
$rol = $_POST['rol'];

$conexion = new Conexion();
$conexion_db = $conexion->getConexion();

$usuario = new Usuarios($conexion_db);
$coincidencias = $usuario->iniciarSesion($cedula, $clave, $rol);

if ($coincidencias != 0) {
    session_start();
    $_SESSION['usuario'] = $cedula;
    $_SESSION['rol'] = $rol;

    if ($rol == 'TECNICO'){
        header('location:/vista/vis_notificaciones.php');    
    } else if($rol == 'ADMINISTRADOR'){
        header('location:/vista/vis_admin.php');
    }
} else {
    header("Location: /vista/vis_inicio_sesion.php?error=1");
    exit();


}
?>

