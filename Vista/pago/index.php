<?php
require_once __DIR__ . '/../../extend/permiso.php';
requerir_nivel(['PROPIETARIO', 'ENCARGADO']);
include __DIR__ . '/../../extend/header.php';
require_once __DIR__ . '/../../Controlador/inquilino/validar_inquilino.php';

$inquilinos = inquilinos_gestionables($con);
$seleccionado = 0;
?>
<div class="row">
  <div class="col s12">
    <div class="card">
      <div class="card-content">
        <span class="card-title">REGISTRO DE COBROS DE ALQUILER</span>
        <?php if (!$inquilinos) { ?>
          <p>Todavia no tienes inquilinos. <a href="../inquilino/index.php">Registra uno primero</a>.</p>
        <?php } else {
          include __DIR__ . '/form_cobro.php';
        } ?>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col s12">
    <nav class="brown lighten-3">
      <div class="nav-wrapper">
        <div class="input-field">
          <input type="search" id="buscar" autocomplete="off">
          <label for="buscar"><i class="material-icons">search</i></label>
          <i class="material-icons">close</i>
        </div>
      </div>
    </nav>
  </div>
</div>

<?php
$propietario = es_propietario() ? 1 : 0;
$yo = usuario_id();
$sel = $con->prepare("SELECT p.idPago, p.fechaPago, p.medioPago, p.total,
        i.Nombre, i.Apellido, i.dni,
        d.meses, d.precio, u.Nombre AS unidad
    FROM pago p
    JOIN inquilino i ON i.idInquilino = p.IdInquilino
    LEFT JOIN detallepago d ON d.IdPago = p.idPago
    LEFT JOIN unidad u ON u.idUnidad = d.IdUnidad
    WHERE ? = 1 OR i.idEncargado = ?
    ORDER BY p.fechaPago DESC, p.idPago DESC");
$sel->bind_param('ii', $propietario, $yo);
$sel->execute();
$cobros = $sel->get_result()->fetch_all(MYSQLI_ASSOC);
$suma = array_sum(array_column($cobros, 'total'));
?>
<div class="row">
  <div class="col s12">
    <div class="card">
      <div class="card-content">
        <span class="card-title">Cobros (<?php echo count($cobros); ?>) - Total cobrado: <?php echo e(soles($suma)); ?></span>
        <table class="responsive-table">
          <thead>
            <tr><th>N°</th><th>Fecha</th><th>Inquilino</th><th>DNI</th><th>Unidad</th><th>Meses</th><th>Alquiler</th><th>Total</th><th>Medio</th><th>Eliminar</th></tr>
          </thead>
          <tbody>
          <?php foreach ($cobros as $f) { ?>
            <tr>
              <td><?php echo (int) $f['idPago']; ?></td>
              <td><?php echo e(fecha_dmy($f['fechaPago'])); ?></td>
              <td><?php echo e($f['Apellido'] . ' ' . $f['Nombre']); ?></td>
              <td><?php echo e($f['dni']); ?></td>
              <td><?php echo e($f['unidad'] ?? '-'); ?></td>
              <td><?php echo e($f['meses'] ?? '-'); ?></td>
              <td><?php echo $f['precio'] !== null ? e(soles($f['precio'])) : '-'; ?></td>
              <td><b><?php echo e(soles($f['total'])); ?></b></td>
              <td><?php echo e($f['medioPago'] ?? '-'); ?></td>
              <td>
                <form action="../../Controlador/pago/eliminar_pago.php" method="post">
                  <?php echo csrf_campo(); ?>
                  <input type="hidden" name="id" value="<?php echo (int) $f['idPago']; ?>">
                  <button type="submit" class="btn-floating red js-confirmar"
                    data-titulo="¿Eliminar el cobro N° <?php echo (int) $f['idPago']; ?>?" data-texto="Se eliminara el cobro y su detalle. No podra recuperarlo." data-boton="Si, eliminarlo">
                    <i class="material-icons">clear</i>
                  </button>
                </form>
              </td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../../extend/scripts.php'; ?>
