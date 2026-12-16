<h1>Catálogo</h1>

<?php if ($productos === []): ?>
    <p>No hay productos activos.</p>
<?php else: ?>
    <ul class="productos">
        <?php foreach ($productos as $producto): ?>
            <li>
                <a href="<?= e(url('productos/' . $producto->id)) ?>">
                    <?= e($producto->nombre) ?>
                </a>
                <br>
                <?= e($categorias[$producto->categoriaId] ?? '') ?>
                · <?= e($producto->precioFinal()) ?> €
                <?php if ($producto->enOferta()): ?>
                    <del><?= e($producto->precio) ?> €</del>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
