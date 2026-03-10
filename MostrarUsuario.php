<?php
require_once 'conexion.php';

try {
    // Ejecutar el procedimiento almacenado
    $stmt = $conn->prepare("{CALL sp_ObtenerUsuarios}");
    $stmt->execute();
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener los usuarios: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Usuarios</title>
    <link rel="stylesheet" href="css/misestilos.css">
</head>
<body>
    <h2>Listado de Usuarios</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre Usuario</th>        
            <th>Email</th>
            <th>Tipo Usuario</th>
            <th>Fecha Registro</th>
        </tr>
        
        <?php foreach ($usuarios as $fila): ?>
        <tr>
            <td><?php echo htmlspecialchars($fila['id_usuario']); ?></td>
            <td><?php echo htmlspecialchars($fila['nombre_usuario']); ?></td>
            <td><?php echo htmlspecialchars($fila['email']); ?></td>
            <td><?php echo htmlspecialchars($fila['tipo_usuario']); ?></td>
            <td><?php echo htmlspecialchars($fila['fecha_registro']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="AdicionarUsuario.php">Agregar nuevo usuario</a>
</body>
</html>