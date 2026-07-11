document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(event) {
            // Número fijo para la prueba
            const sumaCorrecta = 5; 
            
            // Obtener el valor ingresado por el usuario
            const inputRespuesta = document.getElementById('captcha-input').value;
            const campoOculto = document.getElementById('captcha-resultado');
            
            // Validar si el resultado es 5
            if (parseInt(inputRespuesta) === sumaCorrecta) {
                campoOculto.value = sumaCorrecta;
                // El formulario se envía a auth.php[cite: 3, 4]
            } else {
                event.preventDefault(); // Bloquea el envío
                alert("Error: El resultado debe ser 5.");
            }
        });
    }
});