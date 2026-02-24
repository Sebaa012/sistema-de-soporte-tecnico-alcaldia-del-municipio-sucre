<?php
    class Conexion{
        public$conexion_db;

        public function __construct()
        {
            $this->conexion_db=new mysqli("localhost", "root", "mauricio", "SISTEMA");
            if ($this->conexion_db->connect_errno){
                echo "Falla al conectar mariadb: ".$this->conexion_db->connect_errno;
                return;
            }
            $this->conexion_db->set_charset("utf8");
        }
        public function getConexion(){
            return $this->conexion_db;
        }
    }

        

?>