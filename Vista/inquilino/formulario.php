<?php
// Formulario de inquilino compartido por el alta (index.php) y la edicion (editar_inquilino.php).
// Variables esperadas: $f (datos del inquilino o []), $cuentas (cuentas INQUILINO libres), $accion.
$f = $f ?? [];
?>
<form class="form" action="<?php echo e($accion); ?>" method="post" autocomplete="off">
  <?php echo csrf_campo(); ?>
  <input type="hidden" name="id" id="id_inquilino" value="<?php echo (int) ($f['idInquilino'] ?? 0); ?>">
  <div class="row">
    <div class="input-field col s12 m6">
      <input type="text" name="nombre" id="nombre" value="<?php echo e($f['Nombre'] ?? ''); ?>" required maxlength="100" onblur="may(this.value, this.id)">
      <label for="nombre">Nombre</label>
    </div>
    <div class="input-field col s12 m6">
      <input type="text" name="apellido" id="apellido" value="<?php echo e($f['Apellido'] ?? ''); ?>" required maxlength="100" onblur="may(this.value, this.id)">
      <label for="apellido">Apellido</label>
    </div>
  </div>
  <div class="row">
    <div class="input-field col s12 m4">
      <input type="text" name="dni" id="dni" value="<?php echo e($f['dni'] ?? ''); ?>" required pattern="[0-9]{8}" maxlength="8" title="EL DNI DEBE TENER 8 NUMEROS">
      <label for="dni">DNI</label>
      <div class="verificar_inquilino"></div>
    </div>
    <div class="col s12 m4">
      <label for="fecha">Fecha de inicio del alquiler</label>
      <input type="date" name="fecha" id="fecha" value="<?php echo e($f['fechaIngreso'] ?? ''); ?>" required>
    </div>
    <div class="input-field col s12 m4">
      <input type="text" name="celular" id="celular" value="<?php echo e($f['Celular'] ?? ''); ?>" pattern="9[0-9]{8}" maxlength="9" title="9 NUMEROS, EMPIEZA CON 9">
      <label for="celular">Celular</label>
    </div>
  </div>
  <div class="row">
    <div class="col s12 m6">
      <label for="idUsuario">Cuenta de acceso del inquilino (opcional)</label>
      <select class="browser-default" name="idUsuario" id="idUsuario">
        <option value="0">SIN CUENTA</option>
        <?php foreach ($cuentas as $cuenta) { ?>
          <option value="<?php echo (int) $cuenta['idUsuario']; ?>" <?php echo (int) ($f['idUsuario'] ?? 0) === (int) $cuenta['idUsuario'] ? 'selected' : ''; ?>>
            <?php echo e($cuenta['nick'] . ' - ' . $cuenta['nombre']); ?>
          </option>
        <?php } ?>
      </select>
      <span class="helper-text grey-text">Con una cuenta de nivel INQUILINO, el inquilino puede ver sus cobros en "MIS COBROS".</span>
    </div>
  </div>
  <button type="submit" class="btn">Guardar <i class="material-icons right">send</i></button>
</form>
