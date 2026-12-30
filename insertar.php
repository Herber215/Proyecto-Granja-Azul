<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$precio = $_POST['precio'];

$imagen = $_FILES['imagen']['name'];
$temp = $_FILES['imagen']['tmp_name'];

move_uploaded_file($temp, "IMAGENES/PLATOS/".$imagen);

$sql = "INSERT INTO productos(imagen, nombre, descripcion, precio)
VALUES('$imagen', '$nombre', '$descripcion', '$precio')";

$conexion->query($sql);

header("Location: home.php");

?>