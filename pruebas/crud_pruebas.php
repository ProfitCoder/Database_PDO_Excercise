<?php
    declare(strict_types=1);

    define('BASE_PATH', dirname(__DIR__));
    require BASE_PATH . '/autoloader.php';
    require BASE_PATH . '/config/database.php';

    use Models\Producto;
    use Repositories\ProductoRepository;

    //Pruebas

    $p = new Producto(null, 1, 'Prueba', null, '10.00', '8.50', 3);
    echo ($p->precioFinal() === '8.50' && $p->enOferta() ? '<br>OK' : '<br>FALLO') . ': con oferta<br>' . PHP_EOL;

    $q = new Producto(null, 1, 'Prueba', null, '10.00', null, 3);
    echo ($q->precioFinal() === '10.00' && !$q->enOferta() ? '<br>OK' : '<br>FALLO') . ': sin oferta<br>' . PHP_EOL;