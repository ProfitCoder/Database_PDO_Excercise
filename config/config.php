<?php
// Dirección base del proyecto para el navegador (debe terminar en "/").

$publicPath = dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php');
$basePath = basename($publicPath) === 'public' ? dirname($publicPath) : $publicPath;
define('BASE_URL', rtrim($basePath, '/') . '/');

