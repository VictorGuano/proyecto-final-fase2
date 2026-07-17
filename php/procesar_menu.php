<?php
session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion'];
    $nombre = trim($_POST['nombre_opcion']);
    $url = trim($_POST['url_destino']);
    $icono = trim($_POST['icono']);
    $estado = $_POST['estado'];
    
    // Capturar id_padre y guardarlo como NULL si se selecciona "Ninguno"
    $id_padre = !empty($_POST['id_padre']) ? intval($_POST['id_padre']) : null;

    if ($accion == 'crear') {
        $sql = "INSERT INTO menus (nombre_opcion, url_destino, icono, estado, id_padre) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nombre, $url, $icono, $estado, $id_padre);
    } elseif ($accion == 'editar') {
        $id = intval($_POST['id_menu_editar']);
        $sql = "UPDATE menus SET nombre_opcion=?, url_destino=?, icono=?, estado=?, id_padre=? WHERE id_menu=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssii", $nombre, $url, $icono, $estado, $id_padre, $id);
    }
    $stmt->execute();

    // Tarea 2: Creación de Páginas Dinámicas Temporales
    if ($url !== '#' && !empty($url)) {
        // Obtenemos solo el nombre del archivo
        $archivo_nombre = basename($url);
        // Construimos la ruta física (en la misma carpeta php/)
        $ruta_archivo = __DIR__ . '/' . $archivo_nombre;
        
        if (!file_exists($ruta_archivo)) {
            // Contenido de la plantilla HTML mínima con sidebar y topbar
            $contenido = '<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . htmlspecialchars($nombre) . '</title>
    <link rel="stylesheet" href="../css/dashboard.css?v=2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-layout">
        <aside class="sidebar">
            <div class="logo-area">
                <h3>Hola</h3>
            </div>
            <ul class="nav-menu">
                <li><a href="dashboard.php"><i class="fas fa-users"></i> Gestión de Usuarios</a></li>
                <li><a href="gestion_menus.php"><i class="fas fa-bars"></i> Gestión de Menús</a></li>
                <li><a href="gestion_roles.php"><i class="fas fa-user-tag"></i> Gestión de Roles</a></li>
                <li><a href="matriz_permisos.php"><i class="fas fa-shield-alt"></i> Matriz de Permisos</a></li>
                <li><a href="logout.php" class="btn-salir"><i class="fas fa-power-off"></i> Cerrar Sesión</a></li>
            </ul>
        </aside>
        
        <main class="main-content">
            <header class="topbar">
                <h2>Módulo: ' . htmlspecialchars($nombre) . '</h2>
            </header>
            <section class="table-section">
                <div style="padding: 40px; text-align: center; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                    <i class="fas ' . htmlspecialchars($icono ?? 'fa-file') . ' fa-4x" style="color: #1e3a8a; margin-bottom: 20px;"></i>
                    <h1 style="color: #2c3e50; margin-bottom: 10px;">Esta es la página de: ' . htmlspecialchars($nombre) . '</h1>
                    <p style="color: #7f8c8d; font-size: 16px;">El archivo se ha creado automáticamente como plantilla temporal.</p>
                    <br><br>
                    <a href="gestion_menus.php" class="btn-volver" style="text-decoration: none; display: inline-block; padding: 10px 20px; background-color: #1e3a8a; color: white; border-radius: 4px; font-weight: bold;">← Volver al Sistema</a>
                </div>
            </section>
        </main>
    </div>
</body>
</html>';
            file_put_contents($ruta_archivo, $contenido);
        }
    }

    header("Location: gestion_menus.php?mensaje=exito");
    exit();
}

if (isset($_GET['accion']) && $_GET['accion'] == 'borrar' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "UPDATE menus SET estado='Inactivo' WHERE id_menu=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: gestion_menus.php?mensaje=borrado");
    exit();
}
?>