<?php
require_once 'conexion.php';
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Llamada al procedimiento almacenado sp_InsertarUsuario
        $sql = "{CALL sp_InsertarUsuario(?, ?, ?, ?)}";
        $stmt = $conn->prepare($sql);
        
        // Ejecución con parámetros
        $stmt->execute([
            $_POST['nombre_usuario'],
            $_POST['contrasena'], // Asegúrate de que coincida con tu columna en BD
            $_POST['email'],
            $_POST['tipo_usuario']
        ]);
        
        $mensaje = "<p style='color:green;'>Usuario agregado correctamente.</p>";
    } catch (PDOException $e) {
        $mensaje = "<p style='color:red;'>Error al guardar: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Usuario</title>
    <link rel="stylesheet" href="css/misestilos.css">
</head>
<body>
    <h2>Adicionar Nuevo Usuario</h2>
    <?php echo $mensaje; ?>

    <form method="post" action="AdicionarUsuario.php">
        <label for="nombre_usuario">Nombre Usuario:</label><br>
        <input type="text" name="nombre_usuario" required><br><br>

        <label for="contrasena">Contraseña:</label><br>
        <input type="password" name="contrasena" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label for="tipo_usuario">Tipo Usuario:</label><br>
        <select name="tipo_usuario" required>
            <option value="">Seleccione una opción</option>
            <option value="administrador">Administrador</option>
            <option value="lector">Lector</option>
            <option value="editor">Editor</option>
        </select><br><br>

        <input type="submit" value="Adicionar Usuario">
    </form>
    <br>
    <a href="MostrarUsuario.php">Ver lista de Usuarios</a>
</body>
</html>