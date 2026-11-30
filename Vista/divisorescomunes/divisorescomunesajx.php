<!--llamada a la cabecera-->
<?php include __DIR__ . '/../../extend/header.php'; ?>
<!--Pagina principal-->
<div class="row">
    <div class="col s12">
        <div class="card-panel">
            <span class="card-title"><center><a href="" class="blue-text">EJERCICIO 7 AJAX</a></center></span>
        </div>
        <div class="card">
            <div class="card-content #e0f7fa cyan lighten-5">
                <center><span class="card-title">DIVISORES COMUNES CON AJAX</span></center>
                <p>Muestra los divisores comunes de dos números</p>
            </div>
            <div class="card-content">
                    <div class="input-field">
                        <input id="n1" type="text" title="Número 01" name="n1" placeholder="Ingrese número 01" required autofocus>
                        <label for="n1" class="active">Número 01:</label>
                    </div>
                    <div class="input-field">
                        <input id="n2" type="text" title="Número 02" name="n2" placeholder="Ingrese número 02" required>
                        <label for="n2" class="active">Número 02:</label>
                    </div>
                <p><button type="button" class="btn black btn-ajax" data-url="../../Controlador/divisorescomunes/ins_divisorescomunes_ajx.php" data-campos="n1,n2">Calcular<i class="material-icons">send</i></button></p>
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
