<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.html");
    exit();
}

// Consultamos los menús activos

$sql = "SELECT * FROM menus ORDER BY estado DESC, id_menu ASC";
$resultado_menus = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Menús</title>
    
    <link rel="stylesheet" href="../css/dashboard.css?v=2">
</head>
<body>
    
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
            <header class="topbar">
                <h2>Módulo: Gestión de Menús</h2>
            </header>

            <section class="table-section" id="bloqueTablaMenus">
                <div class="action-bar">
                    <h3>Opciones de Menú Disponibles</h3><br><br>
                    <button class="btn-nuevo" onclick="mostrarFormularioMenu()">+ Nueva Opción</button>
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
    <?php while($fila = $resultado_menus->fetch_assoc()): ?>
    <tr class="<?php echo strtolower($fila['estado']); ?>">
        
        <td><?php echo 'M' . str_pad($fila['id_menu'], 3, "0", STR_PAD_LEFT); ?></td>
        
        <td><i class="fas <?php echo htmlspecialchars($fila['icono'] ?? 'fa-bars'); ?> fa-lg" style="color: #1e3a8a;"></i></td>
        
        <td><?php echo htmlspecialchars($fila['nombre_opcion']); ?></td>
        <td><code><?php echo htmlspecialchars($fila['url_destino']); ?></code></td>
        
        <td>
            <span class="badge <?php echo strtolower($fila['estado']); ?>">
                <?php echo $fila['estado']; ?>
            </span>
        </td>
        
        <td>
            <button type="button" class="btn-editar" 
                data-id="<?php echo $fila['id_menu']; ?>"
                data-nombre="<?php echo htmlspecialchars($fila['nombre_opcion'], ENT_QUOTES); ?>"
                data-url="<?php echo htmlspecialchars($fila['url_destino'], ENT_QUOTES); ?>"
                data-icono="<?php echo htmlspecialchars($fila['icono'] ?? 'fa-bars', ENT_QUOTES); ?>"
                data-estado="<?php echo $fila['estado']; ?>"
                onclick="editarMenu(this)">
                <i class="fas fa-pencil-alt"></i>
            </button>

            <button type="button" class="btn-borrar" onclick="borrarMenu(<?php echo $fila['id_menu']; ?>)">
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
                    <button class="btn-volver" onclick="ocultarFormularioMenu()">← Volver a la tabla</button>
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

    <div class="form-actions">
        <button type="submit" class="btn-grabar">Guardar Menú</button>
        <button type="reset" class="btn-reiniciar">Limpiar</button>
    </div>
</form>
            </section>
        </main>
    </div>

    <script src="../js/menus.js"></script>
    <script src="../js/modo_oscuro.js"></script>
</body>
</html>