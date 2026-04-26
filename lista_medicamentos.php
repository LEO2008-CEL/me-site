<?php include 'conexion.php'; 
$stmt = $pdo->query("SELECT * FROM medicamento ORDER BY id DESC");
$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Medicamentos</title>
    <style>table { border-collapse: collapse; width: 100%; } th, td { border: 1px solid #ccc; padding: 8px; }</style>
<link rel="stylesheet" href="style.css"></head>
<body>
     <header>
       <h1>Lista de Medicamentos</h1>
        <nav>
        <a href="index.php">inicio</a>
        <a href="F_PUERCO.PHP">Registrar Puerco</a> 
    <a href="lista_puercos.php">Ver Puercos</a>
    <a href="F_ALIMENTO.PHP">Registrar Alimento</a> 
    <a href="lista_alimentos.php">Ver Alimentos</a>
    <a href="f_MEDICAMENTO.PHP">Registrar Medicamento</a> 
    
        </nav>
    </header>
    <table>
     <thead>
        <th colspan="1"> <a href="f_MEDICAMENTO.PHP">➕ Agregar Nuevo Medicamento</a></th>
        <th colspan="3">ELEMENTOS</th>
        <th colspan="2">MODIFICAR</th>
     </thead>

    
        <tr>
            <th>ID</th><th>Nombre</th><th>Tipo</th><th>Fecha</th>
            <th>Modificar</th><th>Eliminar</th>
        </tr>
        <?php foreach ($registros as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['nombre']) ?></td>
            <td><?= htmlspecialchars($r['tipo']) ?></td>
            <td><?= $r['fecha'] ?></td>
            <td><a href="editar_medicamento.php?id=<?= $r['id'] ?>">✏️ Modificar</a></td>
            <td><a href="eliminar_medicamento.php?id=<?= $r['id'] ?>" onclick="return confirm('¿Eliminar este medicamento?')">🗑️ Eliminar</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>