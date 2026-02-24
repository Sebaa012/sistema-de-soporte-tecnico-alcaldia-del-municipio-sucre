<?php
session_start();
require_once "../modelo/mod_conexion.php";
require_once "../modelo/mod_usuario.php";

$conexion = (new Conexion())->getConexion();
$usuario = new Usuarios($conexion);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['COLABS'])) {
    $idTicket = $_POST['ID'];
    $colaboradores = $_POST['COLABS'];
    
    if (!in_array($_SESSION['usuario'], $colaboradores)) {
        array_push($colaboradores, $_SESSION['usuario']);
    }

    $resultado = $usuario->ticketResueltoColaborativo($idTicket, $colaboradores);
    echo json_encode(['success' => $resultado]);
    exit;
}

$tecnicos = $usuario->listarTecnicosDisponibles($_SESSION['usuario']);
echo json_encode($tecnicos);