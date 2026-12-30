<?php

function renderSeccion($titulo, $productos, $ids, $principal = false) {
?>

<div class="seccion">

    <?php if($principal): ?>

        <div class="contTitulo">
            <div class="title"><?= $titulo ?></div>
            <div class="iconcart">
                <i class="bi bi-cart-plus"></i>
                <span>0</span>
            </div>
        </div>

    <?php else: ?>

        <div class="contSubtitulo">
            <div class="subtitle"><?= $titulo ?></div>
        </div>

    <?php endif; ?>

    <div class="platos">

        <?php foreach($productos as $p): ?>

            <?php if(in_array($p['id'], $ids)): ?>

                <div class="item">

                    <img src="IMAGENES/PLATOS/<?= $p['imagen'] ?>">

                    <aside class="name"><?= $p['nombre'] ?></aside>

                    <aside class="description"><?= $p['descripcion'] ?></aside>

                    <aside class="price">S/<?= $p['precio'] ?></aside>

                    <button onclick="agregar(this)" class="addCart">
                        Añadir
                    </button>

                </div>

            <?php endif; ?>

        <?php endforeach; ?>

    </div>

</div>

<?php
}
?>