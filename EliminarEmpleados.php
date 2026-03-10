<?php
require_once 'conexion.php';
$mensaje = "";

// 1. Lógica para eliminar registros seleccionados
if (isset($_POST['eliminar']) && isset($_POST['id'])) {
    $ids_a_eliminar = $_POST['id'];
    if (!empty($ids_a_eliminar)) {
        try {
            $stmt = $conn->prepare("{CALL sp_EliminarEmpleado(?)}");
            foreach ($ids_a_eliminar as $id) {
                $stmt->execute([intval($id)]);
            }
            $mensaje = "<p style='color:red;'>Registros eliminados correctamente.</p>";
        } catch (PDOException $e) {
            $mensaje = "<p style='color:red;'>Error al eliminar: " . $e->getMessage() . "</p>";
        }
    }
}

// 2. Lógica para el buscador
$where = "";
$params = [];
$busqueda = isset($_GET['buscar']) ? $_GET['buscar'] : "";

if (!empty($busqueda)) {
    $where = "WHERE nombre LIKE ? OR apellido_paterno LIKE ?";
    $params = ["%$busqueda%", "%$busqueda%"];
}

// 3. Consulta para obtener los empleados
$sql = "SELECT * FROM empleados $where ORDER BY id_empleado ASC";
$stmt_lista = $conn->prepare($sql);
$stmt_lista->execute($params);
$empleados = $stmt_lista->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Empleados</title>
    <link rel="stylesheet" href="css/misestilos.css">
    <script>
        function seleccionarTodos(source) {
            checkboxes = document.getElementsByName('id[]');
            for(var i=0, n=checkboxes.length; i<n;i++) {
                checkboxes[i].checked = source.checked;
            }
        }
    </script>
</head>
<body>
    <h2>Eliminar Empleados</h2>
    <?php echo $mensaje; ?>

    <form method="get" action="EliminarEmpleados.php">
        <input type="text" name="buscar" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por nombre...">
        <input type="submit" value="Buscar">
        <a href="EliminarEmpleados.php"><button type="button">Ver Todos</button></a>
    </form>
    <br>

    <form method="post" action="EliminarEmpleados.php">
        <table border="1">
            <tr>
                <th><input type="checkbox" onClick="seleccionarTodos(this)"></th>
                <th>ID</th><th>Nombre</th><th>A. Paterno</th><th>Teléfono</th>
            </tr>
            <?php if (count($empleados) > 0): ?>
                <?php foreach ($empleados as $fila): ?>
                    <tr>
                        <td><input type="checkbox" name="id[]" value="<?php echo $fila['id_empleado']; ?>"></td>
                        <td><?php echo $fila['id_empleado']; ?></td>
                        <td><?php echo $fila['nombre']; ?></td>
                        <td><?php echo $fila['apellido_paterno']; ?></td>
                        <td><?php echo $fila['telefono']; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan='5'>No se encontraron registros.</td></tr>
            <?php endif; ?>
        </table>
        <br>
        <input type="submit" name="eliminar" value="Eliminar Seleccionados" onclick="return confirm('¿Está seguro?');">
    </form>
</body>
</html>