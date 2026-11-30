<?php
    require_once __DIR__ . '/../conexion/conexion.php';
    if (!isset($_SESSION['nick']))
    {
        header('location:' . BASE_URL . '/');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>HOGARPLUS - Cobros de alquileres</title>

    <!-- Iconos de Google -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    
    <!-- Materialize CSS desde CDN (Funciona siempre) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/0.100.2/css/materialize.min.css">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.3.2/sweetalert2.css">

    <!-- CSS Personalizado con la ruta completa a la carpeta de tu proyecto -->
    <link type="text/css" rel="stylesheet" href="<?php echo BASE_URL; ?>/Vista/css/estilos.css?v=<?php echo filemtime(__DIR__ . '/../Vista/css/estilos.css'); ?>" media="screen">
  </head>
  <body>
    <main>
<?php
    if ($_SESSION['nivel'] == 'PROPIETARIO') {
        include 'menu_propietario.php';
    }
    elseif ($_SESSION['nivel'] == 'ENCARGADO') {
        include 'menu_encargado.php';
    }
    elseif ($_SESSION['nivel'] == 'INQUILINO') {
        include 'menu_inquilino.php';
    }

?>