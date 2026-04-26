<?php
include 'conexion.php';
if ($_POST) {
    $id     = (int)$_POST['id'];
    $nombre = $_POST['nombre'] ?? '';
    $fecha  = $_POST['fecha_c'] ?? '';
    $costo  = $_POST['costo'] ?? 0;
    $inyeccion = $_POST['inyeccion'] ?? '';

    $stmt = $pdo->prepare("UPDATE puercos SET nombre=?, costo=?, fecha=? ,inyeccion=? WHERE id=?");
    $stmt->execute([$nombre, $costo, $fecha, $inyeccion, $id]);
}
header("Location: lista_puercos.php");
exit;
?>