<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <link rel="stylesheet" type="text/css" href="css/login.css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="librerias/bootstrap4/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="librerias/fontawesome/css/all.css">
</head>

<body>
    <div class="wrapper fadeInDown">
        <div id="formContent">

            <!-- Iconos -->
            <div class="fadeIn first">
                <img src="img/logo.png" id="icon" alt="User Icon" />
                <h1>Gestor de Archivos</h1>
            </div>

            <!-- Formulario de Login  -->
            <form id="frmLogin" method="post" onsubmit="return logear()" autocomplete="off">

                <input type="text" id="login" class="fadeIn second" name="login" placeholder="Usuario" required="">

                <input type="password" id="password" class="fadeIn third" name="password" placeholder="Contraseña" required="" autocomplete="off">

                <input type="submit" class="fadeIn fourth" value="Iniciar Sesión">

            </form>

            <!-- Volver y Resgistrar-->
            <div class="container" style="display: flex; justify-content: space-between;">

                <div type="submit" class="btn btn-info btn-block mb-4">
                    <a href="index.html">
                        <span class="fa-solid fa-angle-left" style="color: #fff;">

                        </span></a>
                </div>

                <div type="submit" class="btn btn-success btn-block mb-4">
                    <a class="" href="registro2.php" style=" text-decoration: none; color: #fff;">Registrar</a>
                </div>
            </div>

        </div>
    </div>

    <script src="librerias/ajax.jquery.slim.min.3.3.2.js"></script>
    <script src="librerias/sweetalert.min.js"></script>

    <script type="text/javascript">
        function logear() {
            $.ajax({
                method: "POST",
                data: $("#frmLogin").serialize(),
                url: "procesos/usuario/login/login.php",
                success: function(respuesta) {

                    respuesta = respuesta.trim();
                    if (respuesta == 1) {
                        window.location = "vista/inicio.php"
                    } else {
                        swal(":(", "Fallo al entrar!", "error");
                    }
                }
            });
            return false;
        }
    </script>
</body>

</html>