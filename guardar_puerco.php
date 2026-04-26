<?php
include 'conexion.php';

if ($_POST) {
    $nombre = $_POST['nombre'] ?? '';
    $fecha  = $_POST['fecha_c'] ?? '';
    $costo  = $_POST['costo'] ?? 0;
    $inyeccion = ''; // campo que no está en el formulario actual

    $stmt = $pdo->prepare("INSERT INTO puercos (nombre, costo, fecha, inyeccion) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nombre, $costo, $fecha, $inyeccion]);

    header("Location: F_PUERCO.PHP?mensaje=Registro guardado con éxito");
    exit;
}
?>