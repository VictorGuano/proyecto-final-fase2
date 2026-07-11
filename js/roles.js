// js/roles.js

function mostrarFormularioRol() {
    document.getElementById('bloqueTablaRoles').style.display = 'none';
    document.getElementById('bloqueFormularioRol').style.display = 'block';
    
    document.getElementById('registroRolForm').reset();
    document.getElementById('tituloFormularioRol').innerText = 'Crear Nuevo Rol';
    
    // Configuramos para CREAR
    document.getElementById('accion').value = 'crear';
    document.getElementById('id_rol_editar').value = '';
    
    // Desbloqueamos el campo de nombre
    document.getElementById('nombre_rol').readOnly = false; 
}

function ocultarFormularioRol() {
    document.getElementById('bloqueTablaRoles').style.display = 'block';
    document.getElementById('bloqueFormularioRol').style.display = 'none';
}

function editarRol(boton) {
    // 1. Extraemos los datos de las etiquetas ocultas del botón
    let id = boton.getAttribute('data-id');
    let nombre = boton.getAttribute('data-nombre');
    let descripcion = boton.getAttribute('data-desc');
    let estado = boton.getAttribute('data-estado');

    // 2. Mostramos el formulario
    document.getElementById('bloqueTablaRoles').style.display = 'none';
    document.getElementById('bloqueFormularioRol').style.display = 'block';
    
    // 3. Cambiamos el título y enviamos la orden al PHP
    document.getElementById('tituloFormularioRol').innerText = 'Editar Rol';
    document.getElementById('accion').value = 'editar';
    document.getElementById('id_rol_editar').value = id;
    
    // 4. Llenamos los cajones visuales
    document.getElementById('nombre_rol').value = nombre;
    document.getElementById('nombre_rol').readOnly = true; // Bloqueamos el nombre por seguridad
    
    document.getElementById('descripcion').value = descripcion;
    document.getElementById('estado').value = estado;
}

function borrarRol(id) {
    if(confirm("¿Estás seguro de que deseas desactivar este rol?")) {
        window.location.href = 'procesar_rol.php?accion=borrar&id=' + id;
    }
}