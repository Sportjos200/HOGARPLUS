<!--llama a la cabecera-->
<?php include __DIR__ . '/../../extend/header.php'; ?>
<!--pagina principal-->
<div class="row">
    <div class="col s12">
        <div class="card-panel">
            <span class="card-title"><center><a href="" class="blue-text">RESULTADO DEL EJERCICIO 7</a></center></span>
        </div>
        <div class="card">
            <div class="card-content">
                <?php
                    //divisores comunes de dos números
                    $n1 = isset($_POST['n1']) ? trim($_POST['n1']) : '';
                    $n2 = isset($_POST['n2']) ? trim($_POST['n2']) : '';
                    if (!is_numeric($n1) || floor($n1) != $n1 || $n1 < 1 || $n1 > 1000000000000
                     || !is_numeric($n2) || floor($n2) != $n2 || $n2 < 1 || $n2 > 1000000000000)
                    {
                        echo "<label style='color:red;'>Escribe dos números enteros positivos</label>";
                    }
                    else
                    {
                        $a = (int)($n1 + 0);
                        $b = (int)($n2 + 0);
                        //maximo comun divisor (Euclides)
                        $x = $a;
                        $y = $b;
                        while ($y !== 0) { $t = $y; $y = $x % $y; $x = $t; }
                        //los divisores comunes son los divisores del maximo comun divisor
                        $pequenos = array();
                        $grandes  = array();
                        for ($i = 1; $i * $i <= $x; $i++)
                        {
                            if ($x % $i === 0)
                            {
                                $pequenos[] = $i;
                                $par = intdiv($x, $i);
                                if ($par !== $i) { $grandes[] = $par; }
                            }
                        }
                        $comunes = array_merge($pequenos, array_reverse($grandes));
                        echo "<label style='color:green;'>Divisores comunes de ".$a." y ".$b.": ".implode(', ', $comunes)."</label>";
                    }
                ?>
            </div>
            <div class="card-action">
                <a href="/Vista/divisorescomunes/divisorescomunes.php" class="blue-text">Volver</a>
            </div>
        </div>
    </div>
</div>
<!--Pie de la pagina-->
<?php include __DIR__ . '/../../extend/scripts.php'; ?>
