<?php
include 'conexion.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM puercos WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();
if (!$row) die("Registro no encontrado");
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Editar Puerco</title>
<link rel="stylesheet" href="style.css"></head>
<body>
     <header>
        <h1>🏠 Sistema de Control de Puercos</h1>
        <nav>
        <a href="F_PUERCO.PHP">Registrar Puerco</a> | 
    <a href="lista_puercos.php">Ver Puercos</a><br><br>
    <a href="F_ALIMENTO.PHP">Registrar Alimento</a> | 
    <a href="lista_alimentos.php">Ver Alimentos</a><br><br>
    <a href="f_MEDICAMENTO.PHP">Registrar Medicamento</a> | 
    <a href="lista_medicamentos.php">Ver Medicamentos</a>
        </nav>
    </header>
<h3>Editar Puerco</h3>
<form action="actualizar_puerco.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <label>Nombre:</label><input type="text" name="nombre" value="<?= htmlspecialchars($row['nombre']) ?>" required><br>
    <label>Fecha:</label><input type="date" name="fecha_c" value="<?= $row['fecha'] ?>" required><br>
    <label>Costo:</label><input type="number" name="costo" value="<?= $row['costo'] ?>" required><br>
    <label>Inyeccion:</label><input type="text" name="inyeccion" value="<?= htmlspecialchars($row['inyeccion']) ?>" required><br>
    <button type="submit">Actualizar Puerco</button>
</form>
</body>
</html>