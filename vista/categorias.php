<?php
session_start();

if (isset($_SESSION['usuario'])) {
    include "header.php";

?>
    <div class="jumbotron jumbotron-fluid">
        <div class="container">
            <h1 class="display-4">Categorías</h1>

            <div class="row">
                <div class="col-sm-4">
                    <span class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarCategoria">
                        <span class="fa-solid fa-circle-plus"></span> Agregar Nueva Categoria
                    </span>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-sm-12">
                    <div id="tablaCategorias"></div>
                </div>


            </div>
        </div>


        <!-- Modal Agregar Categoria -->
        <div class="modal fade" id="modalAgregarCategoria" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Agregar Nueva Categoria</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="frmCategorias" autocomplete="off">
                            <label>Nombre de la Categoría</label>
                            <input type="text" name="nombreCategoria" id="nombreCategoria" class="form-control">
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" id="btnGuardarCategoria">Guardar</button>
                    </div>
                </div>
            </div>
        </div>


        <!-- Modal Actualizar Categoria -->
        <div class="modal fade" id="modalActualizarCategoria" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-sm" role="document">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title" id="exampleModalLabel">Actualizar Categoria</h5>

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                            <span aria-hidden="true">&times;</span>
                        
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="frmActualizarCategoria">
                            <input type="text" id="idCategoria" name="idCategoria" hidden="">
                            
                            <label>Categoria</label>
                            
                            <input type="text" id="categoriaU" name="categoriaU" class="form-control">
                        </form>
                        
                    </div>

                    <div class="modal-footer">
                        
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" id="btnCerrarUpdateCategoria">Cerrar</button>
                        
                        <button type="button" class="btn btn-warning" id="btnActualizarCategoria">Actualizar</button>
                    </div>
                </div>
            </div>
        </div>

        <?php

        include "footer.php";
        ?>
        <script src="../js/categorias.js"></script>

        <script type="text/javascript">
            $(document).ready(function() {
                $('#tablaCategorias').load("categorias/tablaCategorias.php");

                $('#btnGuardarCategoria').click(function() {
                    agregarCategoria();
                });

                $('#btnActualizarCategoria').click(function() {
                    actualizaCategoria();
                });
            });
        </script>

    <?php
} else {
    header("location:../index.php");
}

    ?>