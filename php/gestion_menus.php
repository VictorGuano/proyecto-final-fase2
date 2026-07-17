<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.html");
    exit();
}

// Consultamos los menús de la tabla gestionada ordenándolos por jerarquía (padres e hijos agrupados)
$sql = "SELECT * FROM menus ORDER BY CASE WHEN id_padre IS NULL THEN id_menu ELSE id_padre END ASC, id_padre IS NOT NULL ASC, id_menu ASC";
$resultado_menus = $conn->query($sql);

// Consultar los IDs de menús que tienen hijos
$sql_check_hijos = "SELECT DISTINCT id_padre FROM menus WHERE id_padre IS NOT NULL AND id_padre != 0";
$res_check = $conn->query($sql_check_hijos);
$padres_con_hijos = [];
if ($res_check) {
    while ($r = $res_check->fetch_assoc()) {
        $padres_con_hijos[] = $r['id_padre'];
    }
}

// Consultar las opciones de menú autorizadas para el sidebar según el rol de la sesión
$id_rol_session = $_SESSION['id_rol'];
$sql_sidebar = "SELECT om.nombre_opcion, om.ruta_enlace 
                FROM opciones_menu om 
                INNER JOIN permisos_por_rol ppr ON om.id_opcion = ppr.id_opcion 
                WHERE ppr.id_rol = ? AND om.estado = 'Activo' AND ppr.leer = 1 
                ORDER BY om.id_opcion ASC";
$stmt_sidebar = $conn->prepare($sql_sidebar);
$stmt_sidebar->bind_param("i", $id_rol_session);
$stmt_sidebar->execute();
$resultado_sidebar = $stmt_sidebar->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Menús</title>
    
    <link rel="stylesheet" href="../css/dashboard.css?v=<?php echo time(); ?>">
    <script src="../js/modo_oscuro.js?v=<?php echo time(); ?>" defer></script>
    <script src="../js/buscador.js?v=<?php echo time(); ?>" defer></script>
</head>
<body>
    
    <div class="dashboard-layout">
        <aside class="sidebar">
            <div class="logo-area">
                <h3>Hola, <?php echo htmlspecialchars($_SESSION['username']); ?></h3>
            </div>
            <ul class="nav-menu">
                <?php while($opcion = $resultado_sidebar->fetch_assoc()): 
                    // Mapear iconos para las opciones administrativas
                    $icono_class = 'fa-bars';
                    $nombre_lower = strtolower($opcion['nombre_opcion']);
                    if (strpos($nombre_lower, 'usuario') !== false) {
                        $icono_class = 'fa-users';
                    } elseif (strpos($nombre_lower, 'menú') !== false || strpos($nombre_lower, 'menu') !== false) {
                        $icono_class = 'fa-bars';
                    } elseif (strpos($nombre_lower, 'rol') !== false) {
                        $icono_class = 'fa-user-tag';
                    } elseif (strpos($nombre_lower, 'permiso') !== false || strpos($nombre_lower, 'seguridad') !== false) {
                        $icono_class = 'fa-shield-alt';
                    }
                ?>
                    <li>
                        <a href="<?php echo htmlspecialchars($opcion['ruta_enlace']); ?>">
                            <i class="fas <?php echo $icono_class; ?>"></i> 
                            <?php echo htmlspecialchars($opcion['nombre_opcion']); ?>
                        </a>
                    </li>
                <?php endwhile; ?>
                <li><a href="logout.php" class="btn-salir"><i class="fas fa-power-off"></i> Cerrar Sesión</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <header class="topbar" style="display: flex; justify-content: space-between; align-items: center;">
                <h2>Módulo: Gestión de Menús</h2>
                <button id="btn-modo-oscuro" class="btn-toggle"><i class="fas fa-moon"></i></button>
            </header>

            <section class="table-section" id="bloqueTablaMenus">
                <h3>Opciones de Menú Disponibles</h3>
                <div class="action-bar">
                    <button type="button" class="btn-nuevo" id="btn-nuevo">+ Nueva Opción</button>
                    <input type="text" id="buscador" placeholder="Buscar registros...">
                </div>
                
                <table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Icono</th>
            <th>Nombre de la Opción</th>
            <th>URL Destino</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
   <tbody>
     <?php while($opcion = $resultado_menus->fetch_assoc()): 
        $clase_hijo = !empty($opcion['id_padre']) ? 'menu-hijo' : '';
        $tiene_hijos = in_array($opcion['id_menu'], $padres_con_hijos) ? 1 : 0;
     ?>
     <tr class="<?php echo strtolower($opcion['estado']) . ' ' . $clase_hijo; ?>">
         
         <td><?php echo 'M' . str_pad($opcion['id_menu'], 3, "0", STR_PAD_LEFT); ?></td>
         
         <td><i class="fas <?php echo htmlspecialchars($opcion['icono'] ?? 'fa-bars'); ?> fa-lg" style="color: #1e3a8a;"></i></td>
         
         <?php if (!empty($opcion['id_padre'])): ?>
             <td style="padding-left: 30px; color: #555; font-style: italic;">↳ <?php echo htmlspecialchars($opcion['nombre_opcion']); ?></td>
         <?php else: ?>
             <td><?php echo htmlspecialchars($opcion['nombre_opcion']); ?></td>
         <?php endif; ?>
         <td><code><?php echo htmlspecialchars($opcion['url_destino']); ?></code></td>
         
         <td>
             <span class="badge <?php echo strtolower($opcion['estado']); ?>">
                 <?php echo $opcion['estado']; ?>
             </span>
         </td>
         
         <td class="acciones">
             <button type="button" class="btn-editar" style="background-color: transparent; border: 1px solid #f39c12; color: #f39c12; border-radius: 4px; padding: 5px 8px; cursor: pointer; margin-right: 5px;"
                 data-id="<?php echo $opcion['id_menu']; ?>" 
                 data-nombre="<?php echo $opcion['nombre_opcion']; ?>" 
                 data-url="<?php echo $opcion['url_destino']; ?>" 
                 data-icono="<?php echo $opcion['icono']; ?>" 
                 data-estado="<?php echo $opcion['estado']; ?>"
                 data-padre="<?php echo $opcion['id_padre']; ?>"
                 data-tiene-hijos="<?php echo $tiene_hijos; ?>">
                 <i class="fas fa-pencil-alt"></i>
             </button>

            <button type="button" class="btn-eliminar" style="background-color: transparent; border: 1px solid #e74c3c; color: #e74c3c; border-radius: 4px; padding: 5px 8px; cursor: pointer;"
                data-id="<?php echo $opcion['id_menu']; ?>">
                <i class="fas fa-trash-alt"></i>
            </button>
        </td>
    </tr>
    <?php endwhile; ?>
