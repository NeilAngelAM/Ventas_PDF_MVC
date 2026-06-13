<?php

require_once "../config/Conexion.php";

class Producto{

    private $pdo;

    public function __construct(){

        $conexion = new Conexion();

        $this->pdo = $conexion->conectar();

    }

    //INSERTAR
    
    public function guardar(
        $nombre,
        $stock,
        $precio
    ){

        $sql = "INSERT INTO productos
                (
                    nombre,
                    stock,
                    precio
                )
                VALUES
                (
                    ?,
                    ?,
                    ?
                )";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $nombre,
            $stock,
            $precio
        ]);

    }

    // LISTAR
    
    public function listar(){

        $sql = "SELECT *
                FROM productos
                ORDER BY id DESC";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );

    }

    // BUSCAR POR ID
   
    public function buscarPorId($id){

        $sql = "SELECT *
                FROM productos
                WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([$id]);

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );

    }

    // ACTUALIZAR
    
    public function actualizar(
        $id,
        $nombre,
        $stock,
        $precio
    ){

        $sql = "UPDATE productos
                SET
                    nombre = ?,
                    stock = ?,
                    precio = ?
                WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $nombre,
            $stock,
            $precio,
            $id
        ]);

    }

    // ELIMINAR
    

    public function eliminar($id){

        $sql = "DELETE FROM productos
                WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $id
        ]);

    }

}