<?php
session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1. Limpiamos la tabla completa (Borramos todos los permisos viejos)
    // Nota: Si tu sistema crece mucho, podrías borrar solo los de los roles afectados, pero para este proyecto TRUNCATE o DELETE FROM es perfecto.
    $conn->query("DELETE FROM permisos");

    // 2. Verificamos si se envió algún permiso marcado
    if (isset($_POST['permisos']) && is_array($_POST['permisos'])) {
        
        // Preparamos la consulta de inserción para que sea segura
        $sql = "INSERT INTO permisos (id_rol, id_menu) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);

        // Recorremos el array que nos envió el formulario
        // $id_rol es la llave, y $menus_asignados es el array de casillas marcadas para ese rol
        foreach ($_POST['permisos'] as $id_rol => $menus_asignados) {
            foreach ($menus_asignados as $id_menu) {
                $stmt->bind_param("ii", $id_rol, $id_menu);
                $stmt->execute();
            }
        }
    }

    // Regresamos a la matriz con los datos actualizados
    header("Location: matriz_permisos.php");
    exit();
}
?>