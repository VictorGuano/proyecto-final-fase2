document.addEventListener('DOMContentLoaded', () => {
    // Busca el botón en la página actual
    const btnToggle = document.getElementById('btn-modo-oscuro');
    
    // Función para aplicar el tema oscuro
    const aplicarTemaOscuro = (esOscuro) => {
        if (esOscuro) {
            document.body.classList.add('dark-mode');
            if (btnToggle) btnToggle.innerHTML = '<i class="fas fa-sun"></i>';
        } else {
            document.body.classList.remove('dark-mode');
            if (btnToggle) btnToggle.innerHTML = '<i class="fas fa-moon"></i>';
        }
    };

    // 1. Revisar qué eligió el usuario la última vez
    const modoGuardado = localStorage.getItem('darkMode') === 'enabled';
    aplicarTemaOscuro(modoGuardado);

    // 2. Darle vida al botón
    if (btnToggle) {
        btnToggle.addEventListener('click', () => {
            const estaOscuro = document.body.classList.contains('dark-mode');
            
            if (estaOscuro) {
                // Cambiar a claro
                localStorage.setItem('darkMode', 'disabled');
                aplicarTemaOscuro(false);
            } else {
                // Cambiar a oscuro
                localStorage.setItem('darkMode', 'enabled');
                aplicarTemaOscuro(true);
            }
        });
    }
});