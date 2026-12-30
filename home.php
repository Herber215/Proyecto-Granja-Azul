<?php

session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

include("conexion.php");

$sql = "SELECT * FROM productos";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Productos</title>
    <link rel="stylesheet" type="text/css" href="css/estilohome.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

</head>
<body>

    <h1>Lista de Productos</h1>

    <br>

    <div class="d-flex gap-2">
    
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalProducto">
            <i class="bi bi-plus-circle"></i> Agregar Producto
        </button>

        <a href="logout.php" class="btn btn-danger">
            <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
        </a>

    </div>

    <br><br>

    <!--MODAL DE AGREGAR PRODUCTOS-->
    <div class="modal fade" id="modalProducto" tabindex="-1">

        <div class="modal-dialog">

            <div class="modal-content">

                <form action="insertar.php" method="POST" enctype="multipart/form-data">

                    <div class="modal-header">
                        <h5 class="modal-title">Agregar Producto</h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label>Nombre</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Descripción</label>
                            <textarea name="descripcion" class="form-control"></textarea>
                        </div>

                        <div class="mb-3">
                            <label>Precio</label>
                            <input type="number" step="0.01" name="precio" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Imagen</label>
                            <input type="file" name="imagen" class="form-control" required>
                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="submit" class="btn btn-primary">
                            Guardar
                        </button>

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancelar
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <!--MODAL DE EDITAR PRODUCTO-->

    <div class="modal fade" id="modalEditar" tabindex="-1">

        <div class="modal-dialog">

            <div class="modal-content">

                <form action="actualizar.php" method="POST" enctype="multipart/form-data">

                    <div class="modal-header">
                        <h5 class="modal-title">Editar Producto</h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <input type="hidden" name="id" id="edit_id">

                        <input type="hidden" name="imagen_actual" id="edit_imagen_actual">

                        <div class="mb-3">
                            <label>Nombre</label>

                            <input
                                type="text"
                                name="nombre"
                                id="edit_nombre"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label>Descripción</label>

                            <textarea
                                name="descripcion"
                                id="edit_descripcion"
                                class="form-control"
                                
                            ></textarea>
                        </div>

                        <div class="mb-3">
                            <label>Precio</label>

                            <input
                                type="number"
                                step="0.01"
                                name="precio"
                                id="edit_precio"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="mb-3">

                            <label>Imagen Actual</label>

                            <br>

                            <img id="edit_preview" width="120">

                            <p id="edit_nombre_imagen" class="mt-2"></p>

                        </div>

                        <div class="mb-3">

                            <label>Nueva Imagen</label>

                            <input
                                type="file"
                                name="imagen"
                                class="form-control"
                            >

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="submit" class="btn btn-success">
                            Actualizar
                        </button>

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancelar
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <table>

        <tr>
            <th>ID</th>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Acciones</th>
        </tr>

        <?php while($fila = $resultado->fetch_assoc()) { ?>

        <tr>

            <td><?php echo $fila['id']; ?></td>

            <td>
                <img src="IMAGENES/PLATOS/<?php echo $fila['imagen']; ?>">
            </td>

            <td><?php echo $fila['nombre']; ?></td>

            <td><?php echo $fila['descripcion']; ?></td>

            <td>S/<?php echo $fila['precio']; ?></td>

            <td>

                <a 
                    class="btn-editar btnEditar"

                    href="#"

                    data-id="<?php echo $fila['id']; ?>"
                    data-nombre="<?php echo $fila['nombre']; ?>"
                    data-descripcion="<?php echo $fila['descripcion']; ?>"
                    data-precio="<?php echo $fila['precio']; ?>"
                    data-imagen="<?php echo $fila['imagen']; ?>"

                    data-bs-toggle="modal"
                    data-bs-target="#modalEditar"
                >
                    <i class="bi bi-pencil-square"></i>EDITAR
                </a>
                <!--
                <a class="btn-editar" href="editar.php?id=<?php echo $fila['id']; ?>">
                    <i class="bi bi-pencil-square"></i>EDITAR
                </a>
                -->
                <a class="btn-eliminar" href="eliminar.php?id=<?php echo $fila['id']; ?>"
                    onclick="return confirm('¿Estas seguro de eliminar este registro?')">
                    <i class="bi bi-trash3-fill"></i>ELIMINAR                               
                </a>
            </td>

        </tr>

        <?php } ?>

    </table>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/modaleditar.js"></script>
</body>
</html>