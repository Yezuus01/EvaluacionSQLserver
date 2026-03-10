<?php
require_once 'conexion.php';

$mostrar_lista = true;
$mensaje = "";
$empleado = null;

// 1. Lógica de Actualización
if (isset($_POST['guardar'])) {
    try {
        $sql = "{CALL sp_ActualizarEmpleado(?, ?, ?, ?, ?, ?, ?)}";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $_POST['id_empleado'],
            $_POST['nombre'],
            $_POST['apellido_paterno'],
            $_POST['apellido_materno'],
            $_POST['fecha_nacimiento'],
            $_POST['telefono'],
            $_POST['salario'],
            $_POST['id_departamento']
        ]);
        $mensaje = "Empleado actualizado correctamente.";
        $mostrar_lista = true;
    } catch (PDOException $e) {
        $mensaje = "Error al actualizar: " . $e->getMessage();
    }
}

// 2. Lógica para recuperar datos al presionar "Modificar"
if (isset($_POST['modificar'])) {
    if (isset($_POST['ids']) && count($_POST['ids']) == 1) {
        $id_editar = intval($_POST['ids'][0]);
        $stmt = $conn->prepare("{CALL sp_ObtenerEmpleadoPorId(?)}");
        $stmt->execute([$id_editar]);
        $empleado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($empleado) {
            $mostrar_lista = false;
        } else {
            $mensaje = "Error: Empleado no encontrado.";
        }
    } else {
        $mensaje = "Por favor, seleccione un solo registro.";
    }
}

// 3. Lógica de búsqueda y listado
$where = "";
$params = [];
$busqueda = isset($_GET['buscar']) ? $_GET['buscar'] : "";

if (!empty($busqueda)) {
    $where = "WHERE nombre LIKE ? OR apellido_paterno LIKE ?";
    $params = ["%$busqueda%", "%$busqueda%"];
}

$sql_lista = "SELECT * FROM empleados $where ORDER BY id_empleado ASC";
$stmt_lista = $conn->prepare($sql_lista);
$stmt_lista->execute($params);
$lista_empleados = $stmt_lista->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Empleado</title>
    <link rel="stylesheet" href="css/misestilos.css">
</head>
<body>
    <h2>Modificar Empleado</h2>
    <?php if ($mensaje): ?> <p style="color:blue; font-weight: bold;"><?php echo $mensaje; ?></p> <?php endif; ?>

    <?php if (!$mostrar_lista && $empleado): ?>
        <h3>Editar Datos</h3>
        <form method="post" action="ModificarEmpleados.php">
            <input type="hidden" name="id_empleado" value="<?php echo $empleado['id_empleado']; ?>">
            <label>Nombre:</label><br>
            <input type="text" name="nombre" value="<?php echo $empleado['nombre']; ?>" required><br>
            <label>Apellido Paterno:</label><br>
            <input type="text" name="apellido_paterno" value="<?php echo $empleado['apellido_paterno']; ?>" required><br>
            <label>Apellido Materno:</label><br>
            <input type="text" name="apellido_materno" value="<?php echo $empleado['apellido_materno']; ?>" required><br>
            <label>Fecha Nac.:</label><br>
            <input type="date" name="fecha_nacimiento" value="<?php echo $empleado['fecha_nacimiento']; ?>" required><br>
            <label>Teléfono:</label><br>
            <input type="text" name="telefono" value="<?php echo $empleado['telefono']; ?>"><br>
            <label>Salario:</label><br>
            <input type="number" step="0.01" name="salario" value="<?php echo $empleado['salario']; ?>" required><br>
            <label>ID Depto:</label><br>
            <input type="number" name="id_departamento" value="<?php echo $empleado['id_departamento']; ?>" required><br><br>
            
            <input type="submit" name="guardar" value="Guardar Cambios">
            <a href="ModificarEmpleados.php"><button type="button">Cancelar</button></a>
        </form>
    <?php else: ?>
        <form method="get" action="ModificarEmpleados.php">
            <input type="text" name="buscar" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por nombre...">
            <input type="submit" value="Buscar">
        </form>
        <br>
        <form method="post" action="ModificarEmpleados.php">
            <table border="1">
                <tr><th>Sel</th><th>ID</th><th>Nombre</th><th>A. Paterno</th><th>A. Materno</th></tr>
                <?php foreach ($lista_empleados as $e): ?>
                    <tr>
                        <td><input type="checkbox" name="ids[]" value="<?php echo $e['id_empleado']; ?>"></td>
                        <td><?php echo $e['id_empleado']; ?></td>
                        <td><?php echo $e['nombre']; ?></td>
                        <td><?php echo $e['apellido_paterno']; ?></td>
                        <td><?php echo $e['apellido_materno']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <br>
            <input type="submit" name="modificar" value="Modificar Seleccionado">
        </form>
    <?php endif; ?>
</body>
</html>