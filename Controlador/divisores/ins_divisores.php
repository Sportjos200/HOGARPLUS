<!--llama a la cabecera-->
<?php include __DIR__ . '/../../extend/header.php'; ?>
<!--pagina principal-->
<div class="row">
    <div class="col s12">
        <div class="card-panel">
            <span class="card-title"><center><a href="" class="blue-text">RESULTADO DEL EJERCICIO 6</a></center></span>
        </div>
        <div class="card">
            <div class="card-content">
                <?php
                    //divisores de un número
                    $n1 = isset($_POST['n1']) ? trim($_POST['n1']) : '';
                    if (!is_numeric($n1) || floor($n1) != $n1 || abs($n1) > 1000000000000 || $n1 < 1)
                    {
                        echo "<label style='color:red;'>Escribe un número entero positivo</label>";
                    }
                    else
                    {
                        $n = (int)($n1 + 0);
                        $pequenos = array();
                        $grandes  = array();
                        for ($i = 1; $i * $i <= $n; $i++)
                        {
                            if ($n % $i === 0)
                            {
                                $pequenos[] = $i;
                                $par = intdiv($n, $i);
                                if ($par !== $i) { $grandes[] = $par; }
                            }
                        }
                        $divisores = array_merge($pequenos, array_reverse($grandes));
                        echo "<label style='color:green;'>Divisores de ".$n.": ".implode(', ', $divisores)."</label>";
                    }
                ?>
            </div>
            <div class="card-action">
                <a href="/Vista/divisores/divisores.php" class="blue-text">Volver</a>
            </div>
        </div>
    </div>
</div>
<!--Pie de la pagina-->
<?php include __DIR__ . '/../../extend/scripts.php'; ?>
