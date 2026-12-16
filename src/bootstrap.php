<?php

    declare(strict_types=1);

    define('BASE_PATH', dirname(__DIR__));

    require BASE_PATH . '/autoloader.php';
    require BASE_PATH . '/config/config.php';
    require BASE_PATH . '/config/database.php';
    require BASE_PATH . '/config/routes.php';
    require_once BASE_PATH . '/src/Core/helpers.php';

    use Core\Router;

    if (session_status() === PHP_SESSION_NONE)
    {
        session_start();
    }

    Router::dispatch();