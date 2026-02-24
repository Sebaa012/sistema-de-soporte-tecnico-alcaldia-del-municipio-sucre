<?php
require_once 'mod_conexion.php';

class Administrador {
    
    protected $conexion; 
    
    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function verTecnico() {
        try {
            $sql = "SELECT CONCAT(PRI_NOMBRE, ' ', PRI_APELLIDO) AS TECNICO FROM USUARIOS WHERE ROL = 'TECNICO'";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $tecnicos = array();
            while ($disponible = $resultado->fetch_assoc()) {
                $tecnicos[] = array('TECNICO' => $disponible['TECNICO']);
            }
            $stmt->close();
            return $tecnicos;
        } catch (Exception $e) {
            error_log("Error en verTecnico: " . $e->getMessage());
            return array();
        }
    }

public function asignarTecnico($id_ticket, $nombre_tecnico) {
        try {
            $sql_tecnico = "SELECT CEDULA FROM USUARIOS WHERE CONCAT(PRI_NOMBRE, ' ', PRI_APELLIDO) = ? AND ROL = 'TECNICO'";
            $stmt1 = $this->conexion->prepare($sql_tecnico);
            $stmt1->bind_param('s', $nombre_tecnico);
            $stmt1->execute();
            $res = $stmt1->get_result();
            if ($res->num_rows === 0) throw new Exception("Técnico receptor no encontrado");
            $cedula_receptor = $res->fetch_assoc()['CEDULA'];
            $stmt1->close();

            $stmt_upd = $this->conexion->prepare("UPDATE RESOLUCION SET ESTADO = 'REASIGNADO', DELEGADO = 'SÍ' WHERE TICKET_FK = ? AND ESTADO = 'PENDIENTE'");
            $stmt_upd->bind_param('i', $id_ticket);
            $stmt_upd->execute();
            $stmt_upd->close();

            $stmt_del = $this->conexion->prepare("UPDATE DELEGACION SET CEDULA_RECEPTOR = ? WHERE TICKET_FK = ? AND CEDULA_RECEPTOR IS NULL");
            $stmt_del->bind_param('ii', $cedula_receptor, $id_ticket);
            $stmt_del->execute();
            $stmt_del->close();

            $stmt2 = $this->conexion->prepare("UPDATE TICKET SET ENCARGADO = ?, ESTADO = 1 WHERE ID_TICKET = ?");
            $stmt2->bind_param('ii', $cedula_receptor, $id_ticket);
            $stmt2->execute();
            $stmt2->close();

            $stmt3 = $this->conexion->prepare("INSERT INTO RESOLUCION (TICKET_FK, TECNICO, ESTADO, DELEGADO, FECHA_RES) VALUES (?, ?, 'EN PROCESO', 'NO', NOW())");
            $stmt3->bind_param('ii', $id_ticket, $cedula_receptor);
            $exito = $stmt3->execute();
            $stmt3->close();

            return $exito;
        } catch (Exception $e) {
            error_log("Error en asignarTecnico: " . $e->getMessage());
            return false;
        }
    }

    public function listarTecnico(){
        try{
            $sql = "SELECT CEDULA, PRI_NOMBRE, SEG_NOMBRE, PRI_APELLIDO, SEG_APELLIDO, TELEFONO, PASSWORD 
                    FROM USUARIOS WHERE ROL = 'TECNICO'";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();
            $res = $stmt->get_result();
            $tecnicos = array();
            
            while($fila = $res->fetch_assoc()){
                $tecnicos[] = array(
                    'ID' => $fila['CEDULA'],
                    'PRI_NOMBRE' => $fila['PRI_NOMBRE'],
                    'SEG_NOMBRE' => $fila['SEG_NOMBRE'],
                    'PRI_APELLIDO' => $fila['PRI_APELLIDO'],
                    'SEG_APELLIDO' => $fila['SEG_APELLIDO'],
                    'TELEFONO' => $fila['TELEFONO'],
                    'CLAVE' => $fila['PASSWORD']
                );
            }
            return $tecnicos;
        }  catch(Exception $e){
            error_log("Error en listarTecnico: " . $e->getMessage());
            return array();          
        }
    }

    public function eliminarUsuario($cedula){
        try{
            $sql = "DELETE FROM USUARIOS WHERE CEDULA = ?";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param('s', $cedula);
            $stmt->execute();
            $eliminado = $stmt->affected_rows > 0;
            $stmt->close();
            return $eliminado;
        } catch(Exception $e){
            error_log("Error al eliminar usuario: " . $e->getMessage());
            return false;          
        }
    }

public function editarUsuario($cedula, $pri_nombre, $seg_nombre, $pri_apellido, $seg_apellido, $telefono, $clave){
        try{
            $sql = "UPDATE USUARIOS SET PRI_NOMBRE = ?, SEG_NOMBRE = ?, PRI_APELLIDO = ?, SEG_APELLIDO = ?, TELEFONO = ?, PASSWORD = ? WHERE CEDULA = ?";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param('sssssss', $pri_nombre, $seg_nombre, $pri_apellido, $seg_apellido, $telefono, $clave, $cedula);
            $stmt->execute();
            $editado = $stmt->affected_rows > 0;
            $stmt->close();
            return $editado;
        } catch(Exception $e){
            error_log("Error al editar usuario: " . $e->getMessage());
            return false; 
        }
    }

    public function seleccionarTecnico($cedula){
        try{
            $sql = "SELECT CEDULA, PRI_NOMBRE, SEG_NOMBRE, PRI_APELLIDO, SEG_APELLIDO, TELEFONO, PASSWORD 
                    FROM USUARIOS WHERE CEDULA = ?";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param('s', $cedula);
            $stmt->execute();
            $res = $stmt->get_result();
            
            if($res->num_rows === 0) {
                return array();
            }
            
            $fila = $res->fetch_assoc();
            $select = array(
                'CEDULA' => $fila['CEDULA'],
                'PRI_NOMBRE' => $fila['PRI_NOMBRE'],
                'SEG_NOMBRE' => $fila['SEG_NOMBRE'],
                'PRI_APELLIDO' => $fila['PRI_APELLIDO'],
                'SEG_APELLIDO' => $fila['SEG_APELLIDO'],
                'TELEFONO' => $fila['TELEFONO'],
                'CLAVE' => $fila['PASSWORD']
            );
            return $select;
        } catch(Exception $e){
            error_log("Error en seleccionarTecnico: " . $e->getMessage());
            return array();          
        }
    }

    public function obtenerResolucionesPendientes() {
        $sql = "SELECT R.ID_RESOL, T.ID_TICKET, CONCAT(T.NOMBRE, ' ', T.APELLIDO) AS SOLICITANTE, 
                       T.DEPARTAMENTO, T.OFICINA, T.PISO, T.PROBLEMA, T.DETALLE, R.FECHA_RES AS FECHA_PENDIENTE,
                       CONCAT(U.PRI_NOMBRE, ' ', U.PRI_APELLIDO) AS EMISOR
                FROM RESOLUCION R
                JOIN TICKET T ON R.TICKET_FK = T.ID_TICKET
                JOIN USUARIOS U ON R.TECNICO = U.CEDULA
                WHERE R.ESTADO = 'PENDIENTE'";
        $res = $this->conexion->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }
}

?>