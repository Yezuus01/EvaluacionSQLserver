<?php
require_once 'conexion.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Preparar la llamada al procedimiento almacenado
        // Son 7 parámetros: nombre, ap_paterno, ap_materno, fecha_nac, telefono, salario, id_depto
        $sql = "{CALL sp_AdiconarEmpleado(?, ?, ?, ?, ?, ?, ?)}";
        $stmt = $conn->prepare($sql);

        // Ejecutar con los datos del formulario
        $stmt->execute([
            $_POST['nombre'],
            $_POST['apellido_paterno'],
            $_POST['apellido_materno'],
            $_POST['fecha_nacimiento'],
            $_POST['telefono'],
            $_POST['salario'],
            $_POST['id_departamento']
        ]);

        $mensaje = "<p style='color:green;'>Empleado agregado correctamente.</p>";
    } catch (PDOException $e) {
        $mensaje = "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Empleado</title>
    <link rel="stylesheet" href="css/misestilos.css">
</head>
<body>
    <h2>Adicionar Nuevo Empleado</h2>
    <?php echo $mensaje; ?>
    
    <form method="post" action="AdicionarEmpleado.php">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br>

        <label>Apellido Paterno:</label><br>
        <input type="text" name="apellido_paterno" required><br>

        <label>Apellido Materno:</label><br>
        <input type="text" name="apellido_materno" required><br>

        <label>Fecha de Nacimiento:</label><br>
        <input type="date" name="fecha_nacimiento" required><br>

        <label>Teléfono:</label><br>
        <input type="text" name="telefono"><br>

        <label>Salario:</label><br>
        <input type="number" step="0.01" name="salario" required><br>

        <label>ID Departamento:</label><br>
        <input type="number" name="id_departamento" required><br><br>

        <input type="submit" value="Adicionar Empleado">
    </form>
    <br>
    <a href="MostrarEmpleados.php">Ver lista de Empleados</a>
</body>
</html>