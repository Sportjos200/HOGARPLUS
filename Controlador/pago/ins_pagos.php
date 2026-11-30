<?php
// Registrar un cobro de alquiler: guarda la cabecera (pago) y su detalle
// (detallepago) en una sola transaccion. El total se calcula en el servidor
// con el precio actual de la unidad, no con lo que envia el navegador.
require_once __DIR__ . '/../../conexion/conexion.php';
require_once __DIR__ . '/../inquilino/validar_inquilino.php';
requerir_nivel(['PROPIETARIO', 'ENCARGADO']);
exigir_post_csrf('pag');

$idInquilino = (int) ($_POST['inq'] ?? 0);
$idUnidad = (int) ($_POST['uni'] ?? 0);
$meses = (int) ($_POST['meses'] ?? 0);
$fecha = trim((string) ($_POST['fecha_registro'] ?? ''));
$medio = (string) ($_POST['medio'] ?? '');

if (!inquilino_gestionable($con, $idInquilino)) {
    alerta('El inquilino no existe o no tienes permiso para cobrarle', 'error', 'pag');
}
if ($meses < 1 || $meses > 24) {
    alerta('Los meses deben estar entre 1 y 24', 'error', 'pag');
}
if (fecha_valida($fecha) === null || $fecha > date('Y-m-d')) {
    alerta('La fecha del cobro no es valida (no puede ser futura)', 'error', 'pag');
}
if (!in_array($medio, MEDIOS_PAGO, true)) {
    alerta('El medio de pago no es valido', 'error', 'pag');
}

$sel = $con->prepare('SELECT Nombre, precio FROM unidad WHERE idUnidad = ?');
$sel->bind_param('i', $idUnidad);
$sel->execute();
$unidad = $sel->get_result()->fetch_assoc();
if (!$unidad) {
    alerta('La unidad no existe', 'error', 'pag');
}

$precio = (float) $unidad['precio'];
$subtotal = round($precio * $meses, 2);
$descripcion = $unidad['Nombre'] . ' - ' . $meses . ($meses === 1 ? ' MES' : ' MESES');

$con->begin_transaction();
try {
    $ins = $con->prepare('INSERT INTO pago (fechaPago, Descripcion, IdInquilino, medioPago, total) VALUES (?, ?, ?, ?, ?)');
    $ins->bind_param('ssisd', $fecha, $descripcion, $idInquilino, $medio, $subtotal);
    $ins->execute();
    $idPago = $con->insert_id;

    $det = $con->prepare('INSERT INTO detallepago (IdPago, IdUnidad, meses, precio, subtotal) VALUES (?, ?, ?, ?, ?)');
    $det->bind_param('iiidd', $idPago, $idUnidad, $meses, $precio, $subtotal);
    $det->execute();

    $con->commit();
} catch (Throwable $error) {
    $con->rollback();
    error_log('Error al registrar cobro: ' . $error->getMessage());
    alerta('No se pudo registrar el cobro. No se guardaron cambios.', 'error', 'pag');
}

alerta('Cobro N° ' . $idPago . ' registrado por ' . soles($subtotal), 'success', 'pag');
