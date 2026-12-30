<?php 

include('encabezado.php');

include("conexion.php");

include("funcionescarta.php");

// 1. Definir categorías por ID
$especialidades = [1,3];
$entradas = [4,5,6,7];
$parrilla = [11,12,13];
$sandwich = [9,10];
$guarniciones = [14,15,16];
$postres = [17,18,19,20];
$bebidas = [21,22,23,24,25,26,27,28,29,30,31,32,33];
$cocteles = [34,35];
$salsas = [38,39,40];
$souvenirs = [41,42];

// 2.Definir datos
$sql = "SELECT * FROM productos";
$resultado = $conexion->query($sql);

// 3. Convertir resultado a array
$productos = [];

while($fila = $resultado->fetch_assoc()){
    $productos[] = $fila;
}

 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>CARTA SANTA CLARA</title>
	<link rel="stylesheet" type="text/css" href="css/estilocartaSantaClara.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
	
</head>

<body class="">
	<div class="contenedorprincipal">
		<?php renderSeccion("Especialidades", $productos, $especialidades, true); ?>

		<?php renderSeccion("Entradas", $productos, $entradas); ?>

		<?php renderSeccion("Parrilla", $productos, $parrilla); ?>

		<?php renderSeccion("Sandwich", $productos, $sandwich); ?>

		<?php renderSeccion("Guarniciones", $productos, $guarniciones); ?>

		<?php renderSeccion("Postres", $productos, $postres); ?>

		<?php renderSeccion("Bebidas", $productos, $bebidas); ?>

		<?php renderSeccion("Cócteles", $productos, $cocteles); ?>

		<?php renderSeccion("Salsas", $productos, $salsas); ?>

		<?php renderSeccion("Souvenirs", $productos, $souvenirs); ?>
	</div>
	
	<div class="cartTab">		
		<div class="CartTitle">Carrito de Compras &#128722</div>
		<div class="listCart">
			<!--
			<div class="item2">
				<div class="image"><img src="IMAGENES/IMGCARTASANISIDRO/unpollo.webp"></div>
				<div class="nombre">Name</div>
				<div class="totalprice">S/200</div>
				<div class="quantity">
					<span class="minus"><</span>
					<span>1</span>
					<span class="plus">></span>
				</div>
			</div>-->
		</div>
		<div class="Sumary">
			
		</div>
		<div class="botones">
			<button class="close">Cerrar</button>
			<button class="checkOut">Realizar Pedido</button>
		</div>
	</div>
	<script src="js/calcular2.js"></script>
</body>
</html>

<?php 

include('pie.php');

 ?>