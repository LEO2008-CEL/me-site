<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Sistema de Puercos</title>
<link rel="stylesheet" href="style.css"></head>
<body>
    <header>
        <h1>🏠 Sistema de Control de Puercos</h1>
        <nav>
            <a href="index.php">inicio</a>
        <a href="F_PUERCO.PHP">Registrar Puerco</a> 
    <a href="lista_puercos.php">Ver Puercos</a>
    
    <a href="lista_alimentos.php">Ver Alimentos</a>
    <a href="f_MEDICAMENTO.PHP">Registrar Medicamento</a> 
    <a href="lista_medicamentos.php">Ver Medicamentos</a>
        </nav>
    </header>
    <form action="guardar_alimento.php" method="POST">
    <h3>Registro de Alimento</h3>
    <label>Tipo de Alimento:</label>
    <input type="text" name="tipo" required><br>
    
    <label>Cantidad:</label>
    <input type="text" name="cantidad" placeholder="Ej. 10 kg" required><br>
    
    <label>Costo:</label>
    <input type="number" name="costo" required><br>
    
    <label>Fecha de Compra:</label>
    <input type="date" name="fecha" required><br>
    
    <button type="submit">Guardar Alimento</button>
</form></body></html>
