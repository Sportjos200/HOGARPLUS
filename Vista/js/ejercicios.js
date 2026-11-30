// Ejercicios con AJAX: un solo script para todos.
// Cada boton .btn-ajax indica en data-url el controlador al que llamar
// y en data-campos los ids de los campos que se envian (separados por coma).
$(document).on('click', '.btn-ajax', function () {
    var boton = $(this);
    var parametros = {};
    $.each(String(boton.data('campos')).split(','), function (i, campo) {
        parametros[campo] = $('#' + campo).val();
    });
    $.ajax({
        data: parametros,
        url: boton.data('url'),
        type: 'POST',
        beforeSend: function () {
            $('#resultado').html('espere un momento..');
        },
        success: function (respuesta) {
            $('#resultado').html(respuesta);
        },
        error: function () {
            $('#resultado').html("<label style='color:red;'>Error al conectar con el servidor</label>");
        }
    });
});
