<?php

    require_once "Conexion.php";

    class Categorias extends Conectar{
        //..
        public function agregarCategoria($datos){
            $conexion = Conectar::conexion();

            $sql = "INSERT  INTO t_categorias (id_usuarios, nombre) 
                            VALUES(?, ?)";
            $query = $conexion->prepare($sql);
            $query->bind_param("is",    $datos['idUsuario'], 
                                        $datos['categoria']);
            $respuesta = $query->execute();
            $query->close();

            return $respuesta;
        }
        //..
        public function eliminarCategoria($idCategoria){
            $conexion = Conectar::conexion();

            $sql = "DELETE FROM t_categorias 
                    WHERE id_categorias = ?";
            $query = $conexion->prepare($sql);
            $query->bind_param('i', $idCategoria);
            $respuesta = $query->execute();
            $query->close();
            return $respuesta;
        }
        //..
        public function ObtenerCategoria($idCategoria){
            $Conexion = Conectar::Conexion();

            $Sql = "SELECT id_Categorias,
                            nombre
                    FROM t_categorias
                    WHERE id_Categorias = '$idCategoria'";
            $result = mysqli_query($Conexion, $Sql);

            $categoria = mysqli_fetch_array($result);

            $Datos = array(
                    "idCategoria" => $categoria['id_Categorias'],
                    "nombreCategoria" => $categoria['nombre']
            );
            return $Datos;
        }
        //..
        public function actualizarCategoria($datos){
            $Conexion = Conectar::Conexion();

            $sql = "UPDATE t_categorias 
                    SET nombre = ? 
                    WHERE id_categorias = ?";
            
            $query = $Conexion->prepare($sql);
            $query->bind_param("si",    $datos['categoria'],
                                        $datos['idCategoria']);

            $respuesta = $query->execute();
            $query->close();

            return $respuesta;

        }
        //..
    }
?>