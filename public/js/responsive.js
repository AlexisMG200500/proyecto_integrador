// Menú lateral en celulares y tablets
const botonMenu = document.getElementById('boton-menu');

function abrirMenu(abierto) {
    document.body.classList.toggle('menu-abierto', abierto);
    botonMenu.setAttribute('aria-expanded', abierto);
}

botonMenu.addEventListener('click', function () {
    abrirMenu(!document.body.classList.contains('menu-abierto'));
});
document.getElementById('fondo-menu').addEventListener('click', function () {
    abrirMenu(false);
});
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') abrirMenu(false);
});

// En pantallas chicas cada fila se ve como tarjeta (ver responsive.css).
// Aquí se copia el título de la columna a cada celda para poder mostrarlo.
document.querySelectorAll('.table-responsive table').forEach(function (tabla) {
    const titulos = Array.from(tabla.querySelectorAll('thead th')).map(function (th) {
        return th.textContent.trim();
    });
    tabla.querySelectorAll('tbody tr').forEach(function (fila) {
        // Las filas de total unen columnas y no llevan título
        if (fila.querySelector('[colspan]')) return;
        Array.from(fila.children).forEach(function (celda, i) {
            celda.setAttribute('data-titulo', titulos[i] || '');
        });
    });
});
