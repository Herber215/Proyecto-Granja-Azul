<?php

include("conexion.php");

$id = $_GET['id'];

/* BUSCAR IMAGEN */

$sql = "SELECT imagen FROM productos WHERE id = '$id'";
$resultado = $conexion->query($sql);

$fila = $resultado->fetch_assoc();

$imagen = $fila['imagen'];

/* ELIMINAR IMAGEN DE LA CARPETA */

$ruta = "IMAGENES/PLATOS/".$imagen;

if(file_exists($ruta)){
    unlink($ruta);
}

/* ELIMINAR PRODUCTO */

$sqlEliminar = "DELETE FROM productos WHERE id = '$id'";

$conexion->query($sqlEliminar);

/* REDIRECCIONAR */

header("Location: home.php");

?>