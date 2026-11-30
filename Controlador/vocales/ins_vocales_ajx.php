<?php
require_once __DIR__ . '/../../extend/permiso.php';
    header('Content-Type: text/html; charset=utf-8');
    // Vocales de tres frases (versión AJAX)

    // Recibimos las 3 frases por POST
    $frase1 = isset($_POST['frase']) ? trim($_POST['frase']) : '';
    $frase2 = isset($_POST['frase2']) ? trim($_POST['frase2']) : '';
    $frase3 = isset($_POST['frase3']) ? trim($_POST['frase3']) : '';

    // Agrupamos las frases en un arreglo para procesarlas fácilmente
    $frases = [
        'Frase 1' => $frase1,
        'Frase 2' => $frase2,
        'Frase 3' => $frase3
    ];

    // Validación general: Verificar que al menos una frase no esté vacía
    if ($frase1 === '' && $frase2 === '' && $frase3 === '')
    {
        echo "<label style='color:red;'>Escribe al menos una frase</label>";
    }
    else
    {
        // Recorremos cada frase y aplicamos la misma lógica original
        foreach ($frases as $etiqueta => $frase)
        {
            // Solo procesamos si el usuario ingresó texto en ese campo
            if ($frase !== '')
            {
                echo "<strong>" . htmlspecialchars($etiqueta, ENT_QUOTES, 'UTF-8') . ":</strong> ";

                $total = preg_match_all('/[aeiouáéíóúü]/iu', $frase, $m);

                if ($total === false)
                {
                    echo "<label style='color:red;'>La frase contiene caracteres no válidos</label><br>";
                }
                elseif ($total === 0)
                {
                    echo "<label style='color:orange;'>La frase no tiene vocales</label><br>";
                }
                else
                {
                    $vocales = htmlspecialchars(implode(', ', $m[0]), ENT_QUOTES, 'UTF-8');
                    echo "<label style='color:green;'>Vocales: " . $vocales . " | Total: " . $total . "</label><br>";
                }
            }
        }
    }
?>