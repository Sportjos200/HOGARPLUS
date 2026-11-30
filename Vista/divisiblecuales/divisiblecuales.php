<!--llamada a la cabecera-->
<?php include __DIR__ . '/../../extend/header.php'; ?>
<!--Pagina principal-->
<div class="row">
    <div class="col s12">
        <div class="card-panel">
            <span class="card-title"><center><a href="" class="blue-text">EJERCICIO 5</a></center></span>
        </div>
        <div class="card">
            <div class="card-content #e0f7fa cyan lighten-5">
                <center><span class="card-title">DIVISIBLE POR CUALES CON FORMULARIO</span></center>
                <p>Te dice por cuáles de 2, 3, 5 y 7 es divisible el número</p>
            </div>
            <div class="card-content">
                <form action="../../Controlador/divisiblecuales/ins_divisiblecuales.php" method="POST">
                    <div class="input-field">
                        <input id="n1" type="text" title="Número" name="n1" placeholder="Ingrese número" required autofocus>
                        <label for="n1" class="active">Número:</label>
                    </div>
                    <p><button type="submit" class="btn black">Calcular<i class="material-icons">send</i></button></p>
                </form>
            </div>
        </div>
    </div>
</div>
<!--Pie de la pagina-->
<?php include __DIR__ . '/../../extend/scripts.php'; ?>
