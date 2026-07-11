<?php
session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['usuario']; 
    $password_ingresado = $_POST['password'];

    $sql = "SELECT id_usuario, username, password, id_rol, estado FROM usuarios WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario_db = $resultado->fetch_assoc();
        
        if ($usuario_db['estado'] !== 'Activo') {
            header("Location: ../index.html?error=inactivo");
            exit();
        }

        if (password_verify($password_ingresado, $usuario_db['password'])) {
            $_SESSION['id_usuario'] = $usuario_db['id_usuario'];
            $_SESSION['username'] = $usuario_db['username'];
            $_SESSION['id_rol'] = $usuario_db['id_rol'];
            
            header("Location: dashboard.php");
            exit();
        }
    }
    header("Location: ../index.html?error=credenciales");
    exit();
} else {
    header("Location: ../index.html");
    exit();
}
?>