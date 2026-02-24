<?php 
require_once "mod_conexion.php";

class Ticket {
    protected $conexion; 
    
    public function __construct($conexion) {
        $this->conexion = $conexion;
    }
    
    public function agregarTicket($nombre, $apellido, $telf_tick, $departamento, $oficina, $piso, $problema, $detalle) {
    try {
        $sql = "INSERT INTO TICKET (NOMBRE, APELLIDO, TELF_TICK, DEPARTAMENTO, OFICINA, PISO, PROBLEMA, DETALLE, ESTADO, FECHA) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, TRUE, NOW())";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("ssssssss", $nombre, $apellido, $telf_tick, $departamento, $oficina, $piso, $problema, $detalle);
        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    } catch (Exception $e) {
        error_log("Error en agregarTicket: " . $e->getMessage());
        return false;
    }
}

    public function obtenerTicketsActivos($rol) {
        try {
            $sql = "SELECT ID_TICKET, CONCAT(NOMBRE, ' ', APELLIDO) 
            AS SOLICITANTE, DEPARTAMENTO, OFICINA, PISO, PROBLEMA, DETALLE, 
            DATE_FORMAT(FECHA, '%d/%m/%Y %H:%i') AS SOLICITADO 
            FROM TICKET WHERE ESTADO = 1 AND ENCARGADO = 0 ORDER BY
                        CASE 
                            WHEN DEPARTAMENTO IN ('DESPACHO', 'DIRECCIÓN GENERAL') THEN 1
                            WHEN DEPARTAMENTO = 'ADMINISTRACIÓN' THEN 2
                            WHEN DEPARTAMENTO IN ('RECURSOS HUMANOS', 'PRESUPUESTO') THEN 3
                            WHEN DEPARTAMENTO = 'OTROS' THEN 4
                            ELSE 5
                        END, 
                        FECHA DESC";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();
            $resultado = $stmt->get_result();
            
            $tickets = array();
            while ($fila = $resultado->fetch_assoc()) {
                $tickets[] = array(
                    'ID_TICKET' => $fila['ID_TICKET'],
                    'SOLICITANTE' => $fila['SOLICITANTE'],
                    'DEPARTAMENTO' => $fila['DEPARTAMENTO'],
                    'OFICINA' => $fila['OFICINA'],
                    'PISO' => $fila['PISO'],
                    'PROBLEMA' => $fila['PROBLEMA'],
                    'DETALLE' => $fila['DETALLE'],
                    'SOLICITADO' => $fila['SOLICITADO']
                );
            }
            $stmt->close();

            if ($rol == "TECNICO") return json_encode($tickets ?: ['message' => 'Sin tickets']);
            return $tickets;
        } catch (Exception $e) {
            error_log("Error en obtenerTicketsActivos: " . $e->getMessage());
            return ($rol == "TECNICO") ? json_encode(['error' => 'Error de servidor']) : [];
        }
    }

    public function estadoResolutivo($id, $cedula) {
        try {
            $stmt = $this->conexion->prepare("UPDATE TICKET SET ENCARGADO = ? WHERE ID_TICKET = ?");
            $stmt->bind_param('ss', $cedula, $id);
            $stmt->execute();
            $afectados = $stmt->affected_rows;
            $stmt->close();
            return $afectados > 0;
        } catch (Exception $e) {
            error_log("Error en estadoResolutivo: " . $e->getMessage());
            return false;
        }
    }

    public function misTickets($cedula) {
        try {
            $stmt = $this->conexion->prepare("SELECT ID_TICKET, CONCAT(NOMBRE, ' ', APELLIDO) AS SOLICITANTE, DEPARTAMENTO, OFICINA, PISO, PROBLEMA, DETALLE, DATE_FORMAT(FECHA, '%d/%m/%Y %H:%i') AS SOLICITADO FROM TICKET WHERE ENCARGADO = ? AND ESTADO = 1 ORDER BY FECHA DESC");
            $stmt->bind_param('s', $cedula);
            $stmt->execute();
            $tickets = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return json_encode($tickets ?: ['message' => 'Sin tickets']);
        } catch (Exception $e) {
            error_log("Error en misTickets: " . $e->getMessage());
            return json_encode(['error' => 'Error de servidor']);
        }
    }


}
?>