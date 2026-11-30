<!--llama a la cabecera-->
<?php include __DIR__ . '/../../extend/header.php'; ?>
<!--pagina principal-->
<div class="row">
    <div class="col s12">
        <div class="card-panel">
            <span class="card-title"><center><a href="" class="blue-text">RESULTADO DEL EJERCICIO 5</a></center></span>
        </div>
        <div class="card">
            <div class="card-content">
                <?php
                    //por cuáles de 2, 3, 5 y 7 es divisible (todos)
                    $n1 = isset($_POST['n1']) ? trim($_POST['n1']) : '';
                    if (!is_numeric($n1) || floor($n1) != $n1 || abs($n1) > 1000000000000)
                    {
                        echo "<label style='color:red;'>Escribe un número entero válido</label>";
                    }
                    else
                    {
                        $n = (int)($n1 + 0);
                        $lista = array();
                        foreach (array(2, 3, 5, 7) as $d)
                        {
                            if ($n % $d === 0) { $lista[] = $d; }
                        }
                        if (count($lista) === 0)
                        {
                            echo "<label style='color:green;'>".$n." no es divisible ni por 2, ni por 3, ni por 5, ni por 7</label>";
                        }
                        else
                        {
                            echo "<label style='color:green;'>".$n." es divisible por: ".implode(', ', $lista)."</label>";
                        }
                    }
                ?>
            </div>
            <div class="card-action">
                <a href="/Vista/divisiblecuales/divisiblecuales.php" class="blue-text">Volver</a>
            </div>
        </div>
    </div>
</div>
<!--Pie de la pagina-->
<?php include __DIR__ . '/../../extend/scripts.php'; ?>
