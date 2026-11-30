<?php
// Lee y valida los campos de una unidad enviados por POST.
// Si algo no es valido, muestra el aviso y termina.
function leer_unidad_post(): array
{
    $u = [
        'Nombre'   => mb_strtoupper(trim((string) ($_POST['Nombre'] ?? '')), 'UTF-8'),
        'Inmueble' => mb_strtoupper(trim((string) ($_POST['Inmueble'] ?? '')), 'UTF-8'),
        'Estado'   => (string) ($_POST['Estado'] ?? ''),
        'precio'   => trim((string) ($_POST['Precio'] ?? '')),
    ];

    if ($u['Nombre'] === '' || $u['Inmueble'] === '' || $u['Estado'] === '' || $u['precio'] === '') {
        alerta('Hay un campo sin especificar', 'error', 'uni');
    }
    if (mb_strlen($u['Nombre']) > 100 || mb_strlen($u['Inmueble']) > 150) {
        alerta('El nombre o el inmueble son demasiado largos', 'error', 'uni');
    }
    if (!in_array($u['Estado'], ESTADOS_UNIDAD, true)) {
        alerta('El estado no es valido', 'error', 'uni');
    }
    if (!is_numeric($u['precio']) || $u['precio'] < 0 || $u['precio'] > 99999999) {
        alerta('El monto del alquiler no es valido', 'error', 'uni');
    }

    $u['precio'] = round((float) $u['precio'], 2);
    return $u;
}
