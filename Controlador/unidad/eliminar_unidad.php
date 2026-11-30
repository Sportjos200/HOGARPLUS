<?php
// Eliminar una unidad. No se permite si ya tiene cobros registrados.
require_once __DIR__ . '/../../conexion/conexion.php';
requerir_nivel(['PROPIETARIO', 'ENCARGADO']);
exigir_post_csrf('uni');

$id = (int) ($_POST['id'] ?? 0);

try {
    $del = $con->prepare('DELETE FROM unidad WHERE idUnidad = ?');
    $del->bind_param('i', $id);
    $del->execute();
} catch (mysqli_sql_exception $error) {
    if ($error->getCode() === 1451) {
        alerta('No se puede eliminar: la unidad tiene cobros registrados', 'error', 'uni');
    }
    throw $error;
}

if ($del->affected_rows === 1) {
    alerta('Registro eliminado', 'success', 'uni');
}
alerta('La unidad ya no existe', 'error', 'uni');
