<?php
require_once __DIR__ . '/../../extend/permiso.php';
    header('Content-Type: text/html; charset=utf-8');
    //divisible por 2 (version AJAX)
    $n1 = isset($_POST['n1']) ? trim($_POST['n1']) : '';
    if (!is_numeric($n1) || floor($n1) != $n1 || abs($n1) > 1000000000000)
    {
        echo "<label style='color:red;'>Escribe un número entero válido</label>";
    }
    else
    {
        $n = (int)($n1 + 0);
        if ($n % 2 === 0)
        {
            echo "<label style='color:green;'>".$n." es divisible por 2</label>";
        }
        else
        {
            echo "<label style='color:green;'>".$n." no es divisible por 2</label>";
        }
    }
?>
