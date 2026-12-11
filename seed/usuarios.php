<?php
// seed_usuarios.php
declare(strict_types=1);
// si usas XAMPP localhost y como contraseña '' si no has hecho cambios
$pdo = new PDO(
 'mysql:host=db;dbname=tienda;charset=utf8mb4',
 'root',
 'root',
 [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
$usuarios = [
 ['Admin', 'Tienda', 'admin@tienda.test', 'ClaveAdmin#1', 'admin'],
 ['María', 'González López', 'maria@tienda.test', 'ClaveMaria#1', 'cliente'],
 ['Pablo', 'Ramírez Torres', 'pablo@tienda.test', 'ClavePablo#1', 'cliente'],
];
$stmt = $pdo->prepare(
 'INSERT INTO usuarios (nombre, apellidos, email, password, rol)
 VALUES (:nombre, :apellidos, :email, :password, :rol)'
);
foreach ($usuarios as [$nombre, $apellidos, $email, $clave, $rol]) {
 $stmt->execute([
 ':nombre' => $nombre,
 ':apellidos' => $apellidos,
 ':email' => $email,
 ':password' => password_hash($clave, PASSWORD_DEFAULT),
 ':rol' => $rol,
 ]);
}
echo 'Usuarios de prueba creados.' . PHP_EOL;
