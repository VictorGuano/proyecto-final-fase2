document.addEventListener('DOMContentLoaded', () => {
    const btnDarkMode = document.getElementById('btn-dark-mode');
    const iconoDarkMode = btnDarkMode.querySelector('i');
    
    // 1. Revisar si el usuario ya tenía el modo oscuro activado antes
    const temaActual = localStorage.getItem('tema');
    if (temaActual === 'oscuro') {
        document.body.classList.add('dark-mode');
        iconoDarkMode.classList.remove('fa-moon');
        iconoDarkMode.classList.add('fa-sun'); // Cambia el icono a un sol
    }

    // 2. Darle la función al botón al hacer clic
    btnDarkMode.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        
        let tema = 'claro';
        if (document.body.classList.contains('dark-mode')) {
            tema = 'oscuro';
            iconoDarkMode.classList.remove('fa-moon');
            iconoDarkMode.classList.add('fa-sun');
        } else {
            iconoDarkMode.classList.remove('fa-sun');
            iconoDarkMode.classList.add('fa-moon');
        }
        
        // Guardar la preferencia en la memoria del navegador
        localStorage.setItem('tema', tema);
    });
});