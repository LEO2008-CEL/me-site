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
    <a href="F_ALIMENTO.PHP">Registrar Alimento</a> 
    <a href="lista_alimentos.php">Ver Alimentos</a>
    <a href="lista_medicamentos.php">Ver Medicamentos</a>
        </nav>
    </header>
    <form action="guardar_medicamento.php" method="POST">
    <h3>Registro de Medicamento</h3>
    <label>Nombre del Medicamento:</label>
    <input type="text" name="nombre" required><br>
    
    <label>Tipo (Especie/Uso):</label>
    <input type="text" name="tipo" required><br>
    
    <label>Fecha de Aplicación:</label>
    <input type="date" name="fecha" required><br>
    
    <button type="submit">Guardar Medicamento</button>
</form></body></html>
