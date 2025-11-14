<?php
    session_start();
    require_once "../../clases/Categorias.php";
    $Categoria = new Categorias();

    echo $Categoria->eliminarCategoria($_POST['idCategoria']);
    //..
?>