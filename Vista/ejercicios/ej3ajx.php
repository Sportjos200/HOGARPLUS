<!--llamada a la cabecera-->
<?php include __DIR__ . '/../../extend/header.php'; ?>
<!--Pagina principal-->
<div class="row">
    <div class="col s12">
        <div class="card-panel">
            <span class="card-title"><center><a href="" class="blue-text">EJERCICIO 3 AJAX</a></center></span>
        </div>
        <div class="card">
            <div class="card-content #e0f7fa cyan lighten-5">
                <center><span class="card-title">VOCALES DE UNA FRASE CON AJAX</span></center>
                <p>Escribe una frase y te muestra las vocales que aparecen</p>
            </div>
            <div class="card-content">
                    <!-- Frase 1 -->
                    <div class="input-field">
                        <input id="frase" type="text" title="Frase" name="frase" placeholder="Ingrese frase" required autofocus>
                        <label for="frase" class="active">Frase:</label>
                    </div>
                    <!-- Frase 2 -->
                    <div class="input-field">
                        <input id="frase2" type="text" title="Frase 2" name="frase2" placeholder="Ingrese frase 2">
                        <label for="frase2" class="active">Frase 2:</label>
                    </div>

                    <!-- Frase 3 -->
                    <div class="input-field">
                        <input id="frase3" type="text" title="Frase 3" name="frase3" placeholder="Ingrese frase 3">
                        <label for="frase3" class="active">Frase 3:</label>
                    </div>
                <p><button type="button" class="btn black btn-ajax" data-url="../../Controlador/ejercicios/ins_ej3_ajx.php" data-campos="frase">Calcular<i class="material-icons">send</i></button></p>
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
