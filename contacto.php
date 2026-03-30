<?php 

include('encabezado.php');

 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>CONTACTO</title>
	<link rel="stylesheet" type="text/css" href="css/estilocontacto.css">
</head>
<body>

	<div class="contenedorprincipal">
		<section class="contactanos">
			<span></span>
			<p>Contáctanos</p>
			<span></span>
		</section>
		<section class="lista">
			<ul>
				<li>
					<span class="texto">Informes y reservas: 997 575 356   |<a href="#">serviciocliente2@granja-azul.com</a></span>
				</li>
				<li>
					<span class="texto">Eventos y corporativo: 943 360 877   |<a href="#">eventos@granja-azul.com</a></span>
				</li>
			</ul>
		</section>
		<section class="contenedor">
			<aside class="cont-flor"><img src="IMAGENES/IMGNOSOTROS/flor.avif"></aside>
			<p class="titulo">*ENVÍANOS UN MENSAJE</p>
			<span class="descripcion">GRANJA AZUL S.A., con RUC 20112378864 y domicilio en Car. Central Km. 11.5 Santa Clara (Alt. Cdra8 Av. Jorge Chávez C/calle G.Azul), te informa que, para atender tu requerimiento o consulta, es necesario tratar tus datos personales. Serán incorporados en el banco de datos denominado “Usuarios de página web”. Conoce mayor detalle en nuestra “Política de Privacidad” <a href="#">https://www.invertur.com.pe/granjaazul/política-de-privacidad.pdf</a></span>
			<form class="formulario">
				<input type="text" name="nombre" placeholder="Ingresa tu nombre completo" class="campo1">
				<div class="cmedia">
					<input type="text" name="email" placeholder="Ingresa tu email" class="campo2">
					<input type="text" name="telefono" placeholder="Ingresa tu teléfono" class="campo2">
				</div>			
				<textarea name="mensaje" placeholder="Ingresa tu mensaje" class="campo3"></textarea>
			</form>
			<img class="enviar" src="IMAGENES/IMGCONTACTO/enviar.png">
		</section>
	</div>

</body>
</html>

 <?php 

include('pie.php');

 ?>