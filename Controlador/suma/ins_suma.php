<!--llama a la cabecera-->
<?php include __DIR__ . '/../../extend/header.php'; ?>
<!--pagina principal-->
<div class="row">
    <div class="col s12">
        <div class="card-panel">
            <span class="card-title"><center><a href="" class="blue-text">RESULTADO DE LA SUMA</a></center></span>
        </div>
        <div class="card">
            <div class="card-content">
                <?php
                    //suma de tres números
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
            </div>
        </div>
    </div>
</div>
<!--Pie de la pagina-->
<?php include __DIR__ . '/../../extend/scripts.php'; ?>
