<?php
include 'conexion.php';

if ($_POST) {
    $costo    = $_POST['costo'] ?? 0;
    $tipo     = $_POST['tipo'] ?? '';
    $cantidad = $_POST['cantidad'] ?? '';
    $fecha    = $_POST['fecha'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO alimento (costo, tipo, cantidad, fecha) VALUES (?, ?, ?, ?)");
    $stmt->execute([$costo, $tipo, $cantidad, $fecha]);

    header("Location: F_ALIMENTO.PHP?mensaje=Registro guardado con éxito");
    exit;
}
?>