<?php
// MIS COBROS: el inquilino ve los cobros de alquiler registrados a su nombre.
require_once __DIR__ . '/../../extend/permiso.php';
requerir_nivel(['INQUILINO']);
include __DIR__ . '/../../extend/header.php';

$yo = usuario_id();
$sel = $con->prepare('SELECT idInquilino, Nombre, Apellido, dni, fechaIngreso FROM inquilino WHERE idUsuario = ?');
$sel->bind_param('i', $yo);
$sel->execute();
$inquilino = $sel->get_result()->fetch_assoc();

$cobros = [];
if ($inquilino) {
    $sel = $con->prepare('SELECT p.idPago, p.fechaPago, p.medioPago, p.total, d.meses, d.precio, u.Nombre AS unidad, u.Inmueble
        FROM pago p
        LEFT JOIN detallepago d ON d.IdPago = p.idPago
        LEFT JOIN unidad u ON u.idUnidad = d.IdUnidad
        WHERE p.IdInquilino = ?
        ORDER BY p.fechaPago DESC, p.idPago DESC');
    $sel->bind_param('i', $inquilino['idInquilino']);
    $sel->execute();
    $cobros = $sel->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<div class="row">
  <div class="col s12">
    <div class="card">
      <div class="card-content">
        <span class="card-title">MIS COBROS DE ALQUILER</span>
        <?php if (!$inquilino) { ?>
          <p>Tu cuenta todavia no esta vinculada a un inquilino. Pide al propietario o encargado que la asigne.</p>
        <?php } else { ?>
          <p>
            <b><?php echo e($inquilino['Nombre'] . ' ' . $inquilino['Apellido']); ?></b>
            - DNI <?php echo e($inquilino['dni']); ?>
            - Inquilino desde <?php echo e(fecha_dmy($inquilino['fechaIngreso'])); ?>
          </p>
          <p>Total pagado: <b><?php echo e(soles(array_sum(array_column($cobros, 'total')))); ?></b> en <?php echo count($cobros); ?> cobro(s).</p>
          <table class="responsive-table">
            <thead>
              <tr><th>N°</th><th>Fecha</th><th>Unidad</th><th>Inmueble</th><th>Meses</th><th>Alquiler</th><th>Total</th><th>Medio</th></tr>
            </thead>
            <tbody>
            <?php foreach ($cobros as $f) { ?>
              <tr>
                <td><?php echo (int) $f['idPago']; ?></td>
                <td><?php echo e(fecha_dmy($f['fechaPago'])); ?></td>
                <td><?php echo e($f['unidad'] ?? '-'); ?></td>
                <td><?php echo e($f['Inmueble'] ?? '-'); ?></td>
                <td><?php echo e($f['meses'] ?? '-'); ?></td>
                <td><?php echo $f['precio'] !== null ? e(soles($f['precio'])) : '-'; ?></td>
                <td><b><?php echo e(soles($f['total'])); ?></b></td>
                <td><?php echo e($f['medioPago'] ?? '-'); ?></td>
              </tr>
            <?php } ?>
            <?php if (!$cobros) { ?>
              <tr><td colspan="8">Aun no tienes cobros registrados.</td></tr>
            <?php } ?>
            </tbody>
          </table>
        <?php } ?>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../../extend/scripts.php'; ?>
