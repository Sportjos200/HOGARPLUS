<?php
// Formulario de registro de cobro, compartido por Vista/pago/index.php
// y cobros/alta_cobros.php. Variables esperadas:
//   $con, $inquilinos (lista de inquilinos que se pueden cobrar), $seleccionado (id o 0).
$unidades = $con->query('SELECT idUnidad, Nombre, Inmueble, Estado, precio FROM unidad ORDER BY Inmueble, Nombre')->fetch_all(MYSQLI_ASSOC);
$accionCobro = BASE_URL . '/Controlador/pago/ins_pagos.php';
?>
<form action="<?php echo e($accionCobro); ?>" method="post" autocomplete="off">
  <?php echo csrf_campo(); ?>
  <h5 class="center"><b>DATOS GENERALES DEL COBRO</b></h5>
  <div class="row">
    <div class="col s12 m4">
      <label for="inq">Inquilino</label>
      <select class="browser-default" id="inq" name="inq" required>
        <option value="" disabled <?php echo $seleccionado ? '' : 'selected'; ?>>SELECCIONA UN INQUILINO</option>
        <?php foreach ($inquilinos as $inq) { ?>
          <option value="<?php echo (int) $inq['idInquilino']; ?>" <?php echo (int) $inq['idInquilino'] === $seleccionado ? 'selected' : ''; ?>>
            <?php echo e($inq['idInquilino'] . ' - ' . $inq['Apellido'] . ' ' . $inq['Nombre'] . ' (DNI ' . $inq['dni'] . ')'); ?>
          </option>
        <?php } ?>
      </select>
    </div>
    <div class="col s12 m4">
      <label for="fecha_registro">Fecha del cobro</label>
      <input type="date" name="fecha_registro" id="fecha_registro" value="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d'); ?>" required>
    </div>
    <div class="col s12 m4">
      <label for="medio">Medio de pago</label>
      <select class="browser-default" id="medio" name="medio" required>
        <option value="" disabled selected>SELECCIONA MEDIO DE PAGO</option>
        <?php foreach (MEDIOS_PAGO as $medio) { ?>
          <option value="<?php echo $medio; ?>"><?php echo $medio; ?></option>
        <?php } ?>
      </select>
    </div>
  </div>

  <h5 class="center"><b>DETALLE DEL COBRO</b></h5>
  <div class="row">
    <div class="col s12 m3">
      <label for="uni">Unidad</label>
      <select class="browser-default" id="uni" name="uni" required>
        <option value="" disabled selected>SELECCIONAR UNIDAD</option>
        <?php foreach ($unidades as $u) { ?>
          <option value="<?php echo (int) $u['idUnidad']; ?>" data-precio="<?php echo e($u['precio']); ?>">
            <?php echo e($u['Nombre'] . ' - ' . $u['Inmueble'] . ' (' . $u['Estado'] . ')'); ?>
          </option>
        <?php } ?>
      </select>
    </div>
    <div class="col s12 m3">
      <label for="precio">Alquiler mensual (S/)</label>
      <input id="precio" readonly>
    </div>
    <div class="col s12 m3">
      <label for="meses">Meses que paga</label>
      <input type="number" name="meses" id="meses" min="1" max="24" value="1" required>
    </div>
    <div class="col s12 m3">
      <label for="total">Total (S/)</label>
      <input type="text" id="total" readonly>
    </div>
  </div>
  <div class="center">
    <button type="submit" class="btn">Registrar cobro <i class="material-icons right">send</i></button>
  </div>
</form>
