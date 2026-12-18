<?php

    declare(strict_types=1);

    define('BASE_PATH', dirname(__DIR__));
    require BASE_PATH . '/vendor/autoload.php';
    require BASE_PATH . '/config/database.php';

    use Core\DataBase;

    // Aquí irán las comprobaciones de cada paso
    $a = DataBase::getInstancia();
    $b = DataBase::getInstancia();
    
    echo ($a === $b ? 'Everything OK, both instances are the same' : 'ERROR, the instances are different');

    //Prueba 2
    $db = DataBase::getInstancia();
    $db->execute('SELECT id, nombre FROM categorias WHERE id = :id', [':id' => ['value' => 1]]);
    echo '<br>OK: execute() con parámetros no lanzó excepción<br>' . PHP_EOL;

    try 
    {
        $db->execute('SELECT * FROM tabla_que_no_existe');
        echo '<br>FALLO: debería lanzar PDOException' . PHP_EOL;
    } catch (PDOException $e) 
    {
        echo 'OK: PDOException capturada (la clase no la oculta)<br>' . PHP_EOL;
    }
    try 
    {
        $db->execute('SELECT id FROM categorias WHERE id = :x', [':x' => 5]); // formato incorrecto
        echo '<br>FALLO: debería lanzar InvalidArgumentException<br>' . PHP_EOL;
    } catch (InvalidArgumentException $e) 
    {
        echo 'OK: formato de parámetros validado' . PHP_EOL;
    }

    //Prueba 3

    $db->execute('SELECT id, nombre FROM categorias ORDER BY id');
    $categorias = $db->fetchAll();
    
    echo (count($categorias) >= 3 ? '<br>OK' : '<br>FALLO') . ': fetchAll devuelve las categorías' . PHP_EOL;
    echo (isset($categorias[0]['nombre']) ? '<br>OK' : '<br>FALLO') . ': las filas son arrays asociativos' . PHP_EOL;
    echo ($db->fetchAll() === [] ? '<br>OK' : '<br>FALLO') . ': sin consulta activa devuelve []<br>' . PHP_EOL;
    
    $db->execute('SELECT id FROM categorias ORDER BY id');
    $n = 0;
    
    while ($db->fetchRow() !== null) 
    {
        $n++;
    }

    echo ($n === count($categorias) ? 'OK' : 'FALLO') . ': fetchRow recorre todas las filas' . PHP_EOL;