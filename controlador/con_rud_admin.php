<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'ADMINISTRADOR') {
    die("Acceso denegado: Se requieren privilegios de administrador.");
}

require_once "../modelo/mod_conexion.php";
require_once "../modelo/mod_administrador.php";
require_once "../modelo/mod_ticket.php";

if (empty($_POST['ID']) || empty($_POST['btn'])) {
    header("Location: ../vista/vis_lista_tecnicos.php?status=error&msg=Datos incompletos");
    exit();
}

$cedula = $_POST['ID'];
$boton = $_POST['btn'];

$conexion = new Conexion();
$conexion_db = $conexion->getConexion();

$ticket = new Ticket($conexion_db);
$admin = new Administrador($conexion_db);

switch ($boton) {
    case 'ticket':
        $jsonTickets = $ticket->misTickets($cedula);
        $tickets = json_decode($jsonTickets, true);
        
        if (!is_array($tickets)) {
            $tickets = array(); 
        }
                require_once('../vista/vis_ticket_asig.php');
        break;

    case 'elim':
        $resultado = $admin->eliminarUsuario($cedula);

        if ($resultado) {
            header("Location: ../vista/vis_lista_tecnicos.php?status=success&msg=Usuario eliminado");
        } else {
            header("Location: ../vista/vis_lista_tecnicos.php?status=error&msg=Error al eliminar usuario");
        }
        exit();
        break;

    case 'modif':
        $tecnico = $admin->seleccionarTecnico($cedula);
        
        require_once('../vista/vis_modificar_usuario.php');
        break;

}
?>