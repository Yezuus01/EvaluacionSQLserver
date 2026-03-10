<?php
require_once 'conexion.php';

try {
    // Ejecutar el procedimiento almacenado
    $stmt = $conn->prepare("{CALL sp_ObtenerEmpleados}");
    $stmt->execute();
    $empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener los empleados: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Empleados</title>
    <link rel="stylesheet" href="css/misestilos.css">
</head>
<body>
    <h2>Listado de Empleados</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido Paterno</th>
            <th>Apellido Materno</th>
            <th>Fecha Nacimiento</th>
            <th>Teléfono</th>
            <th>Salario</th>
            <th>ID Dpto</th>
        </tr>

        <?php
        foreach ($empleados as $fila) {
            echo "<tr>";
            echo "<td>".$fila['id_empleado']."</td>";
            echo "<td>".$fila['nombre']."</td>";
            echo "<td>".$fila['apellido_paterno']."</td>";
            echo "<td>".$fila['apellido_materno']."</td>";
            echo "<td>".$fila['fecha_nacimiento']."</td>";
            echo "<td>".$fila['telefono']."</td>";
            echo "<td>".$fila['salario']."</td>";
            echo "<td>".$fila['id_departamento']."</td>";
            echo "</tr>";
        }
        ?>
    </table>
    <br>
    <a href="AdicionarEmpleados.php">Agregar nuevo empleado</a>
</body>
</html>