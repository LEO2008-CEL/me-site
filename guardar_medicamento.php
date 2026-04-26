<?php
include 'conexion.php';

if ($_POST) {
    $nombre = $_POST['nombre'] ?? '';
    $tipo   = $_POST['tipo'] ?? '';
    $fecha  = $_POST['fecha'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO medicamento (nombre, tipo, fecha) VALUES (?, ?, ?)");
    $stmt->execute([$nombre, $tipo, $fecha]);

    header("Location: f_MEDICAMENTO.PHP?mensaje=Registro guardado con éxito");
    exit;
}
?>