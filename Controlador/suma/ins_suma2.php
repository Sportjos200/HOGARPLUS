<?php
require_once __DIR__ . '/../../extend/permiso.php';
    //suma de tres números (version AJAX)
    $s1 = isset($_POST['vs1']) ? trim($_POST['vs1']) : '';
    $s2 = isset($_POST['vs2']) ? trim($_POST['vs2']) : '';
    $s3 = isset($_POST['vs3']) ? trim($_POST['vs3']) : '';
    if (!is_numeric($s1) || !is_numeric($s2) || !is_numeric($s3))
    {
        echo"<label style='color:red;'>Escribe tres números válidos</label>";
    }
    else
    {
        $suma=$s1+$s2+$s3;
        echo"<label style='color:green;'>La suma es: ".$suma."</label>";
    }
?>
