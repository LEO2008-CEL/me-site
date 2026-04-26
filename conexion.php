<?php
$host = "localhost";
$db   = "puercos";           // ← Nombre correcto de la base de datos
$user = "root";
$pass = "";                  // vacío en XAMPP
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Conexión exitosa"; // descomenta solo para probar
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>