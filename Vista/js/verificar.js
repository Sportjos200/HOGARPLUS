// Verificar el nombre de la unidad (la pantalla unidad1 usa su propia regla).
$('#unidad').on('change', function () {
    if ($('#precio').length != 0) { return; }
    var unidad = $(this).val();
    if (unidad.trim() == '') {
        $('.verificar').html('');
        return;
    }
    $('.verificar').html('Espere un momento por favor..');
    $.post('../../Controlador/unidad/ajax_validacion_unidad.php', {
        unidad: unidad
    }, function (respuesta) {
        // Mostrar solamente la respuesta que corresponde al valor actual.
        if ($('#unidad').val() == unidad) {
            $('.verificar').html(respuesta);
        }
    });
});
