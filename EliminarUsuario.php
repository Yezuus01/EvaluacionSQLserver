<?php
require_once 'conexion.php';
$mensaje = "";

// 1. Lógica para eliminar registros seleccionados
if (isset($_POST['eliminar']) && isset($_POST['id'])) {
    $ids_a_eliminar = $_POST['id'];
    if (!empty($ids_a_eliminar)) {
        try {
            $stmt = $conn->prepare("{CALL sp_EliminarUsuario(?)}");
            foreach ($ids_a_eliminar as $id) {
                $stmt->execute([intval($id)]);
            }
            $mensaje = "<p style='color:red;'>Usuarios eliminados correctamente.</p>";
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
    $where = "WHERE nombre_usuario LIKE ? OR email LIKE ? OR tipo_usuario LIKE ?";
    $params = ["%$busqueda%", "%$busqueda%", "%$busqueda%"];
}

// 3. Consulta para obtener los usuarios
$sql = "SELECT id_usuario, nombre_usuario, email, tipo_usuario, fecha_registro FROM usuarios $where ORDER BY id_usuario ASC";
$stmt_lista = $conn->prepare($sql);
$stmt_lista->execute($params);
$usuarios = $stmt_lista->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Usuarios</title>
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
    <h2>Eliminar Usuarios</h2>
    <?php echo $mensaje; ?>

    <form method="get" action="EliminarUsuario.php">
        <input type="text" name="buscar" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por usuario o email">
        <input type="submit" value="Buscar">
        <a href="EliminarUsuario.php"><button type="button">Ver Todos</button></a>
    </form>
    <br>

    <form method="post" action="EliminarUsuario.php">
        <table border="1">
            <tr>
                <th><input type="checkbox" onClick="seleccionarTodos(this)"></th>
                <th>ID</th><th>Nombre Usuario</th><th>Email</th><th>Tipo</th><th>Registro</th>
            </tr>
            <?php if (count($usuarios) > 0): ?>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><input type="checkbox" name="id[]" value="<?php echo $u['id_usuario']; ?>"></td>
                        <td><?php echo $u['id_usuario']; ?></td>
                        <td><?php echo $u['nombre_usuario']; ?></td>
                        <td><?php echo $u['email']; ?></td>
                        <td><?php echo $u['tipo_usuario']; ?></td>
                        <td><?php echo $u['fecha_registro']; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan='6'>No se encontraron registros.</td></tr>
            <?php endif; ?>
        </table>
        <br>
        <input type="submit" name="eliminar" value="Eliminar Seleccionados" onclick="return confirm('¿Está seguro? Esta acción no se puede deshacer.');">
    </form>
    <br>
    <a href="MostrarUsuario.php">Volver a lista de usuarios</a>
</body>
</html>