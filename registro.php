<!DOCTYPE html>
<html>

<head>
    <title>Registro</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="librerias/bootstrap4/bootstrap.min.css">
</head>

<body>
    <div class="container">
        <h1 style="text-align: center">Registro de Usuario</h1>

        <hr>

        <div class="row">

            <div class="col-sm-4"></div>

            <div class="col-sm-4">

                <form id="frmRegistro" method="post" onsubmit="return agregarUsuarioNuevo()">

                    <label>Email</label>
                    <input type="email" name="email" id="email" class="form-control" required="">

                    <label>Nombre de Usuario</label>
                    <input type="text" name="usuario" id="usuario" class="form-control" required="">

                    <label>Contraseña</label>
                    <input type="password" autocomplete="off" name="password" id="password" class="form-control" required="">

                    <br>

                    <div class="row">

                        <div class="col-sm-6 text-left">
                            <button type="submit" class="btn btn-primary">Registrar</button>
                        </div>

                        <div class="col-sm-6 text-right">
                            <a href="index.php" class="btn btn-success">Login</a>
                        </div>

                    </div>

                </form>

            </div>

            <div class="col-sm-4"></div>

        </div>

    </div>

    <script src="librerias/ajax.jquery.slim.min.3.3.2.js"></script>
    <script src="librerias/sweetalert.min.js"></script>

    <script type="text/javascript">
        function agregarUsuarioNuevo(){
            $.ajax({
                method: "POST",
                data: $("#frmRegistro").serialize(),
                url: "procesos/usuario/registro/agregarUsuario.php",
                success:function(respuesta){
                    respuesta = respuesta.trim();
                    
                    if(respuesta==1){
                        $("#frmRegistro")[0].reset();
                        swal(":D", "AGREGADO", "success");
                    }else if(respuesta==2){
                        swal("Este Usuario, Ya Esta Registrado!!!");
                    }else{
                        swal(":(", "Error: Al Agregar.", "error");
                    }
                }
            });
            return false;
        }
    </script>

</body>

</html>