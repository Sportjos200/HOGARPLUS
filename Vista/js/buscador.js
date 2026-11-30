// Buscar en el listado de usuarios, inquilinos, unidades o cobros.
$('#buscar').on('input', function () {
    var contenido = $(this).val().toLowerCase();

    $('table tbody tr').each(function () {
        var fila = $(this);
        var texto = fila.clone();
        texto.find('select, button, a').remove();
        var datos = texto.text();

        fila.find('input:not([type="hidden"]), textarea').each(function () {
            datos += ' ' + $(this).val();
        });

        fila.find('select option:selected').each(function () {
            datos += ' ' + $(this).text();
        });

        fila.toggle(datos.toLowerCase().indexOf(contenido) !== -1);
    });
});

// Limpiar la busqueda al presionar la X.
$('#buscar').siblings('i.material-icons').click(function () {
    $('#buscar').val('').trigger('input').focus();
});
