<?php 

include('encabezado.php');

 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>INICIO</title>
	<link rel="stylesheet" type="text/css" href="css/estiloinicio.css">
	<!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">-->
</head>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<body>
	<div class="contenedorprincipal">
		<section class="slider"> <!--PRIMERA SECCION-->
			<div id="carouselExample" class="carousel slide"> <!--INICIO DE SLIDER OBTENIDO DE BOOTSTRAP-->
			  <div class="carousel-inner">
			    <div class="carousel-item active">
			      <img src="IMAGENES/SLIDER/slider1.avif" class="d-block w-100" alt="...">
			    </div>
			    <div class="carousel-item">
			      <img src="IMAGENES/SLIDER/slider2.avif" class="d-block w-100" alt="...">
			    </div>
			    <div class="carousel-item">
			      <img src="IMAGENES/SLIDER/slider3.avif" class="d-block w-100" alt="...">
			    </div>
			  </div>
			  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
			    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
			    <span class="visually-hidden">Previous</span>
			  </button>
			  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
			    <span class="carousel-control-next-icon" aria-hidden="true"></span>
			    <span class="visually-hidden">Next</span>
			  </button>
			</div> <!--FIN DE SLIDER OBTENIDO DE BOOTSTRAP-->
		</section> 
		
		<section class="locales"> <!--SEGUNDA SECCION-->
			<article class="claselocales">
				<aside class="restaurant"><img src="IMAGENES/LOCALES/local1.avif"></aside>
				<aside class="restaurant-description">
					<span class="titulo">Granja Azul Grill</span><br>
					<span class="subtitulo">El PoLo</span><br>
					<p class="description">Con el sabor y cariño de siempre, nuestro nuevo restaurante de El Polo te espera en un acogedor ambiente ubicado en el C.C. Urban Plaza El Polo, donde continúa nuestra deliciosa tradición e innovadoras alternativas.</p>
				</aside>
			</article>
			<article class="claselocales">
				<aside class="restaurant-description">
					<span class="titulo">Granja Azul Grill</span><br>
					<span class="subtitulo">Santa Clara</span><br>
					<p class="description">Desde hace más de 7 décadas, nuestra historia se sigue cocinando al calor de los buenos momentos. Disfruta de un delicioso almuerzo en un ambiente único y acogedor. Diversión en el parque infantil para lo más pequeños.</p>
				</aside>
				<aside class="restaurant"><img src="IMAGENES/LOCALES/local2.avif"></aside>
			</article>
			<article class="claselocales">
				<aside class="restaurant"><img src="IMAGENES/LOCALES/local3.avif"></aside>
				<aside class="restaurant-description">
					<span class="titulo">Granja Azul Grill</span><br>
					<span class="subtitulo">San Isidro</span><br>
					<p class="description">Un espacio donde también podrás disfrutar de la tradición de siempre acompañada de otras novedades. Si prefieres un plan de noche de cocteles y piqueos visita nuestro Grill Lounge ubicado en el tercer piso te espera de jueves a sábado a partir de las 7 pm.</p>
				</aside>
			</article>
		</section>
		<section id="galeria"> <!--TERCERA SECCION-->
			<article id="titulogaleria">
				<span>Siguenos</span>
				<a href="#">@granjaazul</a>
				<span>#GranjaAzul75Años</span>
			</article>
				
			<article class="fotosgaleria">
				<img src="IMAGENES/SLIDER INFERIOR/gal1.jpg">
				<img src="IMAGENES/SLIDER INFERIOR/gal2.jpg">
				<img src="IMAGENES/SLIDER INFERIOR/gal3.jpg">
				<img src="IMAGENES/SLIDER INFERIOR/gal4.jpg">
				<img src="IMAGENES/SLIDER INFERIOR/gal5.jpg">
				<img src="IMAGENES/SLIDER INFERIOR/gal6.jpg">
				<img src="IMAGENES/SLIDER INFERIOR/gal7.jpg">
				<img src="IMAGENES/SLIDER INFERIOR/gal8.jpg">
				<img src="IMAGENES/SLIDER INFERIOR/gal9.jpg">
				<img src="IMAGENES/SLIDER INFERIOR/gal10.jpg">
			</article>
			
		</section>
	</div>

</body>
</html>

<?php 

include('pie.php');

 ?>