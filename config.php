<?php
// Configuración de la base de datos para XAMPP
$servername = "localhost";
$username = "root";  // Usuario por defecto de XAMPP
$password = "";      // Contraseña por defecto de XAMPP (vacía)
$dbname = "real_madrid_db";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>