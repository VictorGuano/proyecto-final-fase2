<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['temp_id_usuario'])) { header("Location: ../index.html"); exit(); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo_ingresado = $_POST['codigo'];
    $id_usuario = $_SESSION['temp_id_usuario'];

    $stmt = $conn->prepare("SELECT id_usuario, username, id_rol, otp_codigo, otp_expiracion FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $usuario = $stmt->get_result()->fetch_assoc();

    if ($usuario['otp_codigo'] == $codigo_ingresado && strtotime($usuario['otp_expiracion']) > time()) {
        // CÓDIGO CORRECTO: Iniciamos sesión real
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['username'] = $usuario['username'];
        $_SESSION['id_rol'] = $usuario['id_rol'];
        
        // Limpiar OTP
        $conn->query("UPDATE usuarios SET otp_codigo = NULL, otp_expiracion = NULL WHERE id_usuario = $id_usuario");
        
        header("Location: dashboard.php");
    } else {
        $error = "Código inválido o expirado.";
    }
}
?>
<form method="POST">
    <input type="text" name="codigo" placeholder="Ingresa código 6 dígitos" required>
    <button type="submit">Verificar</button>
    <?php if(isset($error)) echo $error; ?>
</form>