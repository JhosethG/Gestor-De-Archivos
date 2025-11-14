<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="librerias/bootstrap4/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="librerias/fontawesome/css/all.css">
	<link rel="stylesheet" type="text/css" href="Librerias/bootstrap.min.css">
	<title>Registro</title>
</head>

<body>

	
	<section class="text-center">
		<!-- Fondo image -->
		<div class="p-6 bg-image" style="height: 300px;">
			<img src="img/123.jpg" alt="" height="600px" width="100%">
		</div>
		<!-- Configuraciones image 1 -->
		<div class="container-sm">
			<div class="card mx-4 mx-md-5 shadow-5-strong" style="
						margin-top:-100px;
						background: hsla(0, 0%, 100%, 0.8);
						backdrop-filter: blur(30px);
			">

				<div class="card-body py-5 px-md-5">

					<div class="row d-flex justify-content-center">
						<div class="col-lg-8">
							<h2 class="fw-bold mb-5">Registro de Usuario</h2>
							<form id="frmRegistro" method="post" onsubmit="return agregarUsuarioNuevo()" autocomplete="off">

								<!-- Usuario -->
								<div class="row">

									<div class="form-outline mb-4">
										<div class="form-outline">
											<input type="text" name="usuario" id="usuario" class="form-control" required="" />
											<label class="form-label" for="form3Example1">Usuario</label>
										</div>
									</div>

								</div>

								<!-- Correo Electrónico input -->
								<div class="form-outline mb-4">
									<input type="email" name="email" id="email" class="form-control" required="" />
									<label class="form-label" for="form3Example3">Correo Electrónico</label>
								</div>

								<!-- Contraseña input -->
								<div class="form-outline mb-4">
									<input type="password" autocomplete="off" name="password" id="password" class="form-control" required="" />
									<label class="form-label" for="form3Example4">Contraseña</label>
								</div>

								<!-- Registrar button -->
								<button type="submit" class="btn btn-primary btn-block mb-4">
									Registrar
								</button>
								<!-- Registrar button -->
								<div type="submit" class="btn btn-success btn-block mb-4">
									<a href="login.php" style=" text-decoration: none; color: #fff;">Login</a>
								</div>

								<!-- Register buttons -->
								<div class="text-center">
									<p>Registrate con:</p>
									<button type="button" class="btn btn-link btn-floating mx-1">
										<span class="fa-brands fa-facebook"></span>
									</button>

									<button type="button" class="btn btn-link btn-floating mx-1">
										<i class="fab fa-google"></i>
									</button>

									<button type="button" class="btn btn-link btn-floating mx-1">
										<i class="fab fa-twitter"></i>
									</button>

									<button type="button" class="btn btn-link btn-floating mx-1">
										<i class="fab fa-github"></i>
									</button>
								</div>
							</form>
						</div>
					</div>
				</div>

			</div>
		</div>
	</section>
	<!-- Section: Design Block -->


	<!---JavaScript--->


	<script src="librerias/ajax.jquery.slim.min.3.3.2.js"></script>

	<script src="librerias/sweetalert.min.js"></script>

	<script type="text/javascript">
		function agregarUsuarioNuevo() {
			$.ajax({
				method: "POST",
				data: $("#frmRegistro").serialize(),
				url: "procesos/usuario/registro/agregarUsuario.php",
				success: function(respuesta) {
					respuesta = respuesta.trim();

					if (respuesta == 1) {
						$("#frmRegistro")[0].reset();
						swal(":D", "AGREGADO", "success");
					} else if (respuesta == 2) {
						swal("Este Usuario, Ya Esta Registrado!!!");
					} else {
						swal(":(", "Error: Al Agregar.", "error");
					}
				}
			});
			return false;
		}
	</script>

</body>

</html>