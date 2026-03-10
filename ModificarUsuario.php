<?php
require_once 'conexion.php';

$mostrar_lista = true;
$mensaje = "";
$usuario = null;

// 1. Lógica de Actualización
if (isset($_POST['guardar'])) {
    try {
        $stmt = $conn->prepare("{CALL sp_ActualizarUsuario(?, ?, ?, ?)}");
        $stmt->execute([
            $_POST['id_usuario'],
            $_POST['nombre_usuario'],
            $_POST['email'],
            $_POST['tipo_usuario']
        ]);
        $mensaje = "Usuario actualizado correctamente.";
        $mostrar_lista = true;
    } catch (PDOException $e) {
        $mensaje = "Error al actualizar: " . $e->getMessage();
    }
}

// 2. Lógica para recuperar datos al presionar "Modificar"
if (isset($_POST['modificar'])) {
    if (isset($_POST['ids']) && count($_POST['ids']) == 1) {
        $id_editar = intval($_POST['ids'][0]);
        $stmt = $conn->prepare("{CALL sp_ObtenerUsuarioPorId(?)}");
        $stmt->execute([$id_editar]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($usuario) {
            $mostrar_lista = false;
        } else {
            $mensaje = "Error: Usuario no encontrado.";
        }
    } else {
        $mensaje = "Por favor, seleccione exactamente un usuario.";
    }
}

// 3. Lógica de búsqueda y listado
$where = "";
$params = [];
$busqueda = isset($_GET['buscar']) ? $_GET['buscar'] : "";

if (!empty($busqueda)) {
    $where = "WHERE nombre_usuario LIKE ? OR email LIKE ? OR tipo_usuario LIKE ?";
    $params = ["%$busqueda%", "%$busqueda%", "%$busqueda%"];
}

$sql_lista = "SELECT * FROM usuarios $where ORDER BY id_usuario ASC";
$stmt_lista = $conn->prepare($sql_lista);
$stmt_lista->execute($params);
$lista_usuarios = $stmt_lista->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Usuario</title>
    <link rel="stylesheet" href="css/misestilos.css">
</head>
<body>
    <h2>Modificar Usuario</h2>
    <?php if ($mensaje): ?><p style="color:blue; font-weight: bold;"><?php echo $mensaje; ?></p><?php endif; ?>

    <?php if (!$mostrar_lista && $usuario): ?>
        <h3>Editar Datos del Usuario</h3>
        <form method="post" action="ModificarUsuario.php">
            <input type="hidden" name="id_usuario" value="<?php echo $usuario['id_usuario']; ?>">
            
            <label>Nombre Usuario:</label><br>
            <input type="text" name="nombre_usuario" value="<?php echo $usuario['nombre_usuario']; ?>" required><br><br>
            
            <label>Email:</label><br>
            <input type="email" name="email" value="<?php echo $usuario['email']; ?>" required><br><br>
            
            <label>Tipo Usuario:</label><br>
            <select name="tipo_usuario" required>
                <option value="administrador" <?php if($usuario['tipo_usuario']=='administrador') echo 'selected'?>>Administrador</option>
                <option value="lector" <?php if($usuario['tipo_usuario']=='lector') echo 'selected'?>>Lector</option>
                <option value="editor" <?php if($usuario['tipo_usuario']=='editor') echo 'selected'?>>Editor</option>
            </select><br><br>
            
            <input type="submit" name="guardar" value="Guardar Cambios">
            <a href="ModificarUsuario.php"><button type="button">Cancelar</button></a>
        </form>
    <?php else: ?>
        <form method="get" action="ModificarUsuario.php">
            <input type="text" name="buscar" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por usuario o email">
            <input type="submit" value="Buscar">
            <a href="ModificarUsuario.php"><button type="button">Ver Todos</button></a>
        </form>
        <br>
        <form method="post" action="ModificarUsuario.php">
            <table border="1">
                <tr><th>Sel</th><th>ID</th><th>Usuario</th><th>Email</th><th>Tipo</th></tr>
                <?php foreach ($lista_usuarios as $u): ?>
                    <tr>
                        <td><input type="checkbox" name="ids[]" value="<?php echo $u['id_usuario']; ?>"></td>
                        <td><?php echo $u['id_usuario']; ?></td>
                        <td><?php echo $u['nombre_usuario']; ?></td>
                        <td><?php echo $u['email']; ?></td>
                        <td><?php echo $u['tipo_usuario']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <br>
            <input type="submit" name="modificar" value="Modificar Seleccionado">
        </form>
    <?php endif; ?>
</body>
</html>