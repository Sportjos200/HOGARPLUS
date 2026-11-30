<?php
// AJAX: indica si el nick esta disponible.
require_once __DIR__ . '/../../conexion/conexion.php';
requerir_nivel(['PROPIETARIO']);

$nick = strtoupper(trim((string) ($_POST['nick'] ?? '')));

$sel = $con->prepare('SELECT idUsuario FROM usuario WHERE nick = ?');
$sel->bind_param('s', $nick);
$sel->execute();

if ($sel->get_result()->num_rows !== 0) {
    echo "<label style='color:red;'>El nombre del usuario ya existe</label>";
} else {
    echo "<label style='color:green;'>El nombre del usuario esta disponible</label>";
}
