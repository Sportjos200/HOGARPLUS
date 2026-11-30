<?php
// Eliminar un usuario (solo PROPIETARIO).
// Sus inquilinos quedan sin encargado (ON DELETE SET NULL), no se pierden.
require_once __DIR__ . '/../../conexion/conexion.php';
requerir_nivel(['PROPIETARIO']);
exigir_post_csrf('us');

$id = (int) ($_POST['id'] ?? 0);

if ($id === usuario_id()) {
    alerta('No puedes eliminar tu propio usuario', 'error', 'us');
}

$del = $con->prepare('DELETE FROM usuario WHERE idUsuario = ?');
$del->bind_param('i', $id);

if ($del->execute() && $del->affected_rows === 1) {
    alerta('Usuario eliminado', 'success', 'us');
}
alerta('El usuario no pudo ser eliminado', 'error', 'us');
