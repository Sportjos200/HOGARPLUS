<?php
// Alta de inquilinos. El usuario que lo registra queda como su encargado.
require_once __DIR__ . '/../../conexion/conexion.php';
require_once __DIR__ . '/validar_inquilino.php';
requerir_nivel(['PROPIETARIO', 'ENCARGADO']);
exigir_post_csrf('inq');

$i = leer_inquilino_post($con);
$encargado = usuario_id();

$ins = $con->prepare('INSERT INTO inquilino (Nombre, Apellido, dni, fechaIngreso, Celular, idEncargado, idUsuario, bloqueo)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
$ins->bind_param('sssssiii', $i['nombre'], $i['apellido'], $i['dni'], $i['fecha'], $i['celular'], $encargado, $i['idUsuario'], $i['bloqueo']);
$ins->execute();

alerta('Inquilino registrado', 'success', 'inq');
