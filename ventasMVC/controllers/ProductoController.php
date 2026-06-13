<?php

require_once "../models/Producto.php";

class ProductoController{

    private $modelo;

    public function __construct(){

        $this->modelo = new Producto();

    }

    // GUARDAR

    public function guardar(){

        return $this->modelo->guardar(
            $_POST["nombre"],
            $_POST["stock"],
            $_POST["precio"]
        );

    }

    // LISTAR
    
    public function listar(){

        return $this->modelo->listar();

    }

    // BUSCAR
  
    public function buscarPorId(){

        return $this->modelo->buscarPorId(
            $_POST["id"]
        );

    }

    // ACTUALIZAR
    
    public function actualizar(){

        return $this->modelo->actualizar(
            $_POST["id"],
            $_POST["nombre"],
            $_POST["stock"],
            $_POST["precio"]
        );

    }

    // ELIMINAR
   
    public function eliminar(){

        return $this->modelo->eliminar(
            $_POST["id"]
        );

    }

}