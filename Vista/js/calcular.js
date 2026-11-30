//funcion suma (SUMA AJAX)
$('#mostrar').click(function suma()
{
    var parametros={
        "vs1":$('#vs1').val(),
        "vs2":$('#vs2').val(),
        "vs3":$('#vs3').val()
    };
    $.ajax({
        data:parametros,
        url:'../../Controlador/suma/ins_suma2.php',
        type:'POST',
        beforeSend:function(){
            $('#sumas').html('espere un momento..');
        },
        success:function(respuesta){
            $('#sumas').html(respuesta);
        },
        error:function(){
            $('#sumas').html("<label style='color:red;'>Error al conectar con el servidor</label>");
        }
    });
});
