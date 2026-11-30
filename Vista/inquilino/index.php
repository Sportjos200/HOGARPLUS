<?php
require_once __DIR__ . '/../../extend/permiso.php';
requerir_nivel(['PROPIETARIO', 'ENCARGADO']);
include __DIR__ . '/../../extend/header.php';
require_once __DIR__ . '/../../Controlador/inquilino/validar_inquilino.php';

$cuentas = cuentas_inquilino_libres($con);
$accion = '../../Controlador/inquilino/ins_inquilinos.php';
$f = [];
?>
<div class="row">
  <div class="col s12">
    <div class="card">
      <div class="card-content">
        <span class="card-title">Alta de inquilinos</span>
        <?php include __DIR__ . '/formulario.php'; ?>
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
// PROPIETARIO ve todos los inquilinos; ENCARGADO solo los que registro.
$propietario = es_propietario() ? 1 : 0;
$yo = usuario_id();
$sel = $con->prepare("SELECT i.*, e.nombre AS encargado, c.nick AS cuenta
    FROM inquilino i
    LEFT JOIN usuario e ON e.idUsuario = i.idEncargado
    LEFT JOIN usuario c ON c.idUsuario = i.idUsuario
    WHERE ? = 1 OR i.idEncargado = ?
    ORDER BY i.Apellido, i.Nombre");
$sel->bind_param('ii', $propietario, $yo);
$sel->execute();
$inquilinos = $sel->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<div class="row">
  <div class="col s12">
    <div class="card">
      <div class="card-content">
        <span class="card-title">Inquilinos (<?php echo count($inquilinos); ?>)</span>
        <table class="responsive-table">
          <thead>
            <tr>
              <th>Nombre</th>
              <th>Apellido</th>
              <th>DNI</th>
              <th>Inicio</th>
              <th>Celular</th>
              <th>Estado</th>
              <th>Cuenta</th>
              <th>Registrado por</th>
              <th>Cobrar</th>
              <th>Editar</th>
              <th>Eliminar</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($inquilinos as $f) { $id = (int) $f['idInquilino']; ?>
            <tr>
              <td><?php echo e($f['Nombre']); ?></td>
              <td><?php echo e($f['Apellido']); ?></td>
              <td><?php echo e($f['dni']); ?></td>
              <td><?php echo e(fecha_dmy($f['fechaIngreso'])); ?></td>
              <td><?php echo e($f['Celular']); ?></td>
              <td><?php echo (int) $f['bloqueo'] === 1 ? '<span class="red-text">BLOQUEADO</span>' : 'ACTIVO'; ?></td>
              <td><?php echo e($f['cuenta'] ?? '-'); ?></td>
              <td><?php echo e($f['encargado'] ?? 'SIN ENCARGADO'); ?></td>
              <td><a href="../../cobros/alta_cobros.php?id=<?php echo $id; ?>" class="btn-floating green" title="Registrar cobro"><i class="material-icons">add</i></a></td>
              <td><a href="editar_inquilino.php?id=<?php echo $id; ?>" class="btn-floating blue" title="Editar"><i class="material-icons">loop</i></a></td>
              <td>
                <form action="../../Controlador/inquilino/eliminar_inquilino.php" method="post">
                  <?php echo csrf_campo(); ?>
                  <input type="hidden" name="id" value="<?php echo $id; ?>">
                  <button type="submit" class="btn-floating red js-confirmar"
                    data-titulo="¿Eliminar a <?php echo e($f['Nombre'] . ' ' . $f['Apellido']); ?>?" data-texto="Tambien se eliminaran todos sus cobros. No podra recuperarlos." data-boton="Si, eliminarlo">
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
