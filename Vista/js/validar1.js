// Validar unidad (pantalla VALIDAR UNIDAD): busca unidades cuyo nombre contenga
// el texto escrito, que tengan 'W' en el nombre y un alquiler entre 10 y 12.
$('#unidad, #precio').change(function () {
    if ($('#precio').length == 0) { return; }

    var unidad = $('#unidad').val();
    var precio = $('#precio').val();

    if (unidad != '') {
        $('.verificar').html('Espere un momento por favor..');
        $.post('../../Controlador/unidad/ajax_validacion_unidad1.php', {
            unidad: unidad,
            precio: precio
        }, function (respuesta) {
            $('.verificar').html(respuesta);
        });
    }
});
