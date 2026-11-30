// Verificar el DNI del inquilino (alta y edicion).
$('#dni').on('change', function () {
    if ($('.verificar_inquilino').length == 0) { return; }
    var dni = $(this).val();
    if (dni.trim() == '') {
        $('.verificar_inquilino').html('');
        return;
    }
    $('.verificar_inquilino').html('Espere un momento por favor..');
    $.post('../../Controlador/inquilinos/ajax_validacion_inquilino.php', {
        dni: dni,
        id: $('#id_inquilino').val() || 0
    }, function (respuesta) {
        // Mostrar solamente la respuesta que corresponde al valor actual.
        if ($('#dni').val() == dni) {
            $('.verificar_inquilino').html(respuesta);
        }
    });
});
