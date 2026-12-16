<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tienda</title>
    <link rel="stylesheet" href="<?= e(url('public/tienda.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="contenedor barra">
        <a class="marca" href="<?= e(url()) ?>">Tienda<span>.</span></a>
        <nav aria-label="Navegación principal">
            <a href="<?= e(url()) ?>">Inicio</a>
            <a href="<?= e(url('productos')) ?>">Catálogo</a>
            <?php if (($_SESSION['usuario']['rol'] ?? null) === 'admin'): ?>
                <a class="boton" href="<?= e(url('productos/nuevo')) ?>">Nuevo producto</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="contenedor contenido">
