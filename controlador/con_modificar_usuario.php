<?php 
require_once '../modelo/mod_conexion.php';
require_once '../modelo/mod_administrador.php';

if (!empty($_POST['cedula']) && 
    !empty($_POST['pri_nombre']) && 
    !empty($_POST['seg_nombre']) && 
    !empty($_POST['pri_apellido']) && 
    !empty($_POST['seg_apellido']) && 
    !empty($_POST['telefono']) &&
    !empty($_POST['clave'])) { 

    $cedula = $_POST['cedula'];
    $pri_nombre = $_POST['pri_nombre'];
    $seg_nombre = $_POST['seg_nombre'];
    $pri_apellido = $_POST['pri_apellido'];
    $seg_apellido = $_POST['seg_apellido'];
    $telefono = $_POST['telefono'];
    $clave = $_POST['clave']; 

    $conexion = new Conexion();
    $conexion_db = $conexion->getConexion();

    $admin = new Administrador($conexion_db);
    $editado = $admin->editarUsuario($cedula, $pri_nombre, $seg_nombre, $pri_apellido, $seg_apellido, $telefono, $clave);
    
    if ($editado) {
        header("Location: ../vista/vis_lista_tecnicos.php?success=1");
    } else {
        header("Location: ../vista/vis_modificar_usuario.php?cedula=$cedula&error=db");
    }
    exit();
} 
?>