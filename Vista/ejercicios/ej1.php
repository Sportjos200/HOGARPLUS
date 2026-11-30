<!--llamada a la cabecera-->
<?php include __DIR__ . '/../../extend/header.php'; ?>
<!--Pagina principal-->
<div class="row">
    <div class="col s12">
        <div class="card-panel">
            <span class="card-title"><center><a href="" class="blue-text">EJERCICIO 1</a></center></span>
        </div>
        <div class="card">
            <div class="card-content #e0f7fa cyan lighten-5">
                <center><span class="card-title">MAYOR DE 3 NUMEROS CON FORMULARIO</span></center>
                <p>Escribe 3 números y te dice cuál es el mayor</p>
            </div>
            <div class="card-content">
                <form action="../../Controlador/ejercicios/ins_ej1.php" method="POST">
                    <div class="input-field">
                        <input id="n1" type="text" title="Número 01" name="n1" placeholder="Ingrese número 01" required autofocus>
                        <label for="n1" class="active">Número 01:</label>
                    </div>
                    <div class="input-field">
                        <input id="n2" type="text" title="Número 02" name="n2" placeholder="Ingrese número 02" required>
                        <label for="n2" class="active">Número 02:</label>
                    </div>
                    <div class="input-field">
                        <input id="n3" type="text" title="Número 03" name="n3" placeholder="Ingrese número 03" required>
                        <label for="n3" class="active">Número 03:</label>
                    </div>
                    <p><button type="submit" class="btn black">Calcular<i class="material-icons">send</i></button></p>
                </form>
            </div>
        </div>
    </div>
</div>
<!--Pie de la pagina-->
<?php include __DIR__ . '/../../extend/scripts.php'; ?>
