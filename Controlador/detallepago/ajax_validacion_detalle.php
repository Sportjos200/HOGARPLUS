<?php
// AJAX: indica si existe un numero de detalle de cobro.
// PROPIETARIO ve cualquiera, ENCARGADO los de sus inquilinos, INQUILINO solo los suyos.
require_once __DIR__ . '/../../conexion/conexion.php';

$detalle = (int) ($_POST['detalle'] ?? 0);
$nivel = $_SESSION['nivel'];
$yo = usuario_id();

$sel = $con->prepare("SELECT d.idDetallePago, d.meses, d.subtotal, u.Nombre AS unidad, p.fechaPago
    FROM detallepago d
    JOIN pago p ON p.idPago = d.IdPago
    JOIN inquilino i ON i.idInquilino = p.IdInquilino
    JOIN unidad u ON u.idUnidad = d.IdUnidad
    WHERE d.idDetallePago = ?
      AND (? = 'PROPIETARIO'
           OR (? = 'ENCARGADO' AND i.idEncargado = ?)
           OR (? = 'INQUILINO' AND i.idUsuario = ?))");
$sel->bind_param('issisi', $detalle, $nivel, $nivel, $yo, $nivel, $yo);
$sel->execute();
$f = $sel->get_result()->fetch_assoc();

if ($f) {
    echo "<label style='color:red;'>El detalle de cobro ya existe</label><br>"
        . '<span>' . e($f['unidad']) . ' - ' . (int) $f['meses'] . ' mes(es) - '
        . e(soles($f['subtotal'])) . ' - ' . e(fecha_dmy($f['fechaPago'])) . '</span>';
} else {
    echo "<label style='color:green;'>El detalle de cobro esta disponible</label>";
}
