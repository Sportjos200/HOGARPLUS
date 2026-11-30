// Botones que piden confirmacion antes de enviar su formulario
// (eliminar, bloquear...). Uso:
//   <form method="post" action="..."> ... <button class="js-confirmar" data-titulo="..." data-texto="...">
$(document).on('click', '.js-confirmar', function (evento) {
    evento.preventDefault();
    var boton = $(this);
    var formulario = boton.closest('form')[0];

    swal({
        title: boton.data('titulo') || '¿Esta seguro?',
        text: boton.data('texto') || 'Esta accion no se puede deshacer',
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#008FB4',
        cancelButtonColor: '#d33',
        confirmButtonText: boton.data('boton') || 'Si, continuar',
        cancelButtonText: 'Cancelar'
    }).then(function () {
        formulario.submit();
    }, function () {
        // Cancelado: no hacer nada.
    });
});
