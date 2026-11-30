<?php
// Actualizar nombre y correo del usuario que inicio sesion.
require_once __DIR__ . '/../../conexion/conexion.php';
exigir_post_csrf('pe', 'perfil');

$nombre = mb_strtoupper(trim((string) ($_POST['nombre'] ?? '')), 'UTF-8');
$correo = trim((string) ($_POST['correo'] ?? ''));

if (!preg_match('/^[\p{L} ]{3,100}$/u', $nombre)) {
    alerta('El nombre solo puede contener letras y espacios', 'error', 'pe', 'perfil');
}
if ($correo !== '' && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    alerta('El email no es valido', 'error', 'pe', 'perfil');
}
$correo = $correo === '' ? null : $correo;

$yo = usuario_id();
$up = $con->prepare('UPDATE usuario SET nombre = ?, correo = ? WHERE idUsuario = ?');
$up->bind_param('ssi', $nombre, $correo, $yo);
$up->execute();

$_SESSION['nombre'] = $nombre;
$_SESSION['correo'] = $correo;
alerta('Datos actualizados', 'success', 'pe', 'perfil');