</tbody>
</table>
            </section>

            <section class="form-section" id="bloqueFormularioMenu" style="display: none;">
                <div class="action-bar">
                    <h3 id="tituloFormularioMenu">Crear Nueva Opción de Menú</h3>
                    <button type="button" class="btn-volver">← Volver a la tabla</button>
                </div>

                <form id="registroMenuForm" action="procesar_menu.php" method="POST">
    <input type="hidden" name="accion" id="accion" value="crear">
    <input type="hidden" name="id_menu_editar" id="id_menu_editar" value="">

    <div class="form-row">
        <div class="form-group">
            <label>Nombre de la Opción (Ej: Reportes)</label>
            <input type="text" name="nombre_opcion" id="nombre_opcion" required>
        </div>
        <div class="form-group">
            <label>URL Destino (Ej: reportes.php)</label>
            <input type="text" name="url_destino" id="url_destino" required>
        </div>
    </div>

    <div class="form-row">
       <div class="form-group">
        <label>Icono</label>
         <select name="icono" id="icono" required>
        <option value="fa-bars" data-icon="fa-bars"> ≡ Menú</option>
        <option value="fa-users" data-icon="fa-users"> 👥 Usuarios</option>
        <option value="fa-user-tag" data-icon="fa-user-tag"> 🏷️ Roles</option>
        <option value="fa-shield-alt" data-icon="fa-shield-alt"> 🛡️ Seguridad</option>
        <option value="fa-chart-line" data-icon="fa-chart-line"> 📈 Reportes</option>
          </select>
    </div>
        <div class="form-group">
            <label>Estado</label>
            <select name="estado" id="estado" required>
                <option value="Activo">Activo</option>
                <option value="Inactivo">Inactivo</option>
            </select>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Menú Padre</label>
            <select name="id_padre" id="id_padre">
                <option value="">Ninguno (Es Padre)</option>
                <?php
                // Consultar únicamente los menús padres activos para rellenar el select (evitar menús nieto)
                $sql_select_padres = "SELECT id_menu, nombre_opcion FROM menus WHERE (id_padre IS NULL OR id_padre = 0 OR id_padre = '') AND estado = 'Activo' ORDER BY nombre_opcion ASC";
                $res_select_padres = $conn->query($sql_select_padres);
                if ($res_select_padres) {
                    while($padre = $res_select_padres->fetch_assoc()) {
                        echo '<option value="' . $padre['id_menu'] . '">' . htmlspecialchars($padre['nombre_opcion']) . '</option>';
                    }
                }
                ?>
            </select>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-grabar">Guardar Menú</button>
        <button type="reset" class="btn-reiniciar">Limpiar</button>
    </div>
</form>
            </section>
        </main>
    </div>

    <script src="../js/menus.js?v=<?php echo time(); ?>" defer></script>
</body>
</html>