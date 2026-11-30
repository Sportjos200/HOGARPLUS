<?php include __DIR__ . '/../extend/header.php'; ?>

<div class="row">
    <div class="col s12">
        <h2 class="header">Actualizar foto de perfil</h2>
        <div class="card horizontal">
            <div class="card-image">
                <img src="<?php echo BASE_URL; ?>/Vista/usuario/<?php echo e($_SESSION['foto']); ?>?v=<?php echo time(); ?>" width="200" height="200" alt="Foto de perfil">
            </div>
            <div class="card-stacked">
                <div class="card-content">
                    <form action="../Controlador/perfil/up_foto.php" method="post" enctype="multipart/form-data">
                        <?php echo csrf_campo(); ?>
                        <div class="file-field input-field">
                            <div class="btn">
                                <span>Foto</span>
                                <input type="file" name="foto" accept="image/png, image/jpeg" required>
                            </div>
                            <div class="file-path-wrapper">
                                <input class="file-path validate" type="text" placeholder="PNG o JPG, maximo 2 MB">
                            </div>
                        </div>
                        <button type="submit" class="btn">Actualizar</button>
                    </form>
                    <p><a href="perfil.php">Editar mis datos o mi contraseña</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../extend/scripts.php'; ?>
