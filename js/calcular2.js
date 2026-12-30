let iconCart=document.querySelector('.iconcart');
let closeCart=document.querySelector('.close');
let body=document.querySelector('body');

const iconcartSpan = document.querySelector('.iconcart span');

let carrito=[];
let total=0;

iconCart.addEventListener('click', ()=>{
	body.classList.toggle('showcart')
})

closeCart.addEventListener('click', ()=>{
	body.classList.toggle('showcart')
})

function agregar(boton) {
    const item = boton.parentElement;

    const nombre = item.querySelector('.name').innerText;
    const precioTexto = item.querySelector('.price').innerText;
    const precio = parseFloat(precioTexto.replace('S/', ''));
    const imagen = item.querySelector('img').src;

    // Buscar si ya existe
    const productoExistente = carrito.find(p => p.nombre === nombre);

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
    contenedor.innerHTML = "";

    carrito.forEach((producto, index) => {
        const item = document.createElement('div');
        item.classList.add('item2');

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

        contenedor.appendChild(item);
    });

    calcularTotal();
}

function cambiarCantidad(index, cambio) {
    carrito[index].cantidad += cambio;

    // Si llega a 0 → eliminar producto
    if (carrito[index].cantidad <= 0) {
        carrito.splice(index, 1);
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