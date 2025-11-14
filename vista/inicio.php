<?php
session_start();

if (isset($_SESSION['usuario'])) {
    include "header.php";

?>
    <div class="container">
        <div class="row">
            <div class="col-sm-12">

                <div class="container">
                    <div class="row">
                        <div class="col-sm-12">

                            <div class="jumbotron jumbotron-fluid">
                                <h1 style="text-align: center" class="display-4">Gestor de archivos con PHP y MySQL.</h1>
                                <p style="text-align: center">Aplicación web, encargada de gestionar archivos por medio de categorías.</p> <br>
                                <hr>
                                <center><img src="../img/logo.png" width="25%" style="text-align: center"></center>
                                <hr>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
<?php

    include "footer.php";
} else {
    header("location:../login.php");
}

?>