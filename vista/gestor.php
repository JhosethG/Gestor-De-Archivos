<?php
session_start();
if (isset($_SESSION['usuario'])) {

  include "header.php";
?>

  <div class="jumbotron jumbotron-fluid">
    
    <div class="container">

      <h1 class="display-4">Gestor de Archivos</h1>

      <span class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarArchivos">
        <span class="fa-solid fa-circle-plus"></span> Agregar Archivos
      </span>

      <hr>

      <div id="tablaGestorArchivos">

      </div>
    </div>
  </div>

  <!-- Modal Agregar Archivos -->
  <div class="modal fade" id="modalAgregarArchivos" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="staticBackdropLabel">Subir Archivos</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body"> 

          <form id="frmArchivos" enctype="multipart/form-data" method="POST" autocomplete="off">

            <label>Categorías:</label>
            <div id="categoriasLoad"></div>
            <label>Seleccionar Archivos: </label>
            <input type="file" name="archivos[ ]" id="archivos[ ]" class="form-control" multiple="true">
            
          </form>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
          <button type="button" class="btn btn-primary" id="btnGuardarArchivo">Guardar</button>
        </div>
      </div>
    </div>
  </div>



<!-- Visualizar Archivo -->
<div class="modal fade" id="visualizarArchivo" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Archivo</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="archivoObtenido">
          
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

  <?php include "footer.php"; ?>

  <script src="../js/gestor.js"></script>

  <script type="text/javascript">
    $(document).ready(function() {
      $('#tablaGestorArchivos').load("gestor/tablaGestor.php");
      $('#categoriasLoad').load("categorias/selectCategorias.php");
      
      $('#btnGuardarArchivo').click(function(){
        agregarArchivosGestor();
        
      });

    });
  </script>
<?php
} else {
  header("location:../index.php");
}
?>