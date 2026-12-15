<?php

    declare(strict_types=1);

    define('BASE_PATH', dirname(__DIR__));
    require BASE_PATH . '/autoloader.php';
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
