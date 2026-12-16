<?php
/** LISTA BLANCA DE RUTAS: solo las URLs registradas aquí son accesibles */

use Core\Router;
use Controllers\ProductoController;

// Raíz: lleva al catálogo (que será privado)
Router::add('get', '/', function () {
    (new Core\Pages()) -> render('inicio');
});

Router::add('get', 'productos', [ProductoController::class, 'index']);
Router::add('get', 'productos/nuevo', [ProductoController::class, 'create']);
Router::add('post', 'productos', [ProductoController::class, 'store']);
Router::add('get', 'productos/:id', [ProductoController::class, 'show']);
Router::add('get', 'productos/:id/editar', [ProductoController::class, 'edit']);
Router::add('post', 'productos/:id/actualizar', [ProductoController::class, 'update']);
Router::add('post', 'productos/:id/retirar', [ProductoController::class, 'destroy']);