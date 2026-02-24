<?php 
require_once "mod_conexion.php";

class Usuarios {
    protected $conexion; 
    
    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function registrarUsuario($rol, $pri_nombre, $seg_nombre, $pri_apellido, $seg_apellido, $cedula, $telefono, $clave) {
        try {
            if (strlen($clave) > 20) throw new Exception("Clave demasiado larga");
            
            $stmt_check = $this->conexion->prepare("SELECT CEDULA FROM USUARIOS WHERE CEDULA = ?");
            $stmt_check->bind_param("s", $cedula);
            $stmt_check->execute();
            if ($stmt_check->get_result()->num_rows > 0) throw new Exception("La cédula ya existe");
            $stmt_check->close();

            $sql = "INSERT INTO USUARIOS (ROL, PRI_NOMBRE, SEG_NOMBRE, PRI_APELLIDO, SEG_APELLIDO, CEDULA, TELEFONO, PASSWORD, ESTADO) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("ssssssss", $rol, $pri_nombre, $seg_nombre, $pri_apellido, $seg_apellido, $cedula, $telefono, $clave);
            $stmt->execute();
            $stmt->close();
            return '<div class="alert alert-success">¡Registro exitoso!</div>';
        } catch (Exception $e) {
            error_log("Error en registrarUsuario: " . $e->getMessage());
            return '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
        }
    }

    public function iniciarSesion($cedula, $clave, $rol) {
        try {
            $stmt = $this->conexion->prepare("SELECT * FROM USUARIOS WHERE CEDULA = ? AND PASSWORD = ? AND ROL = ?");
            $stmt->bind_param("sss", $cedula, $clave, $rol);
            $stmt->execute();
            $stmt->store_result();
            $count = $stmt->num_rows;
            $stmt->close();
            return $count;
        } catch (Exception $e) {
            error_log("Error en iniciarSesion: " . $e->getMessage());
            throw new Exception("Error de autenticación");
        }
    }

    public function verificarSesion($cedula) {
        try {
            $stmt = $this->conexion->prepare("SELECT CEDULA, ROL, PRI_NOMBRE, PRI_APELLIDO FROM USUARIOS WHERE CEDULA = ?");
            $stmt->bind_param("s", $cedula);
            $stmt->execute();
            $usuario = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            return $usuario;
        } catch (Exception $e) {
            error_log("Error en verificarSesion: " . $e->getMessage());
            return null;
        }
    }

    public function ticketResuelto($id, $cedula) {
        try {
            $stmt = $this->conexion->prepare("INSERT INTO RESOLUCION (TICKET_FK, TECNICO, ESTADO, FECHA_RES) VALUES (?, ?, 'RESUELTO', NOW())");
            $stmt->bind_param('ss', $id, $cedula);
            $stmt->execute();
            $stmt->close();

            $stmt2 = $this->conexion->prepare("UPDATE TICKET SET ESTADO = 0 WHERE ID_TICKET = ?");
            $stmt2->bind_param('s', $id);
            $res = $stmt2->execute();
            $stmt2->close();
            return $res;
        } catch (Exception $e) {
            error_log("Error en ticketResuelto: " . $e->getMessage());
            return false;
        }
    }

    public function ticketPendiente($id, $cedula){
        try {
            $stmt = $this->conexion->prepare("INSERT INTO RESOLUCION (TICKET_FK, TECNICO, ESTADO, FECHA_RES) VALUES (?, ?, 'PENDIENTE', NOW())");
            $stmt->bind_param('ss', $id, $cedula);
            $stmt->execute();
            $stmt->close();

            $stmt2 = $this->conexion->prepare("UPDATE TICKET SET ESTADO = 0 WHERE ID_TICKET = ?");
            $stmt2->bind_param('s', $id);
            $res = $stmt2->execute();
            $stmt2->close();
            return $res;
        } catch (Exception $e) {
            error_log("Error en ticketResuelto: " . $e->getMessage());
            return false;
        }
    }
    
public function ticketResueltoColaborativo($id, $tecnicosArray) {
    try {
        $this->conexion->begin_transaction();
        $stmt = $this->conexion->prepare("INSERT INTO RESOLUCION (TICKET_FK, TECNICO, ESTADO, FECHA_RES) VALUES (?, ?, 'RESUELTO', NOW())");
        
        foreach ($tecnicosArray as $cedula) {
            $stmt->bind_param('is', $id, $cedula);
            $stmt->execute();
        }
        $stmt->close();
        
        $stmt2 = $this->conexion->prepare("UPDATE TICKET SET ESTADO = 0 WHERE ID_TICKET = ?");
        $stmt2->bind_param('i', $id);
        $stmt2->execute();
        $stmt2->close();

        return $this->conexion->commit();
    } catch (Exception $e) {
        $this->conexion->rollback();
        return false;
    }
}

public function listarTecnicosDisponibles($cedulaActual) {
    $stmt = $this->conexion->prepare("SELECT CEDULA, CONCAT(PRI_NOMBRE, ' ', PRI_APELLIDO) as NOMBRE FROM USUARIOS WHERE ROL = 'TECNICO' AND CEDULA != ?");
    $stmt->bind_param('s', $cedulaActual);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
}
?>