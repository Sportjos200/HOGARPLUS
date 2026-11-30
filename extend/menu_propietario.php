<nav>
  <a href="" data-activates="menu" class="button-collapse"><i class="material-icons">menu</i></a>
</nav>

<ul id="menu" class="side-nav fixed grey lighten-4">
  <li>
    <div class="userView">
      <div class="background">
        <img src="<?php echo BASE_URL; ?>/Vista/img/sis.png" class="system-logo">
      </div>
      <a href="<?php echo BASE_URL; ?>/perfil/index.php"><img src="<?php echo BASE_URL; ?>/Vista/usuario/<?php echo e($_SESSION['foto']) ?>" class="circle" alt=""></a>
      <br>
      <br>
      <br>
      <a href="<?php echo BASE_URL; ?>/perfil/perfil.php" class="green-text"><?php echo e($_SESSION['nombre']) ?></a>
      <a href="" class="green-text"><?php echo e($_SESSION['correo']) ?></a>
    
    </div>
  </li>

  <li>
    <a href="<?php echo BASE_URL; ?>/inicio/"><i class="material-icons">home</i> INICIO</a>
  </li>
  <li><div class="divider"></div></li>

<?php
  // Ejercicios que aparecen en los dos desplegables (carpeta => titulo)
  $ejercicios = array(
      'mayor'            => 'MAYOR DE 3 NUMEROS',
      'divisible2'       => 'DIVISIBLE POR 2',
      'vocales'          => 'VOCALES DE UNA FRASE',
      'divisible2357'    => 'DIVISIBLE POR 2, 3, 5 O 7',
      'divisiblecuales'   => 'DIVISIBLE POR CUALES',
      'divisores'        => 'DIVISORES DE UN NUMERO',
      'divisorescomunes' => 'DIVISORES COMUNES',
      'primo'            => 'NUMERO PRIMO'
  );
?>

  <!-- SECCIÓN: OPERACIONES -->
  <li>
    <ul class="collapsible collapsible-accordion">
      <li>
        <a class="collapsible-header">
          <i class="material-icons">assignment</i>CONSULTAS
          <i class="material-icons right">arrow_drop_down</i>
        </a>
        <div class="collapsible-body">
          <ul>
            <li><a href="<?php echo BASE_URL; ?>/Vista/usuario/index.php"><i class="material-icons">perm_identity</i>ALTA USUARIO</a></li>
            <li><div class="divider"></div></li>
            <li><a href="<?php echo BASE_URL; ?>/Vista/unidad/index.php"><i class="material-icons">home</i>ALTA UNIDAD (INMUEBLE)</a></li>
            <li><div class="divider"></div></li>
            <li><a href="<?php echo BASE_URL; ?>/Vista/unidad1/index.php"><i class="material-icons">home</i>VALIDAR UNIDAD</a></li>
            <li><div class="divider"></div></li>
            <li><a href="<?php echo BASE_URL; ?>/Vista/inquilino/index.php"><i class="material-icons">person</i>ALTA INQUILINO</a></li>
            <li><div class="divider"></div></li>
            <li><a href="<?php echo BASE_URL; ?>/Vista/pago/index.php"><i class="material-icons">payment</i>COBROS DE ALQUILER</a></li>
            <li><div class="divider"></div></li>
            <li><a href="<?php echo BASE_URL; ?>/Vista/detallepago/index.php"><i class="material-icons">reorder</i>DETALLE DE COBRO</a></li>
            <li><div class="divider"></div></li>
          </ul>
        </div>
      </li>
    </ul>
  </li>

  <li><div class="divider"></div></li>

  <!-- SECCIÓN: OPERACIONES AJAX -->
  <li>
    <ul class="collapsible collapsible-accordion">
      <li>
        <a class="collapsible-header">
          <i class="material-icons">assignment</i>OPERACIONES AJAX
          <i class="material-icons right">arrow_drop_down</i>
        </a>
        <div class="collapsible-body">
          <ul>
            <li><a href="<?php echo BASE_URL; ?>/Vista/sumas/sumasajx.php"><i class="material-icons">add</i>SUMA AJAX</a></li>
            <li><div class="divider"></div></li>
<?php $n = 0; foreach ($ejercicios as $carpeta => $titulo) { $n++; ?>
            <li>
              <a href="<?php echo BASE_URL; ?>/Vista/<?php echo $carpeta; ?>/<?php echo $carpeta; ?>ajx.php">
                <i class="material-icons">beenhere</i><?php echo $n . '. ' . $titulo; ?>
              </a>
            </li>
            <li><div class="divider"></div></li>
<?php } ?>
          </ul>
        </div>
      </li>
    </ul>
  </li>

  <li><div class="divider"></div></li>
  <li><a href="<?php echo BASE_URL; ?>/login/salir.php"><i class="material-icons">close</i>SALIR</a></li>
  <li><div class="divider"></div></li>
</ul>

<!-- Botones flotantes -->
<div class="fixed-action-btn vertical click-to-toggle">
  <a class="btn-floating red">
    <i class="material-icons">mode_edit</i>
  </a>
  <ul>
    <li><a href="" class="btn-floating yellow"><i class="material-icons">add</i></a></li>
    <li><a href="" class="btn-floating orange"><i class="material-icons">replay</i></a></li>
    <li><a href="" class="btn-floating purple"><i class="material-icons">repeat</i></a></li>
    <li><a href="" class="btn-floating pink"><i class="material-icons">send</i></a></li>
  </ul>
</div>