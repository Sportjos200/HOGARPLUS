// Verificar si existe un numero de detalle de cobro.
$('#detalle').change(function () {
    $('.verificar_detalle').html('Espere un momento por favor..');
    $.post('../../Controlador/detallepago/ajax_validacion_detalle.php', {
        detalle: $('#detalle').val()
    }, function (respuesta) {
        $('.verificar_detalle').html(respuesta);
    });
});
