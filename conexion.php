<?php
// Configuración de los parámetros de conexión
$serverName = "(local)\SQLEXPRESS"; 
$database = "ProcAlmacSQL";    
$uid = "";                          
$pwd = ""; 

try {
    // Establecer la conexión mediante PDO con el driver de SQL Server
    $conn = new PDO("sqlsrv:server=$serverName;Database=$database", $uid, $pwd);
    
    // Configurar el manejo de errores para que lance excepciones
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Opcional: Mensaje de éxito (solo para pruebas)
    // echo "Conexión exitosa a la base de datos: " . $database;

} catch (PDOException $e) {
    // En caso de error, mostrar el mensaje técnico
    die("Error crítico de conexión: " . $e->getMessage());
}
?>