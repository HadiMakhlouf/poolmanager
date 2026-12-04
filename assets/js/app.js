// Menú lateral en móvil
document.querySelectorAll('[data-abrir-menu]').forEach(function (b) {
    b.addEventListener('click', function () { document.body.classList.add('menu-abierto'); });
});
document.querySelectorAll('[data-cerrar-menu]').forEach(function (b) {
    b.addEventListener('click', function () { document.body.classList.remove('menu-abierto'); });
});

// Buscador de tablas: <input data-filtro="id-de-la-tabla">
document.querySelectorAll('[data-filtro]').forEach(function (input) {
    var tabla = document.getElementById(input.dataset.filtro);
    if (!tabla) { return; }
    input.addEventListener('input', function () {
        var q = input.value.toLowerCase().trim();
        var visibles = 0;
        tabla.querySelectorAll('tbody tr[data-fila]').forEach(function (tr) {
            var coincide = tr.textContent.toLowerCase().indexOf(q) !== -1;
            tr.hidden = !coincide;
            if (coincide) { visibles++; }
        });
        var vacio = document.getElementById(input.dataset.filtro + '-vacio');
        if (vacio) { vacio.hidden = visibles !== 0; }
    });
});
