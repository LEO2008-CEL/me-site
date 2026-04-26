<?php
include 'conexion.php';
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $pdo->prepare("DELETE FROM puercos WHERE id = ?")->execute([$id]);
}
header("Location: lista_puercos.php");
exit;
?>