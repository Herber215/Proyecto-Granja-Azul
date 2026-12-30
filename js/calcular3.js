let iconCart=document.querySelector('.iconcart');//Asignamos la clase .iconcart a la variable declarada iconcart
let closeCart=document.querySelector('.close');//Asignamos la clase .close a la variable declarada closecart
let body=document.querySelector('body');//Asignamos el body del html a la variable declarada body

const iconcartSpan = document.querySelector('.iconcart span');//Asignamos la etiqueta span de la clase .iconcart

let carrito=[];
let total=0;

iconCart.addEventListener('click', ()=>{
	body.classList.toggle('showcart')//Agregamos al body la clase showcart y con esto ya se ve el carrito
})

closeCart.addEventListener('click', ()=>{
	body.classList.toggle('showcart')//Quitamos la clase showcart del body y con esto ya no se ve el carrito
})

function agregar(boton) {//Creamos la funcion agregar a la que le pasaremos como parametro boton del html
    const item = boton.parentElement;//Asignamos el elemento padre del boton a item (donde están nombre, precio, imagen, etc.)

    const nombre = item.querySelector('.name').innerText;//Dentro de item busca el elemento con la clase .name, obtiene su texto con innerText y lo guarda en la constante nombre
    const precioTexto = item.querySelector('.price').innerText;//Dentro de item busca el elemento con la clase .price, obtiene su texto con innerText y lo guarda en la constante precioTexto
    const precio = parseFloat(precioTexto.replace('S/', ''));//Primero quitamos el S/ con replace y lo que queda lo convertimos en numero
    const imagen = item.querySelector('img').src;//Obtiene la imagen del producto y la guardamos en la constante imagen

    // Buscar si ya existe
    const productoExistente = carrito.find(p => p.nombre === nombre);//Recorremos el carrito con carrito.find y para cada producto p en el carrito, revisa si su nombre es igual al nombre que estoy agregando

    if (productoExistente) {
        productoExistente.cantidad++;
    } else {
        carrito.push({
            nombre: nombre,
            precio: precio,
            imagen: imagen,
            cantidad: 1
        });
    }

    renderCarrito();
}

function renderCarrito() {
    const contenedor = document.querySelector('.listCart');
    contenedor.innerHTML = "";//Limpia el contenido del contenedor.

    carrito.forEach((producto, index) => {
        const item = document.createElement('div');//Creamos un nuevo div y lo asignamos a la constante item
        item.classList.add('item2');//Agregamos la clase item2 al div que acabamos de crear

        item.innerHTML = `
            <div class="image"><img src="${producto.imagen}"></div>
            <div class="nombre">${producto.nombre}</div>
            <div class="totalprice">S/${(producto.precio * producto.cantidad).toFixed(2)}</div>
            <div class="quantity">
                <span class="minus" onclick="cambiarCantidad(${index}, -1)"><</span>
                <span>${producto.cantidad}</span>
                <span class="plus" onclick="cambiarCantidad(${index}, 1)">></span>
            </div>
        `;

        contenedor.appendChild(item);//Agregamos el div con todo lo que ya tiene en el carrito
    });

    calcularTotal();
}

function cambiarCantidad(index, cambio) {
    carrito[index].cantidad += cambio;//Accedemos a un producto especifico en el carrito con carrito[index] y .cantidad nos da su cantidad actual y con cambio le sumamos o restamos

    // Si llega a 0 → eliminar producto
    if (carrito[index].cantidad <= 0) {
        carrito.splice(index, 1);//Borramos el elemnto en esa posicion si es que quedó en cero
    }

    renderCarrito();
}

function calcularTotal() {
    const summary = document.querySelector('.Sumary');

    let total = 0;
    let totalQuantity = 0;

    carrito.forEach(producto => {
        total += producto.precio * producto.cantidad;
        totalQuantity += producto.cantidad;
    });

    summary.innerHTML = `
	  <div class="total-line">
	    <span>Total:</span>
	    <span>S/${total.toFixed(2)}</span>
	  </div>
	`;
    iconcartSpan.innerText = totalQuantity;
}