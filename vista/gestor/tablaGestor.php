<?php
    session_start();
    require_once "../../clases/Conexion.php";
    $c = new Conectar();
    $conexion = $c->conexion();
    $idUsuario = $_SESSION['idUsuario'];
    $sql = "SELECT 
            archivos.id_archivos as idArchivo, 
            usuario.usuario as nombreUsuario,
            categorias.nombre as categoria,
            archivos.nombre as nombreArchivo, 
            archivos.tipo as tipoArchivo,
            archivos.ruta as rutaArchivo, 
            archivos.fecha as fecha
        FROM
            t_archivos AS archivos
                INNER JOIN
            t_usuarios AS usuario ON archivos.id_usuarios = usuario.id_usuarios
                INNER JOIN
            t_categorias AS categorias ON archivos.id_categorias = categorias.id_Categorias
            AND archivos.id_usuarios = '$idUsuario'";
    $result =  mysqli_query($conexion, $sql);

?>
<div class="row">
    <div class="col-sm-12">
        <div class="table-responsive">
            <table class="table table-hover table-dark" id="tablagestordatatable">
                <thead>
                    <tr>
                        <th>Categoria</th>
                        <th>Nombre</th>
                        <th>Tipo de archivo</th>
                        <th>Descargar</th>
                        <th>Visualizar</th>
                        <th>Eliminar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        /*
                            Areglos de Extensiones Validas 
                        */ 
                        $extensionesValidas = array ('png','jpg', 'pdf', 'mp3', 'mp4');

                        while($mostrar = mysqli_fetch_array($result)){

                        $rutaDescargar = "../archivos/".$idUsuario."/".$mostrar['nombreArchivo'];
                        $nombreArchivo = $mostrar['nombreArchivo'];
                        $idArchivo = $mostrar['idArchivo'];
                    ?>

                        <tr>
                            <td><?php echo $mostrar['categoria'] ?></td>

                            <td><?php echo $mostrar['nombreArchivo'] ?></td>

                            <td><?php echo $mostrar['tipoArchivo'] ?></td>

                            <td>
                            <a href="<?php echo $rutaDescargar; ?>" download="<?php echo $nombreArchivo; ?>" class="btn btn-info btn-sm">
                                <span class="fa-solid fa-download"></span>
                            </a>
                            </td>

                            <td>
                                <!---Button Visualizar Archivo--->
                                <?php
                                    for($i = 0; $i < count($extensionesValidas); $i++){
                                        if($extensionesValidas[$i] == $mostrar['tipoArchivo']){
                                ?>
                                
                                <span class="btn btn-success btn-sm" data-toggle="modal" data-target="#visualizarArchivo" onclick="obtenerArchivoPorId('<?php echo $idArchivo ?>')"> 
                                <span class="fa-solid fa-eye"> </span> 
                                </span>
                                
                                <?php
                                        }
                                    }
                                ?>
                            </td>

                            <td>
                                <span class="btn btn-danger btn-sm" onclick="eliminarArchivo('<?php echo $idArchivo ?>')">
                                    <span class="fa-solid fa-trash"></span>
                                </span>
                            </td>

                        </tr>

                    <?php   
                        
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $('#tablagestordatatable').DataTable();
    });
</script>