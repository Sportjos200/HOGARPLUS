<?php
// Editar un inquilino (PROPIETARIO: cualquiera; ENCARGADO: solo los suyos).
require_once __DIR__ . '/../../conexion/conexion.php';
require_once __DIR__ . '/validar_inquilino.php';
requerir_nivel(['PROPIETARIO', 'ENCARGADO']);
exigir_post_csrf('inq');

$id = (int) ($_POST['id'] ?? 0);
if (!inquilino_gestionable($con, $id)) {
    alerta('No puedes editar este inquilino', 'error', 'inq');
}

$i = leer_inquilino_post($con, $id);

$up = $con->prepare('UPDATE inquilino SET Nombre = ?, Apellido = ?, dni = ?, fechaIngreso = ?, Celular = ?, idUsuario = ?, bloqueo = ?
                     WHERE idInquilino = ?');
$up->bind_param('sssssiii', $i['nombre'], $i['apellido'], $i['dni'], $i['fecha'], $i['celular'], $i['idUsuario'], $i['bloqueo'], $id);
$up->execute();

alerta('Inquilino actualizado', 'success', 'inq');
