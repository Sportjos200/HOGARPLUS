<!--llama a la cabecera-->
<?php
    include __DIR__ . '/../../extend/header.php';
    include __DIR__ . '/funciones.php';
?>
<!--pagina principal-->
<div class="row">
    <div class="col s12">
        <div class="card-panel">
            <span class="card-title"><center><a href="" class="blue-text">RESULTADO DEL EJERCICIO 2</a></center></span>
        </div>
        <div class="card">
            <div class="card-content">
                <?php echo ejercicio2($_POST); ?>
            </div>
            <div class="card-action">
                <a href="/Vista/ejercicios/ej2.php" class="blue-text">Volver</a>
            </div>
        </div>
    </div>
</div>
<!--Pie de la pagina-->
<?php include __DIR__ . '/../../extend/scripts.php'; ?>
