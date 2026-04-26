<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Sistema de Puercos</title>
<link rel="stylesheet" href="style.css"></head>
<body>
    <header>
        <h1>🏠 Sistema de Control de Puercos</h1>
        <nav>
        <a href="index.php">inicio</a> 
    <a href="lista_puercos.php">Ver Puercos</a><br><br>
    <a href="F_ALIMENTO.PHP">Registrar Alimento</a> | 
    <a href="lista_alimentos.php">Ver Alimentos</a><br><br>
    <a href="f_MEDICAMENTO.PHP">Registrar Medicamento</a> | 
    <a href="lista_medicamentos.php">Ver Medicamentos</a>
        </nav>
    </header>
    <form action="guardar_puerco.php" method="POST">
    <h3>Registro de Puerco</h3>
    <label>Nombre:</label>
    <input type="text" name="nombre" required><br>
    
    <label>Fecha:</label>
    <input type="date" name="fecha_c" required><br>
    
    <label>Costo:</label>
    <input type="number" name="costo" required><br>
    
    <button type="submit">Guardar Puerco</button>
</form> </body>
</html>