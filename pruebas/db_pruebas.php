<?php

    declare(strict_types=1);

    define('BASE_PATH', dirname(__DIR__));
    require BASE_PATH . '/autoloader.php';
    require BASE_PATH . '/config/database.php';

    use Core\DataBase;

    // Aquí irán las comprobaciones de cada paso
    $a = DataBase::getInstancia();
    $b = DataBase::getInstancia();
    
    echo ($a === $b ? 'OK: misma instancia' : 'FALLO: son distintas');
