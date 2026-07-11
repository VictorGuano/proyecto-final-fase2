<?php
// conexion.php
$host = "localhost";
$user = "root";
$pass = "root12345"; 
$db = "proyecto";

// Crear la conexión
$conn = new mysqli($host, $user, $pass, $db);

// Verificar la conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
// Establecer el conjunto de caracteres a UTF-8
$conn->set_charset("utf8mb4");
?>