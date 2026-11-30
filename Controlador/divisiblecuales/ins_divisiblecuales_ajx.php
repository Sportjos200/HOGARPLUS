<?php
require_once __DIR__ . '/../../extend/permiso.php';
    header('Content-Type: text/html; charset=utf-8');
    //por cuáles de 2, 3, 5 y 7 es divisible (todos) (version AJAX)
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
