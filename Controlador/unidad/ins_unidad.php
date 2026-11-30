<?php
// Alta de unidades (cuarto, departamento o tienda).
require_once __DIR__ . '/../../conexion/conexion.php';
require_once __DIR__ . '/validar_unidad.php';
requerir_nivel(['PROPIETARIO', 'ENCARGADO']);
exigir_post_csrf('uni');

$u = leer_unidad_post();

try {
    $ins = $con->prepare('INSERT INTO unidad (Nombre, Inmueble, Estado, precio) VALUES (?, ?, ?, ?)');
    $ins->bind_param('sssd', $u['Nombre'], $u['Inmueble'], $u['Estado'], $u['precio']);
    $ins->execute();
} catch (mysqli_sql_exception $error) {
    if ($error->getCode() === 1062) {
        alerta('Ya existe una unidad con ese nombre en ese inmueble', 'error', 'uni');
    }
    throw $error;
}

alerta('Registro guardado', 'success', 'uni');
