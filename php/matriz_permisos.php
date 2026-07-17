<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.html");
    exit();
}

// 1. Obtener todos los roles activos (Columnas)
$sql_roles = "SELECT id_rol, nombre_rol FROM roles WHERE estado = 'Activo' ORDER BY id_rol";
$resultado_roles = $conn->query($sql_roles);
$roles = [];
while ($row = $resultado_roles->fetch_assoc()) {
    $roles[] = $row;
}

// 2. Obtener todos los menús de la tabla (Filas), ordenados por jerarquía
$sql_menus = "SELECT id_menu, nombre_opcion, id_padre, url_destino FROM menus ORDER BY CASE WHEN id_padre IS NULL THEN id_menu ELSE id_padre END ASC, id_padre IS NOT NULL ASC, id_menu ASC";
$resultado_menus = $conn->query($sql_menus);
$menus = [];
while ($row = $resultado_menus->fetch_assoc()) {
    $menus[] = $row;
}

// 3. Obtener los permisos actuales marcados en la base de datos
$sql_permisos = "SELECT id_rol, id_menu FROM permisos";
$resultado_permisos = $conn->query($sql_permisos);
$permisos_actuales = [];
while ($row = $resultado_permisos->fetch_assoc()) {
    // Creamos un array bidimensional para buscar rápido: $permisos_actuales[id_rol][id_menu] = true
    $permisos_actuales[$row['id_rol']][$row['id_menu']] = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <title>Matriz de Permisos</title>
    <link rel="stylesheet" href="../css/dashboard.css?v=<?php echo time(); ?>">
    <style>
        /* Un poco de CSS extra solo para centrar los checkboxes en la tabla */
        .checkbox-cell { text-align: center; }
        .checkbox-cell input[type="checkbox"] { transform: scale(1.3); cursor: pointer; }
    </style>
</head>

<body>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <div class="dashboard-layout">
        <aside class="sidebar">
            <div class="logo-area">
                <h3>Hola, <?php echo htmlspecialchars($_SESSION['username']); ?></h3>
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
            <header class="topbar" style="display: flex; justify-content: space-between; align-items: center;">
                <h2>Módulo: Matriz de Permisos</h2>
                <button id="btn-modo-oscuro" class="btn-toggle"><i class="fas fa-moon"></i></button>
            </header>

            <section class="table-section">
                <div class="action-bar">
                    <h3>Asignación de Accesos por Rol</h3>
                </div>
                
                <form action="procesar_permisos.php" method="POST">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Menú / Opción</th>
                                <?php foreach ($roles as $rol): ?>
                                    <th style="text-align: center;"><?php echo htmlspecialchars($rol['nombre_rol']); ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($menus) > 0): ?>
                                <?php foreach ($menus as $menu): ?>
                                <tr>
                                    <?php if (!empty($menu['id_padre'])): ?>
                                        <td style="padding-left: 30px; color: #555; font-style: italic;">↳ <?php echo htmlspecialchars($menu['nombre_opcion']); ?></td>
                                    <?php else: ?>
                                        <td><?php echo htmlspecialchars($menu['nombre_opcion']); ?></td>
                                    <?php endif; ?>
                                    
                                    <?php foreach ($roles as $rol): ?>
                                        <?php 
                                        // Verificamos si este rol tiene este menú asignado en la BD
                                        $checked = isset($permisos_actuales[$rol['id_rol']][$menu['id_menu']]) ? 'checked' : ''; 
                                        ?>
                                        <td class="checkbox-cell">
                                            <input type="checkbox" name="permisos[<?php echo $rol['id_rol']; ?>][]" value="<?php echo $menu['id_menu']; ?>" <?php echo $checked; ?>>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="<?php echo count($roles) + 1; ?>" style="text-align: center;">No hay menús registrados para asignar.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    
                    <div class="form-actions" style="margin-top: 20px;">
                        <button type="submit" class="btn-grabar">Guardar Matriz</button>
                    </div>
                </form>
            </section>
            <section class="table-section preview-container" style="margin-top: 30px; margin-bottom: 50px; min-height: 350px; padding-bottom: 30px;">
                <style>
                    .preview-container { margin-top: 40px; padding-top: 20px; }
                    .preview-navbar { list-style: none; padding: 0; margin: 0; background-color: #f8f9fa; display: flex; border: 1px solid #ddd; border-radius: 5px; }
                    .preview-navbar > li { position: relative; }
                    .preview-navbar > li > a { display: block; padding: 15px 20px; text-decoration: none; color: #1a432b; font-weight: bold; }
                    .preview-navbar > li:hover > a { background-color: #e9ecef; }
                    .preview-dropdown { display: none; position: absolute; top: 100%; left: 0; background-color: #212529; min-width: 220px; list-style: none; padding: 0; margin: 0; box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2); z-index: 1000; }
                    .preview-navbar > li:hover .preview-dropdown { display: block; }
                    .preview-dropdown li a { color: white; padding: 12px 16px; text-decoration: none; display: block; font-size: 14px; border-bottom: 1px solid #343a40; }
                    .preview-dropdown li a:hover { background-color: #495057; border-left: 4px solid #f39c12; }
                </style>

                <h3 style="margin-bottom: 15px; color: #555;">Vista Previa de Menús por Rol</h3>
                
                <ul class="preview-navbar">
                    <?php foreach ($roles as $rol): ?>
                        <li>
                            <a href="javascript:void(0)"><?php echo htmlspecialchars($rol['nombre_rol']); ?> ▼</a>
                            
                            <ul class="preview-dropdown">
                                <?php
                                $tiene_menus = false;
                                $menus_rol = [];
                                foreach ($menus as $menu) {
                                    if (isset($permisos_actuales[$rol['id_rol']][$menu['id_menu']])) {
                                        $menus_rol[$menu['id_menu']] = [
                                            'id_menu' => $menu['id_menu'],
                                            'nombre_opcion' => $menu['nombre_opcion'],
                                            'id_padre' => $menu['id_padre'],
                                            'url_destino' => $menu['url_destino'],
                                            'hijos' => []
                                        ];
                                        $tiene_menus = true;
                                    }
                                }

                                if ($tiene_menus) {
                                    $arbol_menus = [];
                                    foreach ($menus_rol as $id => &$m) {
                                        $padre_id = $m['id_padre'];
                                        if ($padre_id && isset($menus_rol[$padre_id])) {
                                            $menus_rol[$padre_id]['hijos'][] = &$m;
                                        } else {
                                            $arbol_menus[] = &$m;
                                        }
                                    }
                                    unset($m);

                                    foreach ($arbol_menus as $m) {
                                        $href_padre = ($m['url_destino'] !== '#') ? htmlspecialchars($m['url_destino']) : 'javascript:void(0)';
                                        $target_padre = ($m['url_destino'] !== '#') ? ' target="_blank"' : '';
                                        echo '<li><a href="' . $href_padre . '"' . $target_padre . ' style="font-weight: bold; border-left: 3px solid #1a432b;">' . htmlspecialchars($m['nombre_opcion']) . '</a></li>';
                                        foreach ($m['hijos'] as $hijo) {
                                            echo '<li><a href="' . htmlspecialchars($hijo['url_destino']) . '" target="_blank" style="margin-left: 20px; border-left: 2px solid #f39c12; font-size: 0.9em; padding-left: 10px; color: #ccc;">' . htmlspecialchars($hijo['nombre_opcion']) . '</a></li>';
                                        }
                                    }
                                } else {
                                    echo '<li><a href="javascript:void(0)" style="color: #888; font-style: italic;">Sin accesos asignados</a></li>';
                                }
                                ?>
                            </ul>
                            
                        </li>
                    
                    <?php endforeach; ?>
                </ul>
            </section>
            


        </main>
    </div>
    <script src="../js/modo_oscuro.js?v=<?php echo time(); ?>" defer></script>
</body>
</html>