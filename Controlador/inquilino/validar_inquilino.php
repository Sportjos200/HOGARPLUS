<?php
// Funciones compartidas por el alta y la edicion de inquilinos.
require_once __DIR__ . '/bloque_automatico.php';

// Lee y valida los campos del formulario. Si algo no es valido, avisa y termina.
// $idActual = inquilino que se esta editando (0 en el alta).
function leer_inquilino_post(mysqli $con, int $idActual = 0): array
{
    $i = [
        'nombre'    => mb_strtoupper(trim((string) ($_POST['nombre'] ?? '')), 'UTF-8'),
        'apellido'  => mb_strtoupper(trim((string) ($_POST['apellido'] ?? '')), 'UTF-8'),
        'dni'       => trim((string) ($_POST['dni'] ?? '')),
        'fecha'     => trim((string) ($_POST['fecha'] ?? '')),
        'celular'   => trim((string) ($_POST['celular'] ?? '')),
        'idUsuario' => (int) ($_POST['idUsuario'] ?? 0),
    ];

    if ($i['nombre'] === '' || $i['apellido'] === '' || $i['dni'] === '' || $i['fecha'] === '') {
        alerta('Nombre, apellido, DNI y fecha son obligatorios', 'error', 'inq');
    }
    if (!preg_match('/^[\p{L} ]{2,100}$/u', $i['nombre']) || !preg_match('/^[\p{L} ]{2,100}$/u', $i['apellido'])) {
        alerta('El nombre y el apellido solo pueden contener letras y espacios', 'error', 'inq');
    }
    if (!preg_match('/^[0-9]{8}$/', $i['dni'])) {
        alerta('El DNI debe tener 8 numeros', 'error', 'inq');
    }
    if ($i['celular'] !== '' && !preg_match('/^9[0-9]{8}$/', $i['celular'])) {
        alerta('El celular debe tener 9 numeros y empezar con 9', 'error', 'inq');
    }
    if (fecha_valida($i['fecha']) === null) {
        alerta('La fecha de inicio del alquiler no es valida', 'error', 'inq');
    }
    if ($i['fecha'] > date('Y-m-d', strtotime('+1 year'))) {
        alerta('La fecha de inicio del alquiler es demasiado lejana', 'error', 'inq');
    }

    // DNI unico.
    $sel = $con->prepare('SELECT 1 FROM inquilino WHERE dni = ? AND idInquilino <> ?');
    $sel->bind_param('si', $i['dni'], $idActual);
    $sel->execute();
    if ($sel->get_result()->num_rows > 0) {
        alerta('Ya existe un inquilino con ese DNI', 'error', 'inq');
    }

    // Cuenta de acceso opcional: debe ser un usuario INQUILINO libre.
    if ($i['idUsuario'] > 0) {
        $sel = $con->prepare("SELECT 1 FROM usuario u
            WHERE u.idUsuario = ? AND u.nivel = 'INQUILINO'
              AND NOT EXISTS (SELECT 1 FROM inquilino i WHERE i.idUsuario = u.idUsuario AND i.idInquilino <> ?)");
        $sel->bind_param('ii', $i['idUsuario'], $idActual);
        $sel->execute();
        if ($sel->get_result()->num_rows === 0) {
            alerta('La cuenta de acceso elegida no es valida o ya esta asignada', 'error', 'inq');
        }
    } else {
        $i['idUsuario'] = null;
    }

    $i['celular'] = $i['celular'] === '' ? null : $i['celular'];
    $i['bloqueo'] = bloqueoInquilinoPorFecha($i['fecha']);
    return $i;
}

// Cuentas de nivel INQUILINO que se pueden asignar (libres o la del inquilino actual).
function cuentas_inquilino_libres(mysqli $con, int $idInquilino = 0): array
{
    $sel = $con->prepare("SELECT u.idUsuario, u.nick, u.nombre FROM usuario u
        WHERE u.nivel = 'INQUILINO'
          AND NOT EXISTS (SELECT 1 FROM inquilino i WHERE i.idUsuario = u.idUsuario AND i.idInquilino <> ?)
        ORDER BY u.nick");
    $sel->bind_param('i', $idInquilino);
    $sel->execute();
    return $sel->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Lista de inquilinos que el usuario actual puede gestionar.
function inquilinos_gestionables(mysqli $con): array
{
    $propietario = es_propietario() ? 1 : 0;
    $yo = usuario_id();
    $sel = $con->prepare('SELECT idInquilino, Nombre, Apellido, dni, bloqueo FROM inquilino
                          WHERE ? = 1 OR idEncargado = ? ORDER BY Apellido, Nombre');
    $sel->bind_param('ii', $propietario, $yo);
    $sel->execute();
    return $sel->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Devuelve el inquilino si el usuario actual puede gestionarlo
// (PROPIETARIO: todos; ENCARGADO: los que registro). Si no, null.
function inquilino_gestionable(mysqli $con, int $id): ?array
{
    $propietario = es_propietario() ? 1 : 0;
    $yo = usuario_id();
    $sel = $con->prepare('SELECT * FROM inquilino WHERE idInquilino = ? AND (? = 1 OR idEncargado = ?)');
    $sel->bind_param('iii', $id, $propietario, $yo);
    $sel->execute();
    return $sel->get_result()->fetch_assoc() ?: null;
}
