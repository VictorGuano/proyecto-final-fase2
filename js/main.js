document.addEventListener('DOMContentLoaded', function() {
    console.log("Sistema de login cargado");

    // Manejo de errores a través de parámetros de la URL
    const urlParams = new URLSearchParams(window.location.search);
    const error = urlParams.get('error');
    const errorMessageDiv = document.getElementById('error-message');

    if (error && errorMessageDiv) {
        let mensaje = "Ha ocurrido un error inesperado.";
        
        switch (error) {
            case 'credenciales':
                mensaje = "Usuario o contraseña incorrectos.";
                break;
            case 'inactivo':
                mensaje = "El usuario se encuentra inactivo. Contacte al administrador.";
                break;
            case 'recaptcha':
                mensaje = "Por favor, marque la casilla de verificación \"No soy un robot\".";
                break;
            case 'recaptcha_error':
                mensaje = "La verificación de reCAPTCHA falló. Intente de nuevo.";
                break;
        }
        
        errorMessageDiv.textContent = mensaje;
        errorMessageDiv.style.display = 'block';
    }
});