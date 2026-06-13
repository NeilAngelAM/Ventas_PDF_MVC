<?php
// AJAX RECIBE Y ACTUALIZA LAS PETICIONES
require_once "../controllers/ProductoController.php";

$controlador = new ProductoController();

$accion = $_POST["accion"] ?? "";

switch($accion){

    // GUARDAR
    case "guardar":

        echo $controlador->guardar();

    break;

   
    // LISTAR

    case "listar":

        echo json_encode(
            $controlador->listar()
        );

    break;

    // BUSCAR

    case "buscar":

        echo json_encode(
            $controlador->buscarPorId()
        );

    break;

   //ACTUALIZAR

    case "actualizar":

        echo $controlador->actualizar();

    break;

    // ELIMINAR

    case "eliminar":

        echo $controlador->eliminar();

    break;

}