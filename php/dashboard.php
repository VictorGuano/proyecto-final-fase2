<?php
session_start();
require 'conexion.php'; 

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.html");
    exit();
}

$sql = "SELECT u.id_usuario, u.nombre, u.apellido, u.cedula, u.email, u.username, u.estado, u.id_rol, r.nombre_rol 
        FROM usuarios u 
        INNER JOIN roles r ON u.id_rol = r.id_rol";
$resultado_usuarios = $conn->query($sql);

$sql_roles = "SELECT id_rol, nombre_rol FROM roles WHERE estado = 'Activo'";
$resultado_roles_form = $conn->query($sql_roles);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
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
                <h2>Módulo: Gestión de Usuarios</h2>
                <button id="btn-modo-oscuro" class="btn-toggle"><i class="fas fa-moon"></i></button>
            </header>

            <section class="table-section" id="bloqueTabla">
                <h3>Lista de Usuarios Activos</h3>
                <div class="action-bar">
                    <button type="button" class="btn-nuevo" id="btn-nuevo" onclick="mostrarFormulario()">+ Nuevo Usuario</button>
                    <input type="text" id="buscador" placeholder="Buscar registros...">
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre Completo</th>
                            <th>Cédula</th>
                            <th>Usuario</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                            <tr class="<?php echo strtolower($fila['estado']); ?>">
                        </tr>
                    </thead>
                <tbody>
    <?php 
    // Obtenemos el ID mínimo una sola vez antes de empezar el ciclo
    $res_min = $conn->query("SELECT MIN(id_usuario) as min_id FROM usuarios")->fetch_assoc();
    $min_id = $res_min['min_id']; 
    
    while($fila = $resultado_usuarios->fetch_assoc()): ?>
    
    <tr class="<?php echo strtolower($fila['estado']); ?>">
        <td><?php echo 'U' . str_pad($fila['id_usuario'], 3, "0", STR_PAD_LEFT); ?></td>
        <td><?php echo htmlspecialchars($fila['nombre'] . ' ' . $fila['apellido']); ?></td>
        <td><?php echo htmlspecialchars($fila['cedula']); ?></td>
        <td><?php echo htmlspecialchars($fila['username']); ?></td>
        <td><?php echo htmlspecialchars($fila['nombre_rol']); ?></td>
        <td>
            <span class="badge <?php echo strtolower($fila['estado']); ?>">
                <?php echo $fila['estado']; ?>
            </span>
        </td>
        <td style="text-align: center;">
            <button type="button" class="btn-editar" title="Editar" 
                onclick="editarUsuario(this)"
                data-id="<?php echo $fila['id_usuario']; ?>"
                data-nombre="<?php echo htmlspecialchars($fila['nombre'] ?? '', ENT_QUOTES); ?>"
                data-apellido="<?php echo htmlspecialchars($fila['apellido'] ?? '', ENT_QUOTES); ?>"
                data-cedula="<?php echo htmlspecialchars($fila['cedula'] ?? '', ENT_QUOTES); ?>"
                data-email="<?php echo htmlspecialchars($fila['email'] ?? '', ENT_QUOTES); ?>"
                data-username="<?php echo htmlspecialchars($fila['username'] ?? '', ENT_QUOTES); ?>"
                data-rol="<?php echo $fila['id_rol']; ?>"
                data-estado="<?php echo $fila['estado']; ?>">
                <i class="fas fa-pencil-alt"></i>
            </button>
            
            <button type="button" class="btn-borrar" title="Borrar" 
                onclick="borrarUsuario(<?php echo $fila['id_usuario']; ?>)"
                <?php if ($fila['id_usuario'] == $min_id) echo 'style="display:none;"'; ?>>
                <i class="fas fa-trash-alt"></i>
            </button>
        </td>
    </tr>
    <?php endwhile; ?>
</tbody>
                </table>
            </section>

            <section class="form-section" id="bloqueFormulario" style="display: none;">
                <div class="action-bar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 id="tituloFormulario" style="color: #1e3a8a; font-size: 1.5rem; margin: 0;">Crear Nuevo Usuario</h3>
                    <button type="button" class="btn-volver" onclick="ocultarFormulario()" style="background-color: #64748b; color: white; padding: 8px 16px; border-radius: 6px; border: none; cursor: pointer;">← Volver a la tabla</button>
                </div>

                <form id="registroUsuarioForm" action="procesar_usuario.php" method="POST" style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); max-width: 800px;">
                    <input type="hidden" name="accion" id="accion" value="crear">
                    <input type="hidden" name="id_usuario_editar" id="id_usuario_editar" value="">

                    <div class="form-row">
                        <div class="form-group">
                            <label>Nombre</label>
                            <input type="text" name="nombre" id="nombre" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+" title="Solo se permiten letras" required>
                        </div>
                        <div class="form-group">
                            <label>Apellido</label>
                            <input type="text" name="apellido" id="apellido" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+" title="Solo se permiten letras" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Cédula</label>
                            <input type="text" name="cedula" id="cedula" maxlength="10" pattern="[0-9]{10}" title="Debe contener 10 números" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" id="email" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username_nuevo" id="username_nuevo" required>
                        </div>
                        <div class="form-group">
                            <label>Contraseña <span style="font-size: 12px; color: #94a3b8; font-weight: normal;">(En blanco para no cambiar)</span></label>
                            <input type="password" name="password_nuevo" id="password_nuevo">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Rol Asignado</label>
                            <select name="id_rol" id="id_rol" required>
                                <option value="">Seleccione un rol...</option>
                                <?php 
                                if ($resultado_roles_form && $resultado_roles_form->num_rows > 0) {
                                    $resultado_roles_form->data_seek(0);
                                    while($rol = $resultado_roles_form->fetch_assoc()): 
                                ?>
                                    <option value="<?php echo $rol['id_rol']; ?>"><?php echo htmlspecialchars($rol['nombre_rol']); ?></option>
                                <?php endwhile; } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Estado del Usuario</label>
                            <select name="estado" id="estado" required>
                                <option value="Activo">Activo</option>
                                <option value="Inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions" style="display: flex; gap: 15px; margin-top: 20px;">
                        <button type="submit" class="btn-grabar" style="flex: 2; background-color: #22c55e; color: white; padding: 12px; border-radius: 8px; border: none; font-weight: bold; cursor: pointer;">Guardar Datos</button>
                        <button type="reset" class="btn-volver" style="flex: 1; background-color: #94a3b8; color: white; padding: 12px; border-radius: 8px; border: none; cursor: pointer;">Limpiar</button>
                    </div>
                </form>
            </section>
        </main>
    </div>
    <script src="../js/dashboard.js?v=<?php echo time(); ?>"></script>
</body>
</html>