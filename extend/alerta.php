<?php
// Ventana de aviso que se muestra despues de cada accion y luego redirige.
// Esta pagina tambien la ven usuarios sin sesion (por ejemplo, un login fallido),
// por eso no exige permisos ni abre la base de datos.
require_once __DIR__ . '/config.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$mensaje = (string) ($_GET['msj'] ?? '');
$c = (string) ($_GET['c'] ?? 'home');
$p = (string) ($_GET['p'] ?? 'in');
$t = (($_GET['t'] ?? '') === 'success') ? 'success' : 'error';

// Solo se permite redirigir a carpetas y paginas conocidas.
$carpetas = [
    'us'    => '/Vista/usuario/',
    'home'  => '/inicio/',
    'salir' => '/',
    'pe'    => '/perfil/',
    'inq'   => '/Vista/inquilino/',
    'pag'   => '/Vista/pago/',
    'uni'   => '/Vista/unidad/',
    'mis'   => '/Vista/miscobros/',
    'cob'   => '/cobros/',
];
$paginas = [
    'in'     => 'index.php',
    'home'   => 'index.php',
    'salir'  => '',
    'perfil' => 'perfil.php',
    'alta'   => 'alta_cobros.php',
];

$dir = BASE_URL . ($carpetas[$c] ?? '/inicio/') . ($paginas[$p] ?? 'index.php');
if (isset($_GET['id']) && ctype_digit((string) $_GET['id'])) {
    $dir .= '?id=' . $_GET['id'];
}

$titulo = $t === 'error' ? 'Oppss..' : 'Buen trabajo!';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.3.2/sweetalert2.css">
    <title>HOGARPLUS</title>
</head>
<body>

<script src="<?php echo BASE_URL; ?>/Vista/js/jquery-3.2.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.3.2/sweetalert2.js"></script>

<script>
    // json_encode genera cadenas JavaScript seguras (sin inyeccion de codigo).
    var destino = <?php echo json_encode($dir, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    swal({
        title: <?php echo json_encode($titulo); ?>,
        text: <?php echo json_encode($mensaje, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
        type: <?php echo json_encode($t); ?>,
        confirmButtonColor: '#008FB4',
        confirmButtonText: 'Ok'
    }).then(function () {
        location.href = destino;
    });

    $(document).click(function () {
        location.href = destino;
    });

    $(document).keyup(function (e) {
        if (e.which == 27) {
            location.href = destino;
        }
    });
</script>

</body>
</html>
