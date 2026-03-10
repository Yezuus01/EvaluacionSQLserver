<?php
// 1. Seguridad: Verificar que el usuario esté logueado
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema UDES</title>
   <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Sistema UDES</h2>
            <p>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?></p>
        </div>
        <nav>
            <ul class="sidebar-nav">
                <li><a href="index.php" class="active"><i class="fas fa-home"></i> Inicio</a></li>
                <li class="nav-section"><span class="nav-section-title">Gestión de Empleados</span></li>
                <li><a href="MostrarEmpleados.php"><i class="fas fa-list"></i> Ver Empleados</a></li>
              
                <li class="nav-section"><span class="nav-section-title">Gestión de Usuarios</span></li>
                <li><a href="MostrarUsuario.php"><i class="fas fa-users"></i> Ver Usuarios</a></li>
            </ul>
        </nav>
        <a href="login.php?logout=1" class="boton_salir"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
    </div>

    <div class="main-content">
        <header class="header">
            <h1>Panel de Control</h1>
            <div class="header-info">
                <p>Usuario: <strong><?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?></strong></p>
            </div>
        </header>

        <div class="stats-container">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3>Total Empleados</h3>
                <p>0</p>
            </div>
        </div>

        <h2 class="cards-title">Acciones Rápidas</h2>
        <div class="cards-container">
            <a href="AdicionarEmpleados.php" class="card">
                <div class="card-icon"><i class="fas fa-user-plus"></i></div>
                <div class="card-title">Adicionar Empleado</div>
                <div class="card-description">Registrar nuevo personal en la base de datos.</div>
            </a>
            <a href="MostrarEmpleados.php" class="card">
                <div class="card-icon"><i class="fas fa-users"></i></div>
                <div class="card-title">Ver Empleados</div>
                <div class="card-description">Visualiza la lista de personal existente.</div>
            </a>
            <a href="EliminarEmpleados.php" class="card">
                <div class="card-icon"><i class="fas fa-trash-alt"></i></div>
                <div class="card-title">Eliminar Empleado</div>
                <div class="card-description">Eliminar personal en la base de datos.</div>
            </a>
            <a href="ModificarEmpleados.php" class="card">
                <div class="card-icon"><i class="fas fa-edit"></i></div>
                <div class="card-title">Modificar Empleado</div>
                <div class="card-description">Actualizar información de personal existente.</div>
            </a>
            <a href="AdicionarUsuario.php" class="card">
                <div class="card-icon"><i class="fas fa-user-plus"></i></div>
                <div class="card-title">Adicionar Usuario</div>
                <div class="card-description">Registrar nuevo usuario en la base de datos.</div>
            </a>
            <a href="MostrarUsuario.php" class="card">
                <div class="card-icon"><i class="fas fa-users"></i></div>
                <div class="card-title">Ver Usuarios</div>
                <div class="card-description">Visualiza la lista de usuarios existentes.</div>
            </a>
            <a href="EliminarUsuario.php" class="card">
                <div class="card-icon"><i class="fas fa-trash-alt"></i></div>
                <div class="card-title">Eliminar Usuario</div>
                <div class="card-description">Eliminar usuario de la base de datos.</div>
            </a>
            <a href="ModificarUsuario.php" class="card">
                <div class="card-icon"><i class="fas fa-edit"></i></div>
                <div class="card-title">Modificar Usuario</div>
                <div class="card-description">Actualizar información de usuario existente.</div>
            </a>
        </div>

        <footer class="footer">
            <p>Sistema de Gestión UDES © 2026</p>
        </footer>
    </div>

</body>
</html>