<?php
// Cambiar la foto de perfil del usuario que inicio sesion.
require_once __DIR__ . '/../../conexion/conexion.php';
require_once __DIR__ . '/../../extend/subir_foto.php';
exigir_post_csrf('pe');

try {
    $ruta = guardar_foto_perfil($_FILES['foto'] ?? null, $_SESSION['nick']);
} catch (RuntimeException $error) {
    alerta($error->getMessage(), 'error', 'pe');
}

if ($ruta === null) {
    alerta('No se detecto ninguna foto para actualizar', 'error', 'pe');
}

$yo = usuario_id();
$up = $con->prepare('UPDATE usuario SET foto = ? WHERE idUsuario = ?');
$up->bind_param('si', $ruta, $yo);
$up->execute();

$_SESSION['foto'] = $ruta;
alerta('Foto de perfil actualizada', 'success', 'pe');
