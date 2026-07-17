// Buscador Universal en Tiempo Real para tablas

document.addEventListener('DOMContentLoaded', function() {
    const buscador = document.getElementById('buscador');
    if (buscador) {
        buscador.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const tabla = document.querySelector('.data-table');
            if (tabla) {
                const filas = tabla.querySelectorAll('tbody tr');
                filas.forEach(fila => {
                    // Omitir filas que actúan como mensajes informativos (sin datos)
                    if (fila.cells.length === 1 && fila.cells[0].hasAttribute('colspan')) {
                        return;
                    }
                    
                    let coincidencia = false;
                    for (let i = 0; i < fila.cells.length; i++) {
                        const textoCelda = fila.cells[i].textContent.toLowerCase();
                        if (textoCelda.includes(query)) {
                            coincidencia = true;
                            break;
                        }
                    }
                    
                    if (coincidencia) {
                        fila.style.display = '';
                    } else {
                        fila.style.display = 'none';
                    }
                });
            }
        });
    }
});
