<?php
// Modificar una unidad.
require_once __DIR__ . '/../../conexion/conexion.php';
require_once __DIR__ . '/validar_unidad.php';
requerir_nivel(['PROPIETARIO', 'ENCARGADO']);
exigir_post_csrf('uni');

$id = (int) ($_POST['id'] ?? 0);
$u = leer_unidad_post();

try {
    $up = $con->prepare('UPDATE unidad SET Nombre = ?, Inmueble = ?, Estado = ?, precio = ? WHERE idUnidad = ?');
    $up->bind_param('sssdi', $u['Nombre'], $u['Inmueble'], $u['Estado'], $u['precio'], $id);
    $up->execute();
} catch (mysqli_sql_exception $error) {
    if ($error->getCode() === 1062) {
        alerta('Ya existe una unidad con ese nombre en ese inmueble', 'error', 'uni');
    }
    throw $error;
}

alerta('Registro actualizado', 'success', 'uni');
