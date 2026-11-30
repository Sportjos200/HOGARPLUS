<?php
// Eliminar un inquilino junto con sus cobros y detalles (en una transaccion).
require_once __DIR__ . '/../../conexion/conexion.php';
require_once __DIR__ . '/validar_inquilino.php';
requerir_nivel(['PROPIETARIO', 'ENCARGADO']);
exigir_post_csrf('inq');

$id = (int) ($_POST['id'] ?? 0);
if (!inquilino_gestionable($con, $id)) {
    alerta('No puedes eliminar este inquilino', 'error', 'inq');
}

$con->begin_transaction();
try {
    // detallepago se borra solo con su pago (ON DELETE CASCADE).
    foreach (['DELETE FROM pago WHERE IdInquilino = ?', 'DELETE FROM inquilino WHERE idInquilino = ?'] as $sql) {
        $del = $con->prepare($sql);
        $del->bind_param('i', $id);
        $del->execute();
    }
    $con->commit();
} catch (Throwable $error) {
    $con->rollback();
    error_log('Error al eliminar inquilino: ' . $error->getMessage());
    alerta('No se pudo eliminar el inquilino. No se guardaron cambios.', 'error', 'inq');
}

alerta('Inquilino eliminado junto con sus cobros', 'success', 'inq');
