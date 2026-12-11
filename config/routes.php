<?php
/** LISTA BLANCA DE RUTAS: solo las URLs registradas aquí son accesibles */

use Middlewares\AuthMiddleware;
use Controllers\AuthController;
use Controllers\PeliculaController;
use Controllers\UserController;
use Core\Router;

// Raíz: lleva al catálogo (que será privado)
Router::add('get', '/', function () {
    (new Core\Pages()) -> render('inicio');
});
