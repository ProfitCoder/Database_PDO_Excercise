<?php

if ($id === null)
{
    $titulo = 'Nuevo producto';
    $accion = 'productos';
}
else
{
    $titulo = 'Editar producto';
    $accion = 'productos/' . $id . '/actualizar';
}

?>

<h1><?= e($titulo) ?></h1>

<?php if (isset($errores['general'])): ?>
    <p role="alert"><?= e($errores['general']) ?></p>
<?php endif; ?>

<form method="post" action="<?= e(url($accion)) ?>">
    <p>
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" value="<?= e($datos['nombre'] ?? '') ?>">
        <span><?= e($errores['nombre'] ?? '') ?></span>
    </p>

    <p>
        <label for="categoria_id">Categoría</label>
        <select id="categoria_id" name="categoria_id">
            <option value="">Selecciona una categoría</option>

            <?php foreach ($categorias as $categoriaId => $nombre): ?>
                <option value="<?= e((string) $categoriaId) ?>"
                    <?php if ((string) ($datos['categoria_id'] ?? '') === (string) $categoriaId): ?>
                        selected
                    <?php endif; ?>
                >
                    <?= e($nombre) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <span><?= e($errores['categoria_id'] ?? '') ?></span>
    </p>

    <p>
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion"><?= e($datos['descripcion'] ?? '') ?></textarea>
    </p>

    <p>
        <label for="precio">Precio</label>
        <input id="precio" name="precio" inputmode="decimal"
               value="<?= e($datos['precio'] ?? '') ?>">
        <span><?= e($errores['precio'] ?? '') ?></span>
    </p>

    <p>
        <label for="stock">Stock</label>
        <input id="stock" name="stock" inputmode="numeric"
               value="<?= e((string) ($datos['stock'] ?? '')) ?>">
        <span><?= e($errores['stock'] ?? '') ?></span>
    </p>

    <button type="submit">Guardar</button>
    <a href="<?= e(url('productos')) ?>">Cancelar</a>
</form>