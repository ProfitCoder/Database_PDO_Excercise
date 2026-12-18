<?php
    declare(strict_types=1);

    define('BASE_PATH', dirname(__DIR__));
    require BASE_PATH . '/vendor/autoload.php';
    require BASE_PATH . '/config/database.php';

    use Models\Producto;
    use Repository\ProductoRepository;

    //Pruebas

    $p = new Producto(null, 1, 'Prueba', null, '10.00', '8.50', 3);
    echo ($p->precioFinal() === '8.50' && $p->enOferta() ? '<br>OK' : '<br>FALLO') . ': con oferta<br>' . PHP_EOL;

    $q = new Producto(null, 1, 'Prueba', null, '10.00', null, 3);
    echo ($q->precioFinal() === '10.00' && !$q->enOferta() ? '<br>OK' : '<br>FALLO') . ': sin oferta<br>' . PHP_EOL;

    $repositorio = new ProductoRepository();

    $productos = $repositorio->findAllActivos();

    foreach ($productos as $producto)
    {
        echo 'ID: ' . $producto->id . ' - ';
        echo $producto->nombre . ' - ';
        echo $producto->precioFinal() . ' €' . PHP_EOL;
    }

    $producto = $repositorio->findById(1);

    if ($producto === null)
    {
        echo 'No se encontró el producto.' . PHP_EOL;
    }
    else
    {
        echo 'Producto encontrado: ' . $producto->nombre . PHP_EOL;
    }