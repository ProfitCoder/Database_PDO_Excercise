<h1>Catálogo</h1>

<?php if ($productos === []): ?>
    <p>No hay productos activos.</p>
<?php else: ?>
    <ul class="catalogo">
        <?php foreach ($productos as $producto): ?>
            <li class="tarjeta">
                <p class="categoria"><?= e($categorias[$producto->categoriaId] ?? '') ?></p>
                <h2>
                    <a href="<?= e(url('productos/' . $producto->id)) ?>">
                        <?= e($producto->nombre) ?>
                    </a>
                </h2>
                <p class="precio">
                    <?= e($producto->precioFinal()) ?> €
                    <?php if ($producto->enOferta()): ?>
                        <del><?= e($producto->precio) ?> €</del>
                    <?php endif; ?>
                </p>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
