// js/dashboard.js

function mostrarFormulario() {
    document.getElementById('bloqueTabla').style.display = 'none';
    document.getElementById('bloqueFormulario').style.display = 'block';
    
    document.getElementById('registroUsuarioForm').reset();
    document.getElementById('tituloFormulario').innerText = 'Crear Nuevo Usuario';
    document.getElementById('accion').value = 'crear';
    document.getElementById('id_usuario_editar').value = '';
    document.getElementById('password_nuevo').required = true;
}

function ocultarFormulario() {
    document.getElementById('bloqueTabla').style.display = 'block';
    document.getElementById('bloqueFormulario').style.display = 'none';
}

function editarUsuario(boton) {
    mostrarFormulario();
    document.getElementById('tituloFormulario').innerText = 'Editar Usuario';
    document.getElementById('accion').value = 'editar';
    
    document.getElementById('id_usuario_editar').value = boton.getAttribute('data-id');
    document.getElementById('nombre').value = boton.getAttribute('data-nombre');
    document.getElementById('apellido').value = boton.getAttribute('data-apellido');
    document.getElementById('cedula').value = boton.getAttribute('data-cedula');
    document.getElementById('email').value = boton.getAttribute('data-email');
    document.getElementById('username_nuevo').value = boton.getAttribute('data-username');
    document.getElementById('id_rol').value = boton.getAttribute('data-rol');
    document.getElementById('estado').value = boton.getAttribute('data-estado');
    document.getElementById('password_nuevo').required = false;
}



function borrarUsuario(id) {
    if(confirm("¿Estás seguro de que deseas desactivar este usuario?")) {
        window.location.href = 'procesar_usuario.php?accion=borrar&id=' + id;
    }
}

// Validación Matemática de Cédula Ecuatoriana (Módulo 10 para el Frontend)
function esCedulaValida(cedula) {
    if (cedula.length !== 10 || isNaN(cedula)) return false;
    
    const provincia = parseInt(cedula.substring(0, 2), 10);
    if (provincia < 1 || (provincia > 24 && provincia !== 30)) return false;
    
    const tercerDigito = parseInt(cedula.substring(2, 3), 10);
    if (tercerDigito >= 6) return false;

    let suma = 0;
    for (let i = 0; i < 9; i++) {
        let digito = parseInt(cedula.charAt(i), 10);
        if (i % 2 === 0) {
            digito *= 2;
            if (digito > 9) digito -= 9;
        }
        suma += digito;
    }
    
    const decenaSuperior = Math.ceil(suma / 10) * 10;
    let digitoVerificador = decenaSuperior - suma;
    if (digitoVerificador === 10) digitoVerificador = 0;

    return digitoVerificador === parseInt(cedula.charAt(9), 10);
}

// Interceptor del Formulario
document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.getElementById('registroUsuarioForm');
    // Dentro de tu evento 'DOMContentLoaded' en dashboard.js
    const parametrosURL = new URLSearchParams(window.location.search);
    if (parametrosURL.has('error')) {
        mostrarFormulario(); 
        
        const tipoError = parametrosURL.get('error');
        let mensaje = "";
        
        switch(tipoError) {
            case 'username_duplicado': 
                mensaje = "⚠️ El nombre de usuario ya está registrado. Elige otro."; 
                break;
            case 'cedula_duplicada': 
                mensaje = "⚠️ La cédula ingresada ya pertenece a otro usuario."; 
                break;
            case 'email_duplicado': 
                mensaje = "⚠️ El correo electrónico ya está en uso."; 
                break;
            case 'cedula_invalida': 
                mensaje = "⚠️ La cédula ingresada no es válida."; 
                break;
            default: 
                mensaje = "Error al procesar el usuario: " + tipoError;
        }
        
        alert(mensaje);
        // Limpiamos la URL para que el error no vuelva a salir al recargar
        window.history.replaceState(null, null, window.location.pathname);
    }
    if(formulario) {
        formulario.addEventListener('submit', function(evento) {
            const inputCedula = document.getElementById('cedula');
            const cedulaValor = inputCedula.value.trim();

            if(!esCedulaValida(cedulaValor)) {
                evento.preventDefault(); // Detiene el envío al PHP
                inputCedula.setCustomValidity('La cédula ingresada no es válida en Ecuador.');
                inputCedula.reportValidity(); // Muestra el mensaje nativo
            } else {
                inputCedula.setCustomValidity(''); // Limpia errores si está bien
            }
        });

        // Limpia el mensaje de error apenas el usuario empieza a corregir
        document.getElementById('cedula').addEventListener('input', function() {
            this.setCustomValidity('');
        });
    }
});