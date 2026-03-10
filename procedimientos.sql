--procedimientos almacenados para empleados 
---------------------------------------------------
---------------------------------------------------

-- 1. Insertar un nuevo empleado
CREATE PROCEDURE sp_InsertarEmpleado
    @nombre VARCHAR(50),
    @apellido_paterno VARCHAR(50),
    @apellido_materno VARCHAR(50),
    @fecha_nacimiento DATE,
    @telefono VARCHAR(20),
    @salario DECIMAL(10,2),
    @id_departamento INT
AS
BEGIN
    INSERT INTO empleados (nombre, apellido_paterno, apellido_materno, fecha_nacimiento, telefono, salario, id_departamento)
    VALUES (@nombre, @apellido_paterno, @apellido_materno, @fecha_nacimiento, @telefono, @salario, @id_departamento);
END;
GO

-- 2. Obtener todos los empleados
CREATE PROCEDURE sp_ObtenerEmpleados
AS
BEGIN
    SELECT * FROM empleados ORDER BY id_empleado ASC;
END;
GO

-- 3. Obtener un empleado por su ID
CREATE PROCEDURE sp_ObtenerEmpleadoPorId
    @id_empleado INT
AS
BEGIN
    SELECT * FROM empleados WHERE id_empleado = @id_empleado;
END;
GO

-- 4. Actualizar datos de un empleado
CREATE PROCEDURE sp_ActualizarEmpleado
    @id_empleado INT,
    @nombre VARCHAR(50),
    @apellido_paterno VARCHAR(50),
    @apellido_materno VARCHAR(50),
    @fecha_nacimiento DATE,
    @telefono VARCHAR(20),
    @salario DECIMAL(10,2),
    @id_departamento INT
AS
BEGIN
    UPDATE empleados
    SET nombre = @nombre,
        apellido_paterno = @apellido_paterno,
        apellido_materno = @apellido_materno,
        fecha_nacimiento = @fecha_nacimiento,
        telefono = @telefono,
        salario = @salario,
        id_departamento = @id_departamento
    WHERE id_empleado = @id_empleado;
END;
GO

-- 5. Eliminar un empleado
CREATE PROCEDURE sp_EliminarEmpleado
    @id_empleado INT
AS
BEGIN
    DELETE FROM empleados WHERE id_empleado = @id_empleado;
END;
GO

--procedimientos almacenados para usuarios
----------------------------------------------------------------------------
----------------------------------------------------------------------------

-- 1. Insertar un nuevo usuario
CREATE PROCEDURE sp_InsertarUsuario
    @nombre_usuario VARCHAR(50),
    @contrasena VARCHAR(255),
    @email VARCHAR(100),
    @tipo_usuario VARCHAR(50)
AS
BEGIN
    INSERT INTO usuarios (nombre_usuario, contraseña, email, tipo_usuario)
    VALUES (@nombre_usuario, @contrasena, @email, @tipo_usuario);
END;
GO

-- 2. Obtener todos los usuarios
CREATE PROCEDURE sp_ObtenerUsuarios
AS
BEGIN
    SELECT id_usuario, nombre_usuario, email, tipo_usuario, fecha_registro FROM usuarios;
END;
GO

-- 3. Obtener un usuario por ID
CREATE PROCEDURE sp_ObtenerUsuarioPorId
    @id_usuario INT
AS
BEGIN
    SELECT id_usuario, nombre_usuario, email, tipo_usuario FROM usuarios 
    WHERE id_usuario = @id_usuario;
END;
GO

-- 4. Validar usuario (Login)
CREATE PROCEDURE sp_ValidarUsuario
    @nombre_usuario VARCHAR(50),
    @contrasena VARCHAR(255)
AS
BEGIN
    SELECT id_usuario, nombre_usuario, email, tipo_usuario FROM usuarios 
    WHERE nombre_usuario = @nombre_usuario AND contraseña = @contrasena;
END;
GO

-- 5. Actualizar usuario
CREATE PROCEDURE sp_ActualizarUsuario
    @id_usuario INT,
    @nombre_usuario VARCHAR(50),
    @email VARCHAR(100),
    @tipo_usuario VARCHAR(50)
AS
BEGIN
    UPDATE usuarios
    SET nombre_usuario = @nombre_usuario,
        email = @email,
        tipo_usuario = @tipo_usuario
    WHERE id_usuario = @id_usuario;
END;
GO

-- 6. Eliminar usuario
CREATE PROCEDURE sp_EliminarUsuario
    @id_usuario INT
AS
BEGIN
    DELETE FROM usuarios WHERE id_usuario = @id_usuario;
END;
GO

-- 7. Obtener usuarios por tipo
CREATE PROCEDURE sp_ObtenerUsuariosPorTipo
    @tipo_usuario VARCHAR(50)
AS
BEGIN
    SELECT id_usuario, nombre_usuario, email, tipo_usuario, fecha_registro FROM usuarios
    WHERE tipo_usuario = @tipo_usuario;
END;
GO