<!--llama a la cabecera-->
<?php include __DIR__ . '/../../extend/header.php'; ?>
<!--pagina principal-->
<div class="row">
    <div class="col s12">
        <div class="card-panel">
            <span class="card-title"><center><a href="" class="blue-text">RESULTADO DEL EJERCICIO 4</a></center></span>
        </div>
        <div class="card">
            <div class="card-content">
                <?php
                    //divisible por 2, 3, 5 o 7 (por alguno de ellos)
                    $n1 = isset($_POST['n1']) ? trim($_POST['n1']) : '';
                    if (!is_numeric($n1) || floor($n1) != $n1 || abs($n1) > 1000000000000)
                    {
                        echo "<label style='color:red;'>Escribe un número entero válido</label>";
                    }
                    else
                    {
                        $n = (int)($n1 + 0);
                        if ($n % 2 === 0 || $n % 3 === 0 || $n % 5 === 0 || $n % 7 === 0)
                        {
                            echo "<label style='color:green;'>".$n." es divisible por 2, 3, 5 o 7</label>";
                        }
                        else
                        {
                            echo "<label style='color:green;'>".$n." no es divisible ni por 2, ni por 3, ni por 5, ni por 7</label>";
                        }
                    }
                ?>
            </div>
            <div class="card-action">
                <a href="/Vista/divisible2357/divisible2357.php" class="blue-text">Volver</a>
            </div>
        </div>
    </div>
</div>
<!--Pie de la pagina-->
<?php include __DIR__ . '/../../extend/scripts.php'; ?>
