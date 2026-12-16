<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tienda</title>
    <link rel="stylesheet" href="<?= e(url('public/tienda.css')) ?>">
</head>
<body>
<header>
    <strong>Tienda</strong>
    <nav aria-label="Navegación principal">
        <a href="<?= e(url()) ?>">Inicio</a>
        <a href="<?= e(url('productos')) ?>">Catálogo</a>
        <?php if (($_SESSION['usuario']['rol'] ?? null) === 'admin'): ?>
            <a href="<?= e(url('productos/nuevo')) ?>">Nuevo producto</a>
        <?php endif; ?>
    </nav>
</header>
<main>
