<?php
include '../conexion/conexion.php';

function redirigir_login(string $mensaje, string $tipo = 'error', string $destino = 'salir'): void
{
    header('location:../extend/alerta.php?' . http_build_query([
        'msj' => $mensaje, 'c' => $destino, 'p' => $destino, 't' => $tipo
    ]));
    exit;
}

// Comprueba la contrasena. Acepta hashes de password_hash() y, para no dejar
// fuera a los usuarios antiguos, tambien los SHA1 que usaba el sistema anterior.
function verificar_password(string $pass, string $hash, mysqli $con): bool
{
    if (!empty(password_get_info($hash)['algo'])) {
        return password_verify($pass, $hash);
    }

    if (strlen($hash) === 40 && ctype_xdigit($hash)) {
        // El sistema anterior aplicaba htmlentities y real_escape_string antes de SHA1.
        $variantes = [$pass, $con->real_escape_string(htmlentities($pass))];
        foreach ($variantes as $variante) {
            if (hash_equals(strtolower($hash), sha1($variante))) {
                return true;
            }
        }
    }

    return false;
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    redirigir_login('Utiliza el formulario');
}

$usuario = trim((string) ($_POST['usuario'] ?? ''));
$pass = (string) ($_POST['contra'] ?? '');

if ($usuario === '' || $pass === '' || strpos($usuario, ' ') !== false || strpos($pass, ' ') !== false) {
    redirigir_login('El formato no es correcto');
}

$sel = $con->prepare("SELECT idUsuario, nick, nombre, nivel, correo, foto, pass FROM usuario WHERE nick = ? AND bloqueo = 1");
$sel->bind_param('s', $usuario);
$sel->execute();
$datos = $sel->get_result()->fetch_assoc();
$sel->close();

if (!$datos || !verificar_password($pass, $datos['pass'], $con)) {
    redirigir_login('Usuario o contraseña incorrecto');
}

if (!in_array($datos['nivel'], NIVELES_VALIDOS, true)) {
    redirigir_login('No tienes permisos');
}

// Migrar hashes antiguos (SHA1) o desactualizados al algoritmo actual.
if (password_needs_rehash($datos['pass'], PASSWORD_DEFAULT)) {
    $nuevo = password_hash($pass, PASSWORD_DEFAULT);
    $up = $con->prepare("UPDATE usuario SET pass = ? WHERE idUsuario = ?");
    $up->bind_param('si', $nuevo, $datos['idUsuario']);
    $up->execute();
    $up->close();
}

// Nuevo identificador de sesion al iniciar sesion (evita fijacion de sesion).
session_regenerate_id(true);
$_SESSION['idUsuario'] = (int) $datos['idUsuario'];
$_SESSION['nick'] = $datos['nick'];
$_SESSION['nombre'] = $datos['nombre'];
$_SESSION['nivel'] = $datos['nivel'];
$_SESSION['correo'] = $datos['correo'];
$_SESSION['foto'] = $datos['foto'];

$con->close();
redirigir_login('Bienvenido', 'success', 'home');
