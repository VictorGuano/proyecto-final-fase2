// Funciones de interacción para la Gestión de Menús con Delegación de Eventos

document.addEventListener('DOMContentLoaded', function() {
    // Delegación de eventos para clics en la página
    document.addEventListener('click', function(e) {
        // 1. Botón "+ Nueva Opción"
        if (e.target.closest('#btn-nuevo') || e.target.closest('.btn-nuevo')) {
            e.preventDefault();
            mostrarFormularioMenu();
        }
        
        // 2. Botón "Editar"
        const btnEditar = e.target.closest('.btn-editar');
        if (btnEditar) {
            e.preventDefault();
            editarMenu(btnEditar);
        }
        
        // 3. Botón "Eliminar" / "Borrar"
        const btnEliminar = e.target.closest('.btn-eliminar') || e.target.closest('.btn-borrar');
        if (btnEliminar) {
            e.preventDefault();
            const id = btnEliminar.getAttribute('data-id');
            borrarMenu(id);
        }
        
        // 4. Botón "Volver a la tabla"
        if (e.target.closest('.btn-volver')) {
            e.preventDefault();
            ocultarFormularioMenu();
        }
    });

    // Lógica interactiva para el Select "Menú Padre" y el campo "URL Destino"
    const selectPadre = document.getElementById('id_padre');
    const urlInput = document.getElementById('url_destino');
    const form = document.getElementById('registroMenuForm');

    if (selectPadre && urlInput) {
        selectPadre.addEventListener('change', function() {
            const tieneHijos = form.dataset.tieneHijos === 'true';
            
            // Tarea 1: Evitar menús nieto (si tiene hijos, no puede convertirse en hijo de otro)
            if (this.value !== "" && tieneHijos) {
                alert("Este menú ya es padre de otras opciones. No puede ser asignado a un menú padre (para evitar menús nieto).");
                this.value = ""; // Limpiar selección
                return;
            }

            // Tarea 3: URL Destino obligatoria solo si es Hijo. Si es Padre, permite "#".
            if (this.value === "") {
                // Es Padre
                urlInput.required = false;
                if (urlInput.value.trim() === "") {
                    urlInput.value = "#";
                }
            } else {
                // Es Hijo
                urlInput.required = true;
                if (urlInput.value === "#") {
                    urlInput.value = ""; // Limpiar el '#' para que obligatoriamente se escriba la URL
                    urlInput.placeholder = "ejemplo.php";
                }
            }
        });
    }

    if (form && selectPadre && urlInput) {
        form.addEventListener('submit', function(e) {
            // Asegurar que si es Padre y está vacío, guarde "#"
            if (selectPadre.value === "" && urlInput.value.trim() === "") {
                urlInput.value = "#";
            }
        });
    }
});

function mostrarFormularioMenu() {
    document.getElementById('bloqueTablaMenus').style.display = 'none';
    document.getElementById('bloqueFormularioMenu').style.display = 'block';
    
    // Resetear formulario para creación
    const form = document.getElementById('registroMenuForm');
    form.reset();
    form.dataset.tieneHijos = 'false';
    
    document.getElementById('accion').value = 'crear';
    document.getElementById('id_menu_editar').value = '';
    
    const selectPadre = document.getElementById('id_padre');
    if (selectPadre) {
        selectPadre.value = "";
        selectPadre.disabled = false;
        selectPadre.title = "";
    }
    
    const urlInput = document.getElementById('url_destino');
    if (urlInput) {
        urlInput.required = false;
        urlInput.value = "#";
    }
    
    document.getElementById('tituloFormularioMenu').textContent = 'Crear Nueva Opción de Menú';
}

function ocultarFormularioMenu() {
    document.getElementById('bloqueFormularioMenu').style.display = 'none';
    document.getElementById('bloqueTablaMenus').style.display = 'block';
}

function editarMenu(btn) {
    const id = btn.getAttribute('data-id');
    const nombre = btn.getAttribute('data-nombre');
    const url = btn.getAttribute('data-url');
    const icono = btn.getAttribute('data-icono');
    const estado = btn.getAttribute('data-estado');
    const idPadre = btn.getAttribute('data-padre') || btn.getAttribute('data-id-padre');
    const tieneHijos = btn.getAttribute('data-tiene-hijos') === '1';

    document.getElementById('bloqueTablaMenus').style.display = 'none';
    document.getElementById('bloqueFormularioMenu').style.display = 'block';

    const form = document.getElementById('registroMenuForm');
    form.dataset.tieneHijos = tieneHijos ? 'true' : 'false';

    document.getElementById('accion').value = 'editar';
    document.getElementById('id_menu_editar').value = id;
    document.getElementById('nombre_opcion').value = nombre;
    document.getElementById('url_destino').value = url;
    document.getElementById('icono').value = icono;
    document.getElementById('estado').value = estado;
    
    const selectPadre = document.getElementById('id_padre');
    const urlInput = document.getElementById('url_destino');

    if (selectPadre) {
        if (tieneHijos) {
            selectPadre.value = "";
            selectPadre.disabled = true;
            selectPadre.title = "Este menú ya es padre de otros menús y no puede convertirse en hijo.";
        } else {
            selectPadre.disabled = false;
            selectPadre.title = "";
            selectPadre.value = (idPadre && idPadre !== '0' && idPadre !== 'null') ? idPadre : "";
        }
    }

    if (urlInput) {
        if (idPadre && idPadre !== '0' && idPadre !== 'null') {
            urlInput.required = true;
        } else {
            urlInput.required = false;
        }
    }

    document.getElementById('tituloFormularioMenu').textContent = 'Editar Opción de Menú';
}

function borrarMenu(id) {
    if (id && confirm('¿Está seguro de que desea desactivar esta opción de menú?')) {
        window.location.href = 'procesar_menu.php?accion=borrar&id=' + id;
    }
}