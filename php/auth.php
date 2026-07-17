<?php
session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Validar el token de Google reCAPTCHA
    $recaptcha_response = isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : '';
    
    if (empty($recaptcha_response)) {
        header("Location: ../index.html?error=recaptcha");
        exit();
    }

    $secret_key = '6Lf3XE4tAAAAAITpjKqg3CdyZlnmIn3wNVBRy2WE';
    
    // Iniciar cURL para consultar la API de Google reCAPTCHA
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'secret'   => $secret_key,
        'response' => $recaptcha_response,
        'remoteip' => $_SERVER['REMOTE_ADDR']
    ]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    // IMPORTANTE: Desactivar verificación de certificados SSL para desarrollo local en AppServ
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    $result = curl_exec($ch);
    
    if (curl_errno($ch)) {
        curl_close($ch);
        header("Location: ../index.html?error=recaptcha_error");
        exit();
    }
    
    curl_close($ch);
    
    $response_keys = json_decode($result, true);
    if (empty($response_keys['success'])) {
        header("Location: ../index.html?error=recaptcha_error");
        exit();
    }

    // 2. Proceder con el usuario y contraseña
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