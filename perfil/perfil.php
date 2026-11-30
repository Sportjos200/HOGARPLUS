<?php include __DIR__ . '/../extend/header.php'; ?>

<div class="row">
    <div class="col s12">
        <div class="card">
            <div class="card-content">
                <h1>Editar perfil</h1>
            </div>
            <div class="card-tabs">
                <ul class="tabs tabs-fixed-width">
                    <li class="tab"><a href="#datos" class="active">Datos</a></li>
                    <li class="tab"><a href="#pass">Contraseña</a></li>
                </ul>
            </div>
            <div class="card-content grey lighten-4">
                <div id="datos">
                    <form class="form" action="../Controlador/perfil/up_nivel.php" method="post" autocomplete="off">
                        <?php echo csrf_campo(); ?>
                        <div class="input-field">
                            <input type="text" name="nombre" title="SOLO LETRAS Y ESPACIOS" id="nombre" onblur="may(this.value, this.id)" required pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]{3,100}" value="<?php echo e($_SESSION['nombre']); ?>">
                            <label for="nombre">Nombre completo del usuario:</label>
                        </div>

                        <div class="input-field">
                            <input type="email" name="correo" title="Correo electronico" value="<?php echo e($_SESSION['correo']); ?>" id="correo">
                            <label for="correo">Correo electronico:</label>
                        </div>

                        <button type="submit" class="btn black">Editar <i class="material-icons">send</i></button>
                    </form>
                </div>

                <div id="pass">
                    <form class="form" action="../Controlador/perfil/up_pass.php" method="post" autocomplete="off">
                        <?php echo csrf_campo(); ?>
                        <div class="input-field">
                            <input type="password" name="actual" id="actual" required>
                            <label for="actual">Contraseña actual:</label>
                        </div>

                        <div class="input-field">
                            <input type="password" name="pass1" title="ENTRE 8 Y 15 LETRAS O NUMEROS" pattern="[A-Za-z0-9]{8,15}" id="pass1" required>
                            <label for="pass1">Nueva contraseña:</label>
                        </div>

                        <div class="input-field">
                            <input type="password" name="pass2" title="ENTRE 8 Y 15 LETRAS O NUMEROS" pattern="[A-Za-z0-9]{8,15}" id="pass2" required>
                            <label for="pass2">Verificar nueva contraseña:</label>
                        </div>

                        <button type="submit" class="btn black" id="btn_guardar">Editar <i class="material-icons">send</i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../extend/scripts.php'; ?>
