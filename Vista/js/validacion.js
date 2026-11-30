// Conversión a mayúsculas
function may(obj, id) {
    obj = obj.toUpperCase();
    document.getElementById(id).value = obj;
}

// Validación de nick (alta de usuarios)
$('#nick').change(function () {
    $('.validacion').html('Espere un momento por favor..');
    $.post('../../Controlador/usuario/ajax_validacion_nick.php', {
        nick: $('#nick').val()
    }, function (respuesta) {
        $('.validacion').html(respuesta);
    });
});

// El boton Guardar aparece cuando las dos contraseñas coinciden
// (alta de usuarios y cambio de contraseña en el perfil).
if ($('#pass1').length && $('#pass2').length) {
    $('#btn_guardar').hide();

    $('#pass2').change(function () {
        if ($('#pass1').val() == $('#pass2').val()) {
            swal('Bien hecho...', 'Las contraseñas coinciden', 'success');
            $('#btn_guardar').show();
        } else {
            swal('Oppss...', 'Las contraseñas no coinciden', 'error');
            $('#btn_guardar').hide();
        }
    });
}

$('select:not(.browser-default)').material_select();
