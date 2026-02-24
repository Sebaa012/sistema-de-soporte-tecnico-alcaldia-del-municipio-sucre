<?php 
class Auditoria {
    protected $conexion; 
    
    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function estadisticaResuelto($periodo) {
        try {
            $intervalos = [
                'semanal' => '1 WEEK', 'mensual' => '1 MONTH', 
                'trimestral' => '3 MONTH', 'semestral' => '6 MONTH', 'anual' => '1 YEAR'
            ];
            $intervalo = $intervalos[$periodo] ?? '1 MONTH';

            $sql = "SELECT CONCAT(U.PRI_NOMBRE, ' ', U.PRI_APELLIDO) AS PERSONA, 
                    SUM(CASE WHEN R.ESTADO = 'RESUELTO' THEN 1 ELSE 0 END) AS CASOS_RESUELTOS, 
                    SUM(CASE WHEN R.DELEGADO = 'SÍ' THEN 1 ELSE 0 END) AS VECES_DELEGADO
                    FROM RESOLUCION R 
                    JOIN USUARIOS U ON R.TECNICO = U.CEDULA 
                    WHERE R.FECHA_RES >= DATE_SUB(NOW(), INTERVAL $intervalo) 
                    GROUP BY R.TECNICO, U.PRI_NOMBRE, U.PRI_APELLIDO 
                    ORDER BY CASOS_RESUELTOS DESC";

            $stmt = $this->conexion->prepare($sql);
            if(!$stmt) throw new Exception("Error en prepare: " . $this->conexion->error);
            
            $stmt->execute();
            $resultado = $stmt->get_result();
            return $resultado->fetch_all(MYSQLI_ASSOC);
        } catch (Exception $e) {
            error_log("Error en Auditoria: " . $e->getMessage());
            return array();
        }
    }
}
