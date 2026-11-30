<?php
// Cambiar la contraseña del usuario que inicio sesion.
require_once __DIR__ . '/../../conexion/conexion.php';
exigir_post_csrf('pe', 'perfil');

$actual = (string) ($_POST['actual'] ?? '');
$pass1 = (string) ($_POST['pass1'] ?? '');
$pass2 = (string) ($_POST['pass2'] ?? '');

if ($pass1 !== $pass2) {
    alerta('Las contraseñas no coinciden', 'error', 'pe', 'perfil');
}
if (!preg_match('/^[A-Za-z0-9]{8,15}$/', $pass1)) {
    alerta('La contraseña debe tener entre 8 y 15 letras o numeros', 'error', 'pe', 'perfil');
}

// Se pide la contraseña actual para que nadie la cambie desde una sesion abierta ajena.
$yo = usuario_id();
$sel = $con->prepare('SELECT pass FROM usuario WHERE idUsuario = ?');
$sel->bind_param('i', $yo);
$sel->execute();
$hash = (string) ($sel->get_result()->fetch_assoc()['pass'] ?? '');
if (!password_verify($actual, $hash)) {
    alerta('La contraseña actual no es correcta', 'error', 'pe', 'perfil');
}

$nuevo = password_hash($pass1, PASSWORD_DEFAULT);
$up = $con->prepare('UPDATE usuario SET pass = ? WHERE idUsuario = ?');
$up->bind_param('si', $nuevo, $yo);
$up->execute();

alerta('Contraseña actualizada', 'success', 'pe', 'perfil');
