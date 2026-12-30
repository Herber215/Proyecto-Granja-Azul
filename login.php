<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>LOGIN GRANJA AZUL</title>
	<link rel="stylesheet" type="text/css" href="css/estilologin.css">
</head>
<body>

	<div class="contenedorprincipal">

		<div class="login-card">
			
			<div class="login-logo">
				<img src="IMAGENES/IMGLOGIN/logocircular.jpg" alt="Logo Granja Azul">
			</div>

			<form method="post" action="validar.php">
				<p class="titulo-login">GRANJA AZUL</p>
				<aside class="hojas"><img src="IMAGENES/IMGLOGIN/hojas.avif"></aside>
				<div class="cont-form">
					<label class="elemento">Ingrese el usuario</label>
					<?php
						if(isset($_GET['error']) && strpos($_GET['error'], 'usuario') !== false){
							echo "<p style='color:red;' class='elemento'>Usuario inválido</p>";
						}
					?>
					<input type="text" name="usuario" class="linea">
					<label class="elemento">Ingrese la contraseña</label>
					<?php
						if(isset($_GET['error']) && strpos($_GET['error'], 'clave') !== false){
							echo "<p style='color:red;' class='elemento'>Contraseña inválida</p>";
						}
					?>
					<input type="password" name="clave" class="linea">
					<input type="submit" name="envio" value="INGRESAR" class="btn1">
				</div>
				
			</form>
		</div>

		
	</div>

</body>
</html>