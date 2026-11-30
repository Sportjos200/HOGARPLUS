<?php
require_once __DIR__ . '/../../extend/permiso.php';
    header('Content-Type: text/html; charset=utf-8');
    //número primo (version AJAX)
    $n1 = isset($_POST['n1']) ? trim($_POST['n1']) : '';
    if (!is_numeric($n1) || floor($n1) != $n1 || abs($n1) > 1000000000000)
    {
        echo "<label style='color:red;'>Escribe un número entero válido</label>";
    }
    else
    {
        $n = (int)($n1 + 0);
        $primo = ($n >= 2);
        for ($i = 2; $primo && $i * $i <= $n; $i++)
        {
            if ($n % $i === 0) { $primo = false; }
        }
        if ($primo)
        {
            echo "<label style='color:green;'>".$n." es primo</label>";
        }
        else
        {
            echo "<label style='color:green;'>".$n." no es primo</label>";
        }
    }
?>
