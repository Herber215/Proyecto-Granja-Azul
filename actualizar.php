<?php

include("conexion.php");

$id = $_POST['id'];

$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$precio = $_POST['precio'];

$imagenActual = $_POST['imagen_actual'];

/* VALIDAR SI SUBIERON NUEVA IMAGEN */

if($_FILES['imagen']['name'] != ""){

    $imagenNueva = $_FILES['imagen']['name'];
    $temp = $_FILES['imagen']['tmp_name'];

    $extension = strtolower(pathinfo($imagenNueva, PATHINFO_EXTENSION));

    $permitidas = array("jpg", "jpeg", "png", "webp");

    if(in_array($extension, $permitidas)){

        move_uploaded_file($temp, "IMAGENES/PLATOS/".$imagenNueva);

        /* ELIMINAR IMAGEN ANTIGUA */

        $rutaVieja = "IMAGENES/PLATOS/".$imagenActual;

        if(file_exists($rutaVieja)){
            unlink($rutaVieja);
        }

    }else{

        echo "Formato no permitido";
        exit();

    }

}else{

    $imagenNueva = $imagenActual;

}

/* ACTUALIZAR PRODUCTO */

$sql = "UPDATE productos SET

imagen='$imagenNueva',
nombre='$nombre',
descripcion='$descripcion',
precio='$precio'

WHERE id='$id'";

$conexion->query($sql);

/* REDIRECCIONAR */

header("Location: home.php");

?>