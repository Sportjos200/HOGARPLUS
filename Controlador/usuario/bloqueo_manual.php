<?php
// Bloquear o desbloquear el acceso de un usuario (solo PROPIETARIO).
// En la tabla usuario: bloqueo = 1 puede entrar, bloqueo = 0 bloqueado.
require_once __DIR__ . '/../../conexion/conexion.php';
requerir_nivel(['PROPIETARIO']);
exigir_post_csrf('us');

$id = (int) ($_POST['id'] ?? 0);

if ($id === usuario_id()) {
    alerta('No puedes bloquear tu propio usuario', 'error', 'us');
}

$up = $con->prepare('UPDATE usuario SET bloqueo = IF(bloqueo = 1, 0, 1) WHERE idUsuario = ?');
$up->bind_param('i', $id);

if (!$up->execute() || $up->affected_rows !== 1) {
    alerta('No se pudo cambiar el bloqueo del usuario', 'error', 'us');
}

$sel = $con->prepare('SELECT bloqueo FROM usuario WHERE idUsuario = ?');
$sel->bind_param('i', $id);
$sel->execute();
$bloqueo = (int) $sel->get_result()->fetch_assoc()['bloqueo'];

alerta($bloqueo === 1 ? 'El usuario ha sido desbloqueado' : 'El usuario ha sido bloqueado', 'success', 'us');
