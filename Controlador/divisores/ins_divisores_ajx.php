<?php
require_once __DIR__ . '/../../extend/permiso.php';
    header('Content-Type: text/html; charset=utf-8');
    //divisores de un número (version AJAX)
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
