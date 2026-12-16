<h1><?= e($producto->nombre) ?></h1>

<p>Categoría: <?= e($categorias[$producto->categoriaId] ?? '') ?></p>
<p><?= e($producto->descripcion) ?></p>
<p>Precio: <?= e($producto->precioFinal()) ?> €</p>
<p>Stock: <?= e((string) $producto->stock) ?></p>

<?php if (($_SESSION['usuario']['rol'] ?? null) === 'admin'): ?>
    <p><a href="<?= e(url('productos/' . $producto->id . '/editar')) ?>">Editar</a></p>

    <form method="post" action="<?= e(url('productos/' . $producto->id . '/retirar')) ?>">
        <button type="submit">Retirar del catálogo</button>
    </form>
<?php endif; ?>

<p><a href="<?= e(url('productos')) ?>">Volver al catálogo</a></p>
