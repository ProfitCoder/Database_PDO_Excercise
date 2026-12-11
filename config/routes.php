<?php
/** LISTA BLANCA DE RUTAS: solo las URLs registradas aquí son accesibles */

use Core\Router;

// Raíz: lleva al catálogo (que será privado)
Router::add('get', '/', function () {
    (new Core\Pages()) -> render('inicio');
});
