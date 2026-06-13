<?php

class Conexion{

    private $host = "localhost";
    private $db   = "tienda_db";
    private $user = "root";
    private $pass = "T_i+c=e[az}{ul]rr)(a";

    public function conectar(){

        try{

            $pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->db};charset=utf8",
                $this->user,
                $this->pass
            );

            $pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $pdo;

        }catch(PDOException $e){

            die(
                "Error de conexión: "
                . $e->getMessage()
            );

        }

    }

}
