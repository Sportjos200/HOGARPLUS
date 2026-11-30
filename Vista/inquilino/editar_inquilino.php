<?php
require_once __DIR__ . '/../../extend/permiso.php';
requerir_nivel(['PROPIETARIO', 'ENCARGADO']);
include __DIR__ . '/../../extend/header.php';
require_once __DIR__ . '/../../Controlador/inquilino/validar_inquilino.php';

$id = (int) ($_GET['id'] ?? 0);
$f = inquilino_gestionable($con, $id);
$cuentas = cuentas_inquilino_libres($con, $id);
$accion = '../../Controlador/inquilino/up_inquilinos.php';
?>
<div class="row">
  <div class="col s12">
    <div class="card">
      <div class="card-content">
        <span class="card-title">Editar inquilino</span>
        <?php if (!$f) { ?>
          <p>El inquilino no existe o no tienes permiso para editarlo.</p>
          <a href="index.php" class="btn">Volver</a>
        <?php } else {
          include __DIR__ . '/formulario.php'; ?>
          <a href="index.php" class="btn-flat">Cancelar</a>
        <?php } ?>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../../extend/scripts.php'; ?>
