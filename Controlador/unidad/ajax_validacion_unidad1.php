<?php
// AJAX (pantalla VALIDAR UNIDAD): busca unidades cuyo nombre contenga el texto
// escrito, que ademas contengan la letra 'W' y cuyo alquiler este entre 10 y 12.
require_once __DIR__ . '/../../conexion/conexion.php';
requerir_nivel(['PROPIETARIO', 'ENCARGADO']);

$unidad = trim((string) ($_POST['unidad'] ?? ''));
$patron = '%' . addcslashes($unidad, '%_\\') . '%';

$sel = $con->prepare("SELECT idUnidad FROM unidad WHERE Nombre LIKE ? AND Nombre LIKE '%W%' AND precio BETWEEN 10 AND 12");
$sel->bind_param('s', $patron);
$sel->execute();

if ($sel->get_result()->num_rows !== 0) {
    echo "<label style='color:red;'>Ya existe una unidad registrada que contiene 'W' y tiene un monto entre 10 y 12</label>";
} else {
    echo "<label style='color:green;'>El nombre de la unidad esta disponible</label>";
}
