<?php
// AJAX: indica si ya existe una unidad con ese nombre.
require_once __DIR__ . '/../../conexion/conexion.php';
requerir_nivel(['PROPIETARIO', 'ENCARGADO']);

$unidad = mb_strtoupper(trim((string) ($_POST['unidad'] ?? '')), 'UTF-8');

$sel = $con->prepare('SELECT idUnidad FROM unidad WHERE Nombre = ?');
$sel->bind_param('s', $unidad);
$sel->execute();

if ($sel->get_result()->num_rows !== 0) {
    echo "<label style='color:red;'>El nombre de la unidad ya existe</label>";
} else {
    echo "<label style='color:green;'>El nombre de la unidad esta disponible</label>";
}
