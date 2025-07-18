<?php
$host = 'mysql';
$db   = 'holamundo';
$user = 'root';
$pass = 'secret';
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    echo "¡Hola Mundo desde PHP+PDO con conexión a MySQL exitosa!";
} catch (PDOException $e) {
    die("Conexión fallida (PDO): " . $e->getMessage());
}
