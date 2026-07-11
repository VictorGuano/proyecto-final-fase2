<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion'];
    
    $nombre_rol = trim($_POST['nombre_rol']);
    $descripcion = trim($_POST['descripcion']);
    $estado = $_POST['estado'];

    if ($accion == 'crear') {
        $sql = "INSERT INTO roles (nombre_rol, descripcion, estado) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nombre_rol, $descripcion, $estado);
        
        // Ejecutamos y verificamos si hubo error
        if ($stmt->execute()) {
            header("Location: gestion_roles.php");
        } else {
            // El error 1062 en MySQL significa "Entrada Duplicada" (UNIQUE constraint)
            if ($conn->errno == 1062) {
                echo "<script>alert('ERROR: El nombre del rol ($nombre_rol) ya existe en el sistema, posiblemente como Inactivo. Usa otro nombre o edita el existente.'); window.location.href='gestion_roles.php';</script>";
            } else {
                echo "<script>alert('Error de base de datos: " . $conn->error . "'); window.location.href='gestion_roles.php';</script>";
            }
        }
        exit();

    } elseif ($accion == 'editar') {
        $id = intval($_POST['id_rol_editar']);
        
        if ($id == 1) {
            $sql = "UPDATE roles SET descripcion=? WHERE id_rol=1";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $descripcion);
        } else {
            $sql = "UPDATE roles SET nombre_rol=?, descripcion=?, estado=? WHERE id_rol=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $nombre_rol, $descripcion, $estado, $id);
        }
        
        // Ejecutamos y verificamos si hubo error en la edición
        if ($stmt->execute()) {
            header("Location: gestion_roles.php");
        } else {
            if ($conn->errno == 1062) {
                echo "<script>alert('ERROR: No puedes cambiar el nombre a ($nombre_rol) porque ya le pertenece a otro rol.'); window.location.href='gestion_roles.php';</script>";
            } else {
                echo "<script>alert('Error al editar: " . $conn->error . "'); window.location.href='gestion_roles.php';</script>";
            }
        }
        exit();
    }
}

// Lógica de borrado lógico
if (isset($_GET['accion']) && $_GET['accion'] == 'borrar' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    if ($id != 1) {
        $sql = "UPDATE roles SET estado='Inactivo' WHERE id_rol=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if(!$stmt->execute()){
             echo "<script>alert('Error al borrar: " . $conn->error . "'); window.location.href='gestion_roles.php';</script>";
             exit();
        }
    }
    
    header("Location: gestion_roles.php");
    exit();
}
?>