<!--llamada a la cabecera-->
<?php include __DIR__ . '/../../extend/header.php'; ?>
<!--Pagina principal-->
<div class="row">
    <div class="col s12">
        <div class="card-panel">
            <span class="card-title"><center><a href="" class="blue-text">SUMAS</a></center></span>
        </div>
        <div class="card">
            <div class="card-content #e0f7fa cyan lighten-5">
                <center><span class="card-title">SUMA CON FORMULARIO</span></center>
                <p>OPERACION SUMA</p>
            </div>
            <div class="card-content">
                <form action="../../Controlador/suma/ins_suma.php" method="POST">
                    <div class="input-field">
                        <input id="vs1" type="text" title="Sumando 01" name="vs1" placeholder="Ingrese número" required autofocus>
                        <label for="vs1" class="active">Sumando 01:</label>
                    </div>
                    <div class="input-field">
                        <input id="vs2" type="text" title="Sumando 02" name="vs2" placeholder="Ingrese número" required>
                        <label for="vs2" class="active">Sumando 02:</label>
                    </div>
                    <div class="input-field">
                        <input id="vs3" type="text" title="Sumando 03" name="vs3" placeholder="Ingrese número" required>
                        <label for="vs3" class="active">Sumando 03:</label>
                    </div>
                    <p><button type="submit" class="btn black">Sumar<i class="material-icons">add</i></button></p>
                </form>
            </div>
            <div class="card">
                <div class="card-content #e0f7fa cyan lighten-5">
                    <div id="sumas"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Pie de la pagina-->
<?php include __DIR__ . '/../../extend/scripts.php'; ?>