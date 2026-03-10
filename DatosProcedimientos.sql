--tabla empleados

CREATE TABLE empleados (
    id_empleado INT IDENTITY(1,1) PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellido_paterno VARCHAR(50) NOT NULL,
    apellido_materno VARCHAR(50) NOT NULL,
    fecha_nacimiento DATE,
    telefono VARCHAR(20),
    salario DECIMAL(10, 2), 
    id_departamento INT NOT NULL
);

--tabla usuarios

CREATE TABLE usuarios (
    id_usuario INT IDENTITY(1,1) PRIMARY KEY,
    nombre_usuario VARCHAR(50) NOT NULL UNIQUE, 
    contraseña VARCHAR(255) NOT NULL,           
    email VARCHAR(100) NOT NULL UNIQUE,
    tipo_usuario VARCHAR(20) CHECK (tipo_usuario IN ('administrador', 'lector', 'editor')), 
    fecha_registro DATETIME DEFAULT GETDATE()
);

--insertar 20 empleados

INSERT INTO empleados (nombre, apellido_paterno, apellido_materno, fecha_nacimiento, telefono, salario, id_departamento)
VALUES 
('Ricardo', 'Gomez', 'Perez', '1985-05-12', '71234567', 4500.00, 1),
('Sofia', 'Mendoza', 'Luna', '1992-08-20', '72345678', 6200.00, 2),
('Luis', 'Pinto', 'Rojas', '1988-11-05', '73456789', 3800.00, 3),
('Valeria', 'Soliz', 'Vaca', '1995-02-14', '74567890', 5000.00, 4),
('Andres', 'Castro', 'Peña', '1990-06-30', '75678901', 7500.00, 2),
('Lucia', 'Vargas', 'Torres', '1987-01-25', '76789012', 4200.00, 1),
('Fernando', 'Ramos', 'Flores', '1993-04-18', '77890123', 5800.00, 2),
('Claudia', 'Morales', 'Zarate', '1991-09-09', '78901234', 3900.00, 3),
('Jorge', 'Suarez', 'Rivera', '1984-12-12', '79012345', 8500.00, 2),
('Mariana', 'Choque', 'Quispe', '1996-07-22', '70123456', 4100.00, 4),
('Roberto', 'Copa', 'Mamani', '1989-10-15', '61234567', 4600.00, 1),
('Elena', 'Blanco', 'Campero', '1994-03-05', '62345678', 6000.00, 2),
('Hugo', 'Ortiz', 'Guzman', '1986-08-28', '63456789', 3700.00, 3),
('Paola', 'Arias', 'Daza', '1997-11-20', '64567890', 4900.00, 4),
('Gabriel', 'Salinas', 'Oporto', '1990-05-05', '65678901', 7200.00, 2),
('Beatriz', 'Mercado', 'Roca', '1988-02-28', '66789012', 4300.00, 1),
('Oscar', 'Teran', 'Prado', '1992-12-01', '67890123', 5900.00, 2),
('Natalia', 'Eguez', 'Sosa', '1991-06-14', '68901234', 4000.00, 3),
('Mario', 'Villegas', 'Sandoval', '1985-04-10', '69012345', 8000.00, 2),
('Isabel', 'Ticona', 'Beltran', '1998-01-19', '60123456', 4200.00, 4);

--insertar 5 usuarios

INSERT INTO usuarios (nombre_usuario, contraseña, email, tipo_usuario)
VALUES 
('admin_general', 'admin123', 'admin@empresa.com', 'administrador'),
('lector_juan', 'lector2026', 'juan@correo.com', 'lector'),
('editor_maria', 'edit789', 'maria@marketing.com', 'editor'),
('carlos_adm', 'carlos456', 'carlos@tecnologia.com', 'administrador'),
('ana_lectora', 'ana_pass', 'ana@ventas.com', 'lector');