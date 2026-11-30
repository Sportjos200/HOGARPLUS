// Formulario de cobro: muestra el alquiler mensual de la unidad elegida
// y calcula el total (alquiler x meses). El servidor vuelve a calcularlo al guardar.
(function () {
    var unidad = document.getElementById('uni');
    var meses = document.getElementById('meses');
    if (!unidad || !meses) { return; }

    function mostrarTotal() {
        var opcion = unidad.options[unidad.selectedIndex];
        var precio = opcion ? opcion.dataset.precio : '';
        document.getElementById('precio').value = precio || '';
        document.getElementById('total').value = precio && meses.value
            ? (precio * meses.value).toFixed(2)
            : '';
        if (window.Materialize && Materialize.updateTextFields) { Materialize.updateTextFields(); }
    }

    unidad.addEventListener('change', mostrarTotal);
    meses.addEventListener('input', mostrarTotal);
    mostrarTotal();
}());
