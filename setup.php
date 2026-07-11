<?php
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Credenciales de acceso a tu AppServ (MySQL)
    $db_host = "localhost";
    $db_user = "root";
    $db_pass = "root12345"; // Cambia esto si tu clave de MySQL es diferente

    // 2. Recibir los datos del formulario para el primer Admin
    $admin_user = trim($_POST['username']);
    $admin_pass = trim($_POST['password']);

    // Validar que no vengan vacíos
    if(empty($admin_user) || empty($admin_pass)){
        $mensaje = "<div class='alert error'>Por favor llena ambos campos.</div>";
    } else {
        // 3. Encriptar la contraseña cumpliendo el requerimiento RF-05
        $hashed_pass = password_hash($admin_pass, PASSWORD_BCRYPT);

        // 4. Conectar al servidor MySQL (sin seleccionar base de datos aún)
        $conn = new mysqli($db_host, $db_user, $db_pass);

        if ($conn->connect_error) {
            $mensaje = "<div class='alert error'>Error de conexión a MySQL: " . $conn->connect_error . "</div>";
        } else {
            // 5. Crear la Base de Datos 'proyecto' si no existe
            $conn->query("CREATE DATABASE IF NOT EXISTS proyecto");
            $conn->select_db("proyecto"); // Seleccionamos la BD recién creada

            // 6. Crear Tabla Roles
            $tabla_roles = "CREATE TABLE IF NOT EXISTS roles (
                id_rol INT AUTO_INCREMENT PRIMARY KEY,
                nombre_rol VARCHAR(50) NOT NULL UNIQUE,
                estado VARCHAR(15) DEFAULT 'Activo'
            )";
            $conn->query($tabla_roles);

            // 7. Crear Tabla Usuarios
            $tabla_usuarios = "CREATE TABLE IF NOT EXISTS usuarios (
                id_usuario INT AUTO_INCREMENT PRIMARY KEY,
                apellido VARCHAR(100) NOT NULL,
                cedula VARCHAR(10) NOT NULL UNIQUE,
                email VARCHAR(150) NOT NULL UNIQUE,
                username VARCHAR(50) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                id_rol INT,
                estado VARCHAR(15) DEFAULT 'Activo',
                FOREIGN KEY (id_rol) REFERENCES roles(id_rol)
            )";
            $conn->query($tabla_usuarios);

            // 8. Insertar el rol de "Administrador" (ID 1)
            $conn->query("INSERT IGNORE INTO roles (id_rol, nombre_rol) VALUES (1, 'Administrador')");

            // 9. Insertar el Primer Usuario Administrador
            // Se usan datos genéricos para los demás campos obligatorios por ser la instalación
            $sql_insert = "INSERT IGNORE INTO usuarios (apellido, cedula, email, username, password, id_rol) 
                           VALUES ('Administrador Inicial', '9999999999', 'admin@sistema.local', '$admin_user', '$hashed_pass', 1)";
            
            if ($conn->query($sql_insert) === TRUE) {
                $mensaje = "<div class='alert success'>¡Instalación exitosa! Base de datos y superusuario creados. 
                <br><br> <a href='index.html'>Ir al Login</a></div>";
            } else {
                $mensaje = "<div class='alert error'>Error al crear el usuario. Es posible que ya exista.</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalación del Sistema</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #2c3e50; color: white; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .setup-container { background-color: #ffffff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); width: 100%; max-width: 450px; color: #333; }
        .setup-container h2 { text-align: center; color: #1e3a8a; margin-bottom: 10px; }
        .setup-container p { text-align: center; font-size: 14px; margin-bottom: 25px; color: #7f8c8d; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-instalar { width: 100%; padding: 12px; background-color: #27ae60; color: white; border: none; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .btn-instalar:hover { background-color: #2ecc71; }
        .alert { padding: 15px; border-radius: 4px; margin-bottom: 20px; text-align: center; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        a { color: #1e3a8a; font-weight: bold; text-decoration: none; }
    </style>
</head>
<body>

    <div class="setup-container">
        <h2>Configuración Inicial</h2>
        <p>Crea el usuario y contraseña del Superadministrador</p>
        
        <?= $mensaje; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Usuario Admin:</label>
                <input type="text" name="username" placeholder="Ej: admin" required>
            </div>
            <div class="form-group">
                <label>Contraseña:</label>
                <input type="password" name="password" placeholder="Tu contraseña maestra" required>
            </div>
            <button type="submit" class="btn-instalar">Crear Base de Datos e Instalar</button>
        </form>
    </div>

</body>
</html>