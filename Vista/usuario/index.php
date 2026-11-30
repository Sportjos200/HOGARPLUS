<?php
require_once __DIR__ . '/../../extend/permiso.php';
requerir_nivel(['PROPIETARIO']);
include __DIR__ . '/../../extend/header.php';
?>
<div class="row">
  <div class="col s12">
    <div class="card">
      <div class="card-content">
        <span class="card-title">ALTA DE USUARIOS</span>
        <form class="form" action="../../Controlador/usuario/ins_usuario.php" method="post" enctype="multipart/form-data" autocomplete="off">
          <?php echo csrf_campo(); ?>
          <div class="input-field">
            <input type="text" name="nick" required autofocus title="ENTRE 8 Y 15 LETRAS O NUMEROS, SIN ESPACIOS" pattern="[A-Za-z0-9]{8,15}" id="nick" onblur="may(this.value, this.id)">
            <label for="nick">Nick:</label>
          </div>

          <div class="validacion"></div>

          <div class="input-field">
            <input type="password" name="pass1" title="ENTRE 8 Y 15 LETRAS O NUMEROS" pattern="[A-Za-z0-9]{8,15}" id="pass1" required>
            <label for="pass1">Contraseña:</label>
          </div>

          <div class="input-field">
            <input type="password" name="pass2" title="ENTRE 8 Y 15 LETRAS O NUMEROS" pattern="[A-Za-z0-9]{8,15}" id="pass2" required>
            <label for="pass2">Verificar contraseña:</label>
          </div>

          <select name="nivel" required>
            <option value="" disabled selected>ELIGE UN NIVEL DE USUARIO</option>
            <?php foreach (NIVELES_VALIDOS as $nivel) { ?>
              <option value="<?php echo $nivel; ?>"><?php echo $nivel; ?></option>
            <?php } ?>
          </select>

          <div class="input-field">
            <input type="text" name="nombre" title="SOLO LETRAS Y ESPACIOS" id="nombre" onblur="may(this.value, this.id)" required pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]{3,100}">
            <label for="nombre">Nombre completo del usuario:</label>
          </div>

          <div class="input-field">
            <input type="email" name="correo" title="Correo electronico" id="correo">
            <label for="correo">Correo electronico:</label>
          </div>

          <div class="file-field input-field">
            <div class="btn">
              <span>Foto:</span>
              <input type="file" name="foto" accept="image/png, image/jpeg">
            </div>
            <div class="file-path-wrapper">
              <input class="file-path validate" type="text" placeholder="PNG o JPG, maximo 2 MB">
            </div>
          </div>

          <button type="submit" class="btn black" id="btn_guardar">Guardar <i class="material-icons">send</i></button>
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

<?php
$sel = $con->query('SELECT idUsuario, nick, nombre, correo, nivel, bloqueo, foto FROM usuario ORDER BY nombre');
$usuarios = $sel->fetch_all(MYSQLI_ASSOC);
?>
<div class="row">
  <div class="col s12">
    <div class="card">
      <div class="card-content">
        <span class="card-title">Usuarios (<?php echo count($usuarios); ?>)</span>
        <table class="responsive-table">
          <thead>
            <tr>
              <th>Foto</th>
              <th>Nick</th>
              <th>Nombre</th>
              <th>Correo</th>
              <th>Nivel</th>
              <th>Acceso</th>
              <th>Eliminar</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($usuarios as $f) {
              $propio = (int) $f['idUsuario'] === usuario_id(); ?>
            <tr>
              <td><img src="<?php echo e($f['foto']); ?>" width="50" height="50" class="circle" alt=""></td>
              <td><?php echo e($f['nick']); ?></td>
              <td><?php echo e($f['nombre']); ?></td>
              <td><?php echo e($f['correo']); ?></td>
              <td>
                <?php if ($propio) { ?>
                  <?php echo e($f['nivel']); ?> (tu)
                <?php } else { ?>
                  <form action="../../Controlador/usuario/up_nivel.php" method="post" class="form-inline">
                    <?php echo csrf_campo(); ?>
                    <input type="hidden" name="id" value="<?php echo (int) $f['idUsuario']; ?>">
                    <select name="nivel" class="browser-default" onchange="this.form.submit()">
                      <?php foreach (NIVELES_VALIDOS as $nivel) { ?>
                        <option value="<?php echo $nivel; ?>" <?php echo $nivel === $f['nivel'] ? 'selected' : ''; ?>><?php echo $nivel; ?></option>
                      <?php } ?>
                    </select>
                  </form>
                <?php } ?>
              </td>
              <td>
                <?php if (!$propio) { ?>
                  <form action="../../Controlador/usuario/bloqueo_manual.php" method="post">
                    <?php echo csrf_campo(); ?>
                    <input type="hidden" name="id" value="<?php echo (int) $f['idUsuario']; ?>">
                    <?php if ((int) $f['bloqueo'] === 1) { ?>
                      <button type="submit" class="btn-flat js-confirmar" title="Activo: clic para bloquear"
                        data-titulo="¿Bloquear a <?php echo e($f['nick']); ?>?" data-texto="No podra iniciar sesion hasta que lo desbloquees" data-boton="Si, bloquear">
                        <i class="material-icons green-text">lock_open</i>
                      </button>
                    <?php } else { ?>
                      <button type="submit" class="btn-flat" title="Bloqueado: clic para desbloquear">
                        <i class="material-icons red-text">lock_outline</i>
                      </button>
                    <?php } ?>
                  </form>
                <?php } ?>
              </td>
              <td>
                <?php if (!$propio) { ?>
                  <form action="../../Controlador/usuario/eliminar_usuario.php" method="post">
                    <?php echo csrf_campo(); ?>
                    <input type="hidden" name="id" value="<?php echo (int) $f['idUsuario']; ?>">
                    <button type="submit" class="btn-floating red js-confirmar"
                      data-titulo="¿Eliminar al usuario <?php echo e($f['nick']); ?>?" data-texto="Al eliminarlo no podra recuperarlo. Sus inquilinos quedaran sin encargado." data-boton="Si, eliminarlo">
                      <i class="material-icons">clear</i>
                    </button>
                  </form>
                <?php } ?>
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
