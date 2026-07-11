<?php
session_start();
require 'conexion.php';

// Redirección de seguridad
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && !isset($_GET['accion'])) {
    header("Location: dashboard.php");
    exit();
}

function validarCedulaEcuatoriana($cedula) {
    if (strlen($cedula) != 10 || !ctype_digit($cedula)) return false;
    $provincia = intval(substr($cedula, 0, 2));
    if ($provincia < 1 || ($provincia > 24 && $provincia != 30)) return false;
    $tercerDigito = intval(substr($cedula, 2, 1));
    if ($tercerDigito >= 6) return false;

    $suma = 0;
    for ($i = 0; $i < 9; $i++) {
        $digito = intval($cedula[$i]);
        if ($i % 2 == 0) {
            $digito *= 2;
            if ($digito > 9) $digito -= 9;
        }
        $suma += $digito;
    }
    $decenaSuperior = ceil($suma / 10) * 10;
    $digitoVerificador = $decenaSuperior - $suma;
    if ($digitoVerificador == 10) $digitoVerificador = 0;
    return $digitoVerificador == intval($cedula[9]);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion'];
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $cedula = trim($_POST['cedula']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username_nuevo']);
    $id_rol = intval($_POST['id_rol']);
    $estado = $_POST['estado'];
    $id_usuario = isset($_POST['id_usuario_editar']) ? intval($_POST['id_usuario_editar']) : 0;

    // Validaciones
    if (empty($nombre) || empty($apellido) || empty($cedula) || empty($email) || empty($username)) {
        header("Location: dashboard.php?error=campos_vacios");
        exit();
    }
    if (!validarCedulaEcuatoriana($cedula)) {
        header("Location: dashboard.php?error=cedula_invalida");
        exit();
    }

    // Validaciones de Duplicados
    $sql_check = "SELECT id_usuario, username, cedula, email FROM usuarios WHERE (username = ? OR cedula = ? OR email = ?) AND id_usuario != ?";
    $stmt = $conn->prepare($sql_check);
    $stmt->bind_param("sssi", $username, $cedula, $email, $id_usuario);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        if ($row['username'] == $username) { header("Location: dashboard.php?error=username_duplicado"); exit(); }
        if ($row['cedula'] == $cedula) { header("Location: dashboard.php?error=cedula_duplicada"); exit(); }
        if ($row['email'] == $email) { header("Location: dashboard.php?error=email_duplicado"); exit(); }
    }

    if ($accion == 'crear') {
        $password = password_hash($_POST['password_nuevo'], PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nombre, apellido, cedula, email, username, password, id_rol, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssis", $nombre, $apellido, $cedula, $email, $username, $password, $id_rol, $estado);
    } else {
        if (!empty($_POST['password_nuevo'])) {
            $password = password_hash($_POST['password_nuevo'], PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET nombre=?, apellido=?, cedula=?, email=?, username=?, password=?, id_rol=?, estado=? WHERE id_usuario=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssisi", $nombre, $apellido, $cedula, $email, $username, $password, $id_rol, $estado, $id_usuario);
        } else {
            $sql = "UPDATE usuarios SET nombre=?, apellido=?, cedula=?, email=?, username=?, id_rol=?, estado=? WHERE id_usuario=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssisi", $nombre, $apellido, $cedula, $email, $username, $id_rol, $estado, $id_usuario);
        }
    }
    $stmt->execute();
    header("Location: dashboard.php?mensaje=exito");
    exit();
}
?>