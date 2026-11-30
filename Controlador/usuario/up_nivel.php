<?php
// Cambiar el nivel de un usuario (solo PROPIETARIO).
require_once __DIR__ . '/../../conexion/conexion.php';
requerir_nivel(['PROPIETARIO']);
exigir_post_csrf('us');

$id = (int) ($_POST['id'] ?? 0);
$nivel = (string) ($_POST['nivel'] ?? '');

if (!in_array($nivel, NIVELES_VALIDOS, true)) {
    alerta('El nivel no es valido', 'error', 'us');
}
if ($id === usuario_id()) {
    alerta('No puedes cambiar tu propio nivel', 'error', 'us');
}

$up = $con->prepare('UPDATE usuario SET nivel = ? WHERE idUsuario = ?');
$up->bind_param('si', $nivel, $id);

if ($up->execute() && $up->affected_rows >= 0) {
    alerta('Nivel actualizado', 'success', 'us');
}
alerta('El nivel del usuario no pudo ser actualizado', 'error', 'us');
