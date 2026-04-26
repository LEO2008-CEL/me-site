<?php
include 'conexion.php';
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $pdo->prepare("DELETE FROM alimento WHERE id = ?")->execute([$id]);
}
header("Location: lista_alimentos.php");
exit;
?>