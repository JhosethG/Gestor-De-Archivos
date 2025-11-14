<?php
    session_start();
    require_once "../../clases/Gestor.php";
    $Gestor = new Gestor();
    $idArchivo = $_POST['idArchivo'];
    $idUsuario = $_SESSION['idUsuario'];
    
    $nombreArchivo = $Gestor->obtenerNombreArchivo($idArchivo);
    
    $rutaArchivo = "../../archivos/" . $idUsuario . "/" . $nombreArchivo; 
    
        if(unlink($rutaArchivo)){
            echo $Gestor->eliminarRegistroArchivo($idArchivo);
        }else{
            echo 0;
        }

    //...
?>