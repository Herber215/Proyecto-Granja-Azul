<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Proyecto</title>
	<link rel="stylesheet" type="text/css" href="css/estiloencabezado.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
	<div class="contenedorheader">
		<header>
			<section class="deliveryheader">
				<a href="https://pedidos.granja-azul.com/" target="_blank"><button class="btndelivery">DELIVERY &#128073;&#127995 PIDE AQUI</button></a> 
			</section>
			<section class="logo">
				<img src="IMAGENES/logo.avif">
			</section>
			<section class="botonesheader">
				<a href="https://granjaazul.mesa247.pe/reservas/granja-azul-santa-clara" target="_blank"><button class="btnreservas">Reservas <br> Santa Clara</button></a> 
				<a href="https://granjaazul.mesa247.pe/reservas/granja-azul-san-isidro1" target="_blank"><button class="btnreservas">Reservas <br> San Isidro</button></a> 
				<a href="https://granjaazul.mesa247.pe/reservas/granja-azul-el-polo" target="_blank"><button class="btnreservas">Reservas <br> El Polo</button></a> 
			</section>
		</header>
		<nav>
			<section class="fondo">
				<ul><!--El termino ul significa unordered list que significa lista desordenada y se usa para hacer una lista-->
					<li class="listamenu"> <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">HOME</a></li><!--"li" means list item que significa item de la lista -->
					<li class="listamenu"> <a href="nosotros.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'nosotros.php' ? 'active' : ''; ?>">NOSOTROS</a></li>
					<li class="listamenu">
						<a href="cartas.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'cartas.php' ? 'active' : ''; ?>">CARTA</a>
						<!--<ul class="dropdown">
							<li><a href="subcartas.php">Carta San Isidro - El Polo</a></li>
							<li><a href="subcartasantaclara.php">Carta Santa Clara</a></li>
							<li><a href="subcartaasia.php">Carta KM 0 - Asia</a></li>
						</ul>-->
					</li>
					<li class="listamenu"> <a href="delivery.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'delivery.php' ? 'active' : ''; ?>">DELIVERY</a></li>
					<li class="listamenu"> <a href="locales.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'locales.php' ? 'active' : ''; ?>">LOCALES</a></li>
					<li class="listamenu"> <a href="contacto.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contacto.php' ? 'active' : ''; ?>">CONTACTO</a></li>
					<li class="listamenu"> <a href="login.php" target="_blank" class="<?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : ''; ?>">LOGIN</a></li>
				</ul>
			</section>
		</nav>
	</div>

</body>
</html>