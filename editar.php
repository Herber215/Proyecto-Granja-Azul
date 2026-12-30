<?php

include("conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM productos WHERE id='$id'";
$resultado = $conexion->query($sql);

$fila = $resultado->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2>Editar Producto</h2>

    <form action="actualizar.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">

        <input type="hidden" name="imagen_actual" value="<?php echo $fila['imagen']; ?>">

        <div class="mb-3">
            <label>Nombre</label>

            <input 
                type="text" 
                name="nombre" 
                class="form-control"
                value="<?php echo $fila['nombre']; ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label>Descripción</label>

            <textarea 
                name="descripcion"
                class="form-control"
                required
            ><?php echo $fila['descripcion']; ?></textarea>
        </div>

        <div class="mb-3">
            <label>Precio</label>

            <input 
                type="number"
                step="0.01"
                name="precio"
                class="form-control"
                value="<?php echo $fila['precio']; ?>"
                required
            >
        </div>

        <div class="mb-3">

            <label>Imagen Actual</label>

            <br>

            <img 
                src="IMAGENES/PLATOS/<?php echo $fila['imagen']; ?>" 
                width="120"
            >

        </div>

        <div class="mb-3">
            <label>Nueva Imagen</label>

            <input 
                type="file" 
                name="imagen"
                class="form-control"
            >
        </div>

        <button class="btn btn-primary">
            Actualizar
        </button>

        <a href="home.php" class="btn btn-secondary">
            Volver
        </a>

    </form>

</body>
</html>