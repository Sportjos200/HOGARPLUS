<?php
// Anular (eliminar) un cobro. Su detalle se borra automaticamente (ON DELETE CASCADE).
require_once __DIR__ . '/../../conexion/conexion.php';
requerir_nivel(['PROPIETARIO', 'ENCARGADO']);
exigir_post_csrf('pag');

$id = (int) ($_POST['id'] ?? 0);
$propietario = es_propietario() ? 1 : 0;
$yo = usuario_id();

// Solo se puede borrar si el inquilino del cobro es gestionable por el usuario.
$del = $con->prepare('DELETE p FROM pago p JOIN inquilino i ON i.idInquilino = p.IdInquilino
                      WHERE p.idPago = ? AND (? = 1 OR i.idEncargado = ?)');
$del->bind_param('iii', $id, $propietario, $yo);
$del->execute();

if ($del->affected_rows >= 1) {
    alerta('Cobro eliminado', 'success', 'pag');
}
alerta('El cobro no existe o no tienes permiso para eliminarlo', 'error', 'pag');
