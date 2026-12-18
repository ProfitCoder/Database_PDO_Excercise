<?php

require_once dirname(__DIR__) . '/config/database.php';

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_DATABASE . ';charset=' . DB_CHARSET;
$opciones = [
 PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
 PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
 PDO::ATTR_EMULATE_PREPARES => false,
];
try {
 $conexion = new PDO($dsn, DB_USER, DB_PASSWORD, $opciones);
} catch (PDOException $e) {
 error_log('Error de conexión: ' . $e->getMessage());
 http_response_code(500);
 exit('Error crítico de conexión.');
}

echo "Conexion Existosa";

//PRUEBA Nº1

try {
 $stmt = $conexion->query('SELECT nombre, precio FROM productos WHERE activo = 1');
 echo '<ul>';
 foreach ($stmt as $fila) {
 echo '<li>' . e($fila['nombre']) . ' - '
 . number_format((float) $fila['precio'], 2, ',', '.') . ' €</li>';
 }
 echo '</ul>';
} catch (PDOException $e) {
 error_log('Error en la consulta: ' . $e->getMessage());
 echo 'No se pudo cargar el catálogo.';
}

//PRUEBA Nº 2

$precioMaximo = 50;
$categoriaId = 2;

$stmt = $conexion->prepare(
 'SELECT id, nombre, precio
 FROM productos
 WHERE categoria_id = :categoria
 AND precio < :precio
 ORDER BY precio ASC'
);

$stmt->bindValue(':categoria', $categoriaId, PDO::PARAM_INT);
$stmt->bindValue(':precio', $precioMaximo, PDO::PARAM_STR);
$stmt->execute();

$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

var_dump($productos);

//PRUEBA Nº3

$categoriaId = 1;

$stmt = $conexion->prepare(
 'SELECT id, nombre, precio
 FROM productos
 WHERE categoria_id = :categoria'
);

// Vinculamos la variable por referencia.
$stmt->bindParam(':categoria', $categoriaId, PDO::PARAM_INT);
// Primera consulta: categoría 1 (Portátiles).
$stmt->execute();
$portatiles = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Cambiamos el valor de la variable.
$categoriaId = 2;
// Segunda consulta: categoría 2 (Periféricos).
$stmt->execute();

$perifericos = $stmt->fetchAll(PDO::FETCH_ASSOC);

var_dump($perifericos);

//PRUEBA Nº4

