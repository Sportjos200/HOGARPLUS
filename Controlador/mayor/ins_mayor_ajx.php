<?php
require_once __DIR__ . '/../../extend/permiso.php';
    header('Content-Type: text/html; charset=utf-8');
    //mayor de tres números (version AJAX)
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
