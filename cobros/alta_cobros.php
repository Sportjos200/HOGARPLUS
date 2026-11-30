<?php
// Registrar un cobro para un inquilino concreto (boton "Cobrar" de la lista de inquilinos).
require_once __DIR__ . '/../extend/permiso.php';
requerir_nivel(['PROPIETARIO', 'ENCARGADO']);
include __DIR__ . '/../extend/header.php';
require_once __DIR__ . '/../Controlador/inquilino/validar_inquilino.php';

$id = (int) ($_GET['id'] ?? 0);
$inquilino = inquilino_gestionable($con, $id);
?>
<div class="row">
  <div class="col s12">
    <div class="card">
      <div class="card-content">
        <?php if (!$inquilino) { ?>
          <span class="card-title">Inquilino no disponible</span>
          <p>El inquilino no existe o no tienes permiso para cobrarle.</p>
          <a href="<?php echo BASE_URL; ?>/Vista/inquilino/index.php" class="btn">Volver</a>
        <?php } else { ?>
          <span class="card-title">Registro del cobro de alquiler de: <?php echo e($inquilino['Nombre'] . ' ' . $inquilino['Apellido']); ?></span>
          <?php if ((int) $inquilino['bloqueo'] === 1) { ?>
            <p class="red-text">Atencion: este inquilino esta BLOQUEADO por su fecha de ingreso.</p>
          <?php }
          $inquilinos = [$inquilino];
          $seleccionado = $id;
          include __DIR__ . '/../Vista/pago/form_cobro.php';
        } ?>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../extend/scripts.php'; ?>
