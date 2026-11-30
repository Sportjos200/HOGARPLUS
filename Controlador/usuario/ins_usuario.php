<?php
// Alta de usuarios (solo PROPIETARIO).
require_once __DIR__ . '/../../conexion/conexion.php';
require_once __DIR__ . '/../../extend/subir_foto.php';
requerir_nivel(['PROPIETARIO']);
exigir_post_csrf('us');

$nick   = strtoupper(trim((string) ($_POST['nick'] ?? '')));
$pass1  = (string) ($_POST['pass1'] ?? '');
$pass2  = (string) ($_POST['pass2'] ?? '');
$nivel  = (string) ($_POST['nivel'] ?? '');
$nombre = mb_strtoupper(trim((string) ($_POST['nombre'] ?? '')), 'UTF-8');
$correo = trim((string) ($_POST['correo'] ?? ''));

if ($nick === '' || $pass1 === '' || $nivel === '' || $nombre === '') {
    alerta('Hay un campo sin especificar', 'error', 'us');
}
if (!preg_match('/^[A-Z0-9]{8,15}$/', $nick)) {
    alerta('El nick debe tener entre 8 y 15 letras o numeros, sin espacios', 'error', 'us');
}
if (!preg_match('/^[A-Za-z0-9]{8,15}$/', $pass1)) {
    alerta('La contraseña debe tener entre 8 y 15 letras o numeros', 'error', 'us');
}
if ($pass1 !== $pass2) {
    alerta('Las contraseñas no coinciden', 'error', 'us');
}
if (!in_array($nivel, NIVELES_VALIDOS, true)) {
    alerta('El nivel no es valido', 'error', 'us');
}
if (!preg_match('/^[\p{L} ]{3,100}$/u', $nombre)) {
    alerta('El nombre solo puede contener letras y espacios', 'error', 'us');
}
if ($correo !== '' && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    alerta('El email no es valido', 'error', 'us');
}

$existe = $con->prepare('SELECT 1 FROM usuario WHERE nick = ?');
$existe->bind_param('s', $nick);
$existe->execute();
if ($existe->get_result()->num_rows > 0) {
    alerta('El nick ya esta registrado', 'error', 'us');
}

try {
    $foto = guardar_foto_perfil($_FILES['foto'] ?? null, $nick) ?? 'foto_perfil/perfil.png';
} catch (RuntimeException $error) {
    alerta($error->getMessage(), 'error', 'us');
}

$hash = password_hash($pass1, PASSWORD_DEFAULT);
$correo = $correo === '' ? null : $correo;

$ins = $con->prepare('INSERT INTO usuario (nick, nombre, pass, correo, nivel, bloqueo, foto) VALUES (?, ?, ?, ?, ?, 1, ?)');
$ins->bind_param('ssssss', $nick, $nombre, $hash, $correo, $nivel, $foto);

if ($ins->execute()) {
    alerta('El usuario ha sido registrado', 'success', 'us');
}
alerta('El usuario no pudo ser registrado', 'error', 'us');
