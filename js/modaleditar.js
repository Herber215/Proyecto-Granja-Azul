const botonesEditar = document.querySelectorAll(".btnEditar");

botonesEditar.forEach(boton => {

    boton.addEventListener("click", () => {

        document.getElementById("edit_id").value =
        boton.dataset.id;

        document.getElementById("edit_nombre").value =
        boton.dataset.nombre;

        document.getElementById("edit_descripcion").value =
        boton.dataset.descripcion;

        document.getElementById("edit_precio").value =
        boton.dataset.precio;

        document.getElementById("edit_imagen_actual").value =
        boton.dataset.imagen;

        document.getElementById("edit_preview").src =
        "IMAGENES/PLATOS/" + boton.dataset.imagen;

        document.getElementById("edit_nombre_imagen").textContent =
        boton.dataset.imagen;

    });

});