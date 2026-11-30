<!--llamada a la cabecera-->
<?php include __DIR__ . '/../../extend/header.php'; ?>
<!--Pagina principal-->
<div class="row">
    <div class="col s12">
        <div class="card-panel">
            <span class="card-title"><center><a href="" class="blue-text">EJERCICIO 2 AJAX</a></center></span>
        </div>
        <div class="card">
            <div class="card-content #e0f7fa cyan lighten-5">
                <center><span class="card-title">DIVISIBLE POR 2 CON AJAX</span></center>
                <p>Escribe un número y te dice si es divisible por 2</p>
            </div>
            <div class="card-content">
                    <div class="input-field">
                        <input id="n1" type="text" title="Número" name="n1" placeholder="Ingrese número" required autofocus>
                        <label for="n1" class="active">Número:</label>
                    </div>
                <p><button type="button" class="btn black btn-ajax" data-url="../../Controlador/divisible2/ins_divisible2_ajx.php" data-campos="n1">Calcular<i class="material-icons">send</i></button></p>
            </div>
            <div class="card">
                <div class="card-content #e0f7fa cyan lighten-5">
                    <div id="resultado"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Pie de la pagina-->
<?php include __DIR__ . '/../../extend/scripts.php'; ?>
