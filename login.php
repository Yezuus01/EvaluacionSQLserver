<?php
// 1. Iniciar sesión y conectar
session_start();
require_once 'conexion.php'; 

$mensaje_error = "";

// 2. Procesar el acceso si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acceder'])) {
    $nombre = $_POST['nombre_usuario'] ?? '';
    $pass = $_POST['contrasena'] ?? '';

    try {
        // Llamada al procedimiento almacenado para validar
        $stmt = $conn->prepare("{CALL sp_ValidarUsuario(?, ?)}");
        $stmt->execute([$nombre, $pass]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario) {
            // Guardar datos en la sesión
            $_SESSION['usuario_id'] = $usuario['id_usuario'];
            $_SESSION['nombre_usuario'] = $usuario['nombre_usuario'];
            $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];
            
            // Redirigir al dashboard
            header("Location: index.php");
            exit;
        } else {
            $mensaje_error = "Usuario o contraseña incorrectos.";
        }
    } catch (PDOException $e) {
        $mensaje_error = "Error de conexión: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        .contenedor_login {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        h1 { text-align: center; color: #333; margin-bottom: 25px; }
        .grupo_formulario { margin-bottom: 15px; }
        input {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #764ba2;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
            transition: background 0.3s;
        }
        button:hover { background: #667eea; }
        .error { color: #d32f2f; text-align: center; font-size: 14px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="contenedor_login">
        <h1>Acceso al Sistema</h1>
        
        <?php if ($mensaje_error): ?>
            <p class="error"><?php echo htmlspecialchars($mensaje_error); ?></p>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="grupo_formulario">
                <input type="text" name="nombre_usuario" placeholder="Usuario" required autofocus>
            </div>
            <div class="grupo_formulario">
                <input type="password" name="contrasena" placeholder="Contraseña" required>
            </div>
            <button type="submit" name="acceder">Acceder</button>
        </form>
    </div>
</body>
</html>