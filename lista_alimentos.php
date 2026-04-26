<?php include 'conexion.php'; 
$stmt = $pdo->query("SELECT * FROM alimento ORDER BY id DESC");
$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Alimentos</title>
    <style>table { border-collapse: collapse; width: 100%; } th, td { border: 1px solid #ccc; padding: 8px; }</style>
<link rel="stylesheet" href="style.css"></head>
<body>
     <header>
       <h1>Lista de Alimentos</h1>
        <nav>
            <a href="index.php">inicio</a>
        <a href="F_PUERCO.PHP">Registrar Puerco</a>  
    <a href="lista_puercos.php">Ver Puercos</a>
    <a href="F_ALIMENTO.PHP">Registrar Alimento</a>  
    
    <a href="f_MEDICAMENTO.PHP">Registrar Medicamento</a> 
    <a href="lista_medicamentos.php">Ver Medicamentos</a>
        </nav>
    </header>
     <table><thead>
        <th colspan="1"><a href="F_ALIMENTO.PHP">➕ Agregar Nuevo Alimento</a><br><br></th>
        <th colspan="4">ELEMENTOS</th>
        <th colspan="2">MODIFICAR</th>
     </thead>
    

   
        <tr>
            <th>ID</th><th>Costo</th><th>Tipo</th><th>Cantidad</th><th>Fecha</th>
            <th>Modificar</th><th>Eliminar</th>
        </tr>
        <?php foreach ($registros as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= $r['costo'] ?></td>
            <td><?= htmlspecialchars($r['tipo']) ?></td>
            <td><?= htmlspecialchars($r['cantidad']) ?></td>
            <td><?= $r['fecha'] ?></td>
            <td><a href="editar_alimento.php?id=<?= $r['id'] ?>">✏️ Modificar</a></td>
            <td><a href="eliminar_alimento.php?id=<?= $r['id'] ?>" onclick="return confirm('¿Eliminar este alimento?')">🗑️ Eliminar</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>