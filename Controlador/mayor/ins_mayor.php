<!--llama a la cabecera-->
<?php include __DIR__ . '/../../extend/header.php'; ?>
<!--pagina principal-->
<div class="row">
    <div class="col s12">
        <div class="card-panel">
            <span class="card-title"><center><a href="" class="blue-text">RESULTADO DEL EJERCICIO 1</a></center></span>
        </div>
        <div class="card">
            <div class="card-content">
                <?php
                    //mayor de tres números
                    $n1 = isset($_POST['n1']) ? trim($_POST['n1']) : '';
                    $n2 = isset($_POST['n2']) ? trim($_POST['n2']) : '';
                    $n3 = isset($_POST['n3']) ? trim($_POST['n3']) : '';
                    if (!is_numeric($n1) || !is_numeric($n2) || !is_numeric($n3) || !is_finite($n1 + 0) || !is_finite($n2 + 0) || !is_finite($n3 + 0))
                    {
                        echo "<label style='color:red;'>Escribe tres números válidos</label>";
                    }
                    else
                    {
                        $mayor = max($n1 + 0, $n2 + 0, $n3 + 0);
                        echo "<label style='color:green;'>El mayor es: ".$mayor."</label>";
                    }
                ?>
            </div>
            <div class="card-action">
                <a href="/Vista/mayor/mayor.php" class="blue-text">Volver</a>
            </div>
        </div>
    </div>
</div>
<!--Pie de la pagina-->
<?php include __DIR__ . '/../../extend/scripts.php'; ?>
