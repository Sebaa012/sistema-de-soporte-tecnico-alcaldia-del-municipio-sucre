<?php 
session_start();
if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'ADMINISTRADOR') {
    die("Acceso denegado: Se requieren privilegios de administrador.");
}

require_once '../modelo/mod_conexion.php';
require_once '../modelo/mod_administrador.php';


if (isset($_POST['ID_TICKET']) && isset($_POST['TECNICO'])) {
    $id_ticket = $_POST['ID_TICKET'];
    $nombre_tecnico = $_POST['TECNICO'];
    
    $conexion = new Conexion();
    $conexion_db = $conexion->getConexion();
    $admin = new Administrador($conexion_db);
    
    $resultado = $admin->asignarTecnico($id_ticket, $nombre_tecnico);
    
    if (isset($_POST['esAjax'])) {
        echo $resultado ? "success" : "error";
        exit;
    }
    
    if ($resultado) {
        header('location: ../vista/vis_ticket_admin.php?success=1');
    } else {
        header('location: ../vista/vis_ticket_admin.php?error=1');
    }
}
?>