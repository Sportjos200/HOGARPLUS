<?php
require_once __DIR__ . '/../../extend/permiso.php';
requerir_nivel(['PROPIETARIO', 'ENCARGADO']);
include __DIR__ . '/../../extend/header.php';

// Opciones del estado de una unidad, con la actual seleccionada.
function opciones_estado(string $actual = ''): string
{
    $html = '';
    foreach (ESTADOS_UNIDAD as $estado) {
        $html .= '<option value="' . $estado . '"' . ($estado === $actual ? ' selected' : '') . '>' . $estado . '</option>';
    }
    return $html;
}
?>
<div class="row">
  <div class="col s12">
    <div class="card">
      <div class="card-content">
        <span class="card-title">ALTA DE UNIDADES (CUARTOS, DEPARTAMENTOS O TIENDAS)</span>
        <form class="form" action="../../Controlador/unidad/ins_unidad.php" method="post" autocomplete="off">
          <?php echo csrf_campo(); ?>
          <div class="input-field">
            <input type="text" name="Nombre" id="unidad" maxlength="100" required onblur="may(this.value, this.id)">
            <label for="unidad">Nombre de la unidad (ej. CUARTO 101):</label>
          </div>
          <div class="verificar"></div>
          <div class="input-field">
            <input type="text" name="Inmueble" id="Inmueble" maxlength="150" required onblur="may(this.value, this.id)">
            <label for="Inmueble">Inmueble (nombre y direccion):</label>
          </div>
          <label for="Estado">Estado:</label>
          <select class="browser-default" name="Estado" id="Estado" required>
            <?php echo opciones_estado('LIBRE'); ?>
          </select>
          <div class="input-field">
            <input type="number" name="Precio" id="Precio" min="0" step="0.01" required>
            <label for="Precio">Monto del alquiler mensual (S/):</label>
          </div>
          <button type="submit" class="btn black">Guardar <i class="material-icons">send</i></button>
        </form>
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
<?php $unidades = $con->query('SELECT * FROM unidad ORDER BY Inmueble, Nombre')->fetch_all(MYSQLI_ASSOC); ?>
<div class="row">
  <div class="col s12">
    <div class="card">
      <div class="card-content">
        <span class="card-title">Unidades (<?php echo count($unidades); ?>)</span>
        <p class="grey-text">Puedes editar los datos directamente en la tabla y pulsar <i class="material-icons tiny">repeat</i> para guardar.</p>
        <table class="responsive-table">
          <thead><tr><th>ID</th><th>Unidad</th><th>Inmueble</th><th>Estado</th><th>Alquiler (S/)</th><th>Guardar</th><th>Eliminar</th></tr></thead>
          <tbody>
          <?php foreach ($unidades as $f) { $id = (int) $f['idUnidad']; ?>
            <tr>
              <td><?php echo $id; ?></td>
              <td><input type="text" name="Nombre" value="<?php echo e($f['Nombre']); ?>" form="editar_<?php echo $id; ?>" maxlength="100" required></td>
              <td><input type="text" name="Inmueble" value="<?php echo e($f['Inmueble']); ?>" form="editar_<?php echo $id; ?>" maxlength="150" required></td>
              <td>
                <select class="browser-default" name="Estado" form="editar_<?php echo $id; ?>" required>
                  <?php echo opciones_estado($f['Estado']); ?>
                </select>
              </td>
              <td><input type="number" name="Precio" value="<?php echo e($f['precio']); ?>" form="editar_<?php echo $id; ?>" min="0" step="0.01" required></td>
              <td>
                <form id="editar_<?php echo $id; ?>" action="../../Controlador/unidad/up_unidad.php" method="post">
                  <?php echo csrf_campo(); ?>
                  <input type="hidden" name="id" value="<?php echo $id; ?>">
                  <button type="submit" class="btn-floating" title="Guardar cambios"><i class="material-icons">repeat</i></button>
                </form>
              </td>
              <td>
                <form action="../../Controlador/unidad/eliminar_unidad.php" method="post">
                  <?php echo csrf_campo(); ?>
                  <input type="hidden" name="id" value="<?php echo $id; ?>">
                  <button type="submit" class="btn-floating red js-confirmar"
                    data-titulo="¿Eliminar la unidad <?php echo e($f['Nombre']); ?>?" data-texto="Al eliminarla no podra recuperarla" data-boton="Si, eliminarla">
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
