<?php
// AJAX: indica si el DNI ya esta registrado.
require_once __DIR__ . '/../../conexion/conexion.php';
requerir_nivel(['PROPIETARIO', 'ENCARGADO']);

$dni = trim((string) ($_POST['dni'] ?? ''));
$id = (int) ($_POST['id'] ?? 0);

$sel = $con->prepare('SELECT idInquilino FROM inquilino WHERE dni = ? AND idInquilino <> ?');
$sel->bind_param('si', $dni, $id);
$sel->execute();

if ($sel->get_result()->num_rows !== 0) {
    echo "<label style='color:red;'>El DNI del inquilino ya existe</label>";
} else {
    echo "<label style='color:green;'>El DNI del inquilino esta disponible</label>";
}
