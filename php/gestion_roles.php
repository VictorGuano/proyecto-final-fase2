<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.html");
    exit();
}

$sql = "SELECT * FROM roles ORDER BY id_rol ASC";
$resultado_roles = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Roles</title>
    <link rel="stylesheet" href="../css/dashboard.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        <li><a href="dashboard.php"><i class="fas fa-users"></i> Gestión de Usuarios</a></li>
        <li><a href="gestion_menus.php"><i class="fas fa-bars"></i> Gestión de Menús</a></li>
        <li><a href="gestion_roles.php"><i class="fas fa-user-tag"></i> Gestión de Roles</a></li>
        <li><a href="matriz_permisos.php"><i class="fas fa-shield-alt"></i> Matriz de Permisos</a></li>
        <li><a href="logout.php" class="btn-salir"><i class="fas fa-power-off"></i> Cerrar Sesión</a></li>
    </ul>
        </aside>

        <main class="main-content">
            <header class="topbar" style="display: flex; justify-content: space-between; align-items: center;">
                <h2>Módulo: Gestión de Roles</h2>
                <button id="btn-modo-oscuro" class="btn-toggle"><i class="fas fa-moon"></i></button>
            </header>

            <section class="table-section" id="bloqueTablaRoles">
                <h3>Roles Disponibles en el Sistema</h3>
                <div class="action-bar">
                    <button type="button" class="btn-nuevo" id="btn-nuevo" onclick="mostrarFormularioRol()">+ Nuevo Rol</button>
                    <input type="text" id="buscador" placeholder="Buscar registros...">
                </div>
                
               <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID Rol</th>
                            <th>Nombre del Rol</th>
                            <th>Descripción</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($fila = $resultado_roles->fetch_assoc()): ?>
                        <tr>
                            
                            <td><?php echo 'R' . str_pad($fila['id_rol'], 3, "0", STR_PAD_LEFT); ?></td>
                            <td><?php echo $fila['nombre_rol']; ?></td>
                            <td><?php echo $fila['descripcion']; ?></td>
                            <td>
                                <span class="badge-estado <?php echo strtolower($fila['estado']); ?>">
                                    <?php echo $fila['estado']; ?>
                                </span>
                            </td>
                            <td style="text-align: center;">
    <button type="button" class="btn-editar" 
        data-id="<?php echo $fila['id_rol']; ?>"
        data-nombre="<?php echo htmlspecialchars($fila['nombre_rol'], ENT_QUOTES); ?>"
        data-desc="<?php echo htmlspecialchars($fila['descripcion'] ?? '', ENT_QUOTES); ?>"
        data-estado="<?php echo $fila['estado']; ?>"
        onclick="editarRol(this)" title="Editar">
        <i class="fas fa-pencil-alt"></i>
    </button>

    <button type="button" class="btn-borrar" onclick="borrarRol(<?php echo $fila['id_rol']; ?>)" title="Borrar">
        <i class="fas fa-trash-alt"></i>
    </button>
</td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </section>

            <section class="form-section" id="bloqueFormularioRol" style="display: none;">
                <div class="action-bar">
                    <h3 id="tituloFormularioRol">Crear Nuevo Rol</h3>
                    <button class="btn-volver" onclick="ocultarFormularioRol()">← Volver a la tabla</button>
                </div>

                <form id="registroRolForm" action="procesar_rol.php" method="POST">
            <input type="hidden" name="accion" id="accion" value="crear">
            <input type="hidden" name="id_rol_editar" id="id_rol_editar" value="">

            <div class="form-row">
                <div class="form-group">
                    <label>Nombre del Rol (Ej: Supervisor)</label>
                    <input type="text" name="nombre_rol" id="nombre_rol" required>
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
                    <label>Descripción del Rol</label>
                    <textarea name="descripcion" id="descripcion" rows="3" placeholder="¿Qué permisos o responsabilidades tiene este rol?"></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-grabar">Guardar Rol</button>
                <button type="reset" class="btn-reiniciar">Limpiar</button>
            </div>
        </form>
            </section>
        </main>
    </div>
    <script src="../js/roles.js?v=<?php echo time(); ?>" defer></script>
</body>
</html>