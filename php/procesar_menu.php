<?php
session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion'];
    $nombre = trim($_POST['nombre_opcion']);
    $url = trim($_POST['url_destino']);
    $icono = trim($_POST['icono']);
    $estado = $_POST['estado'];

    if ($accion == 'crear') {
        $sql = "INSERT INTO menus (nombre_opcion, url_destino, icono, estado) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $nombre, $url, $icono, $estado);
    } elseif ($accion == 'editar') {
        $id = intval($_POST['id_menu_editar']);
        // CORRECCIÓN: Ahora actualizamos icono y estado también
        $sql = "UPDATE menus SET nombre_opcion=?, url_destino=?, icono=?, estado=? WHERE id_menu=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nombre, $url, $icono, $estado, $id);
    }
    $stmt->execute();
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