<?php
// Conexión a la base de datos usando PDO (MySQL / XAMPP).
// Se reutiliza en todos los módulos con require_once.

$host   = 'localhost';
$dbname = 'tienda_accesorios';
$user   = 'root';
$pass   = ''; 

try {
    $conexion = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Error de conexión: ' . $e->getMessage());
}
