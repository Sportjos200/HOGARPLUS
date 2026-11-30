<!--llama a la cabecera-->
<?php include __DIR__ . '/../../extend/header.php'; ?>
<!--pagina principal-->
<div class="row">
    <div class="col s12">
        <div class="card-panel">
            <span class="card-title"><center><a href="" class="blue-text">RESULTADO DEL EJERCICIO 3</a></center></span>
        </div>
        <div class="card">
            <div class="card-content">
                <?php
                    //vocales de una frase
                    $frase = isset($_POST['frase']) ? trim($_POST['frase']) : '';
                    if ($frase === '')
                    {
                        echo "<label style='color:red;'>Escribe una frase</label>";
                    }
                    else
                    {
                        $total = preg_match_all('/[aeiouáéíóúü]/iu', $frase, $m);
                        if ($total === false)
                        {
                            echo "<label style='color:red;'>La frase contiene caracteres no válidos</label>";
                        }
                        elseif ($total === 0)
                        {
                            echo "<label style='color:green;'>La frase no tiene vocales</label>";
                        }
                        else
                        {
                            $vocales = htmlspecialchars(implode(', ', $m[0]), ENT_QUOTES, 'UTF-8');
                            echo "<label style='color:green;'>Vocales: ".$vocales."<br>Total: ".$total."</label>";
                        }
                    }
                ?>
            </div>
            <div class="card-action">
                <a href="/Vista/vocales/vocales.php" class="blue-text">Volver</a>
            </div>
        </div>
    </div>
</div>
<!--Pie de la pagina-->
<?php include __DIR__ . '/../../extend/scripts.php'; ?>
