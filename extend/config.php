<?php
// Configuracion general de HOGARPLUS.

// Ruta base del proyecto en la URL (por ejemplo "/HOGARPLUS").
// Se calcula a partir de la carpeta del proyecto dentro de DOCUMENT_ROOT,
// asi el sistema funciona aunque se mueva o se renombre la carpeta.
// Si el calculo no sirve en tu servidor, define BASE_URL antes de incluir este archivo.
if (!defined('BASE_URL')) {
    $raizProyecto = str_replace('\\', '/', realpath(__DIR__ . '/..'));
    $raizServidor = isset($_SERVER['DOCUMENT_ROOT'])
        ? str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT']))
        : '';
    $raizServidor = rtrim($raizServidor, '/');

    if ($raizServidor !== '' && stripos($raizProyecto, $raizServidor) === 0) {
        $base = substr($raizProyecto, strlen($raizServidor));
    } else {
        $base = '';
    }

    define('BASE_URL', rtrim($base, '/'));
    unset($raizProyecto, $raizServidor, $base);
}

// Niveles de usuario del sistema.
const NIVELES_VALIDOS = ['PROPIETARIO', 'ENCARGADO', 'INQUILINO'];
const MEDIOS_PAGO = ['EFECTIVO', 'TRANSFERENCIA', 'YAPE', 'PLIN'];
const ESTADOS_UNIDAD = ['LIBRE', 'OCUPADO', 'MANTENIMIENTO'];

// Escapa un valor para mostrarlo dentro de HTML (evita XSS).
function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// Convierte una fecha de la base de datos (aaaa-mm-dd) a dd/mm/aaaa.
function fecha_dmy(?string $fecha): string
{
    $d = $fecha ? DateTime::createFromFormat('Y-m-d', substr($fecha, 0, 10)) : false;
    return $d ? $d->format('d/m/Y') : '';
}

// Valida una fecha aaaa-mm-dd (la que envia <input type="date">). Devuelve null si no es valida.
function fecha_valida(string $fecha): ?string
{
    $d = DateTime::createFromFormat('!Y-m-d', $fecha);
    return ($d && $d->format('Y-m-d') === $fecha) ? $fecha : null;
}

// Formato de dinero: S/ 1,200.00
function soles($monto): string
{
    return 'S/ ' . number_format((float) $monto, 2);
}

// Redirige a la ventana de aviso (extend/alerta.php) y termina.
// $c = carpeta de destino (us, uni, inq, pag, pe, home, salir, mis), $p = pagina.
function alerta(string $mensaje, string $tipo, string $c, string $p = 'in', array $extra = []): void
{
    header('Location: ' . BASE_URL . '/extend/alerta.php?' . http_build_query(
        ['msj' => $mensaje, 'c' => $c, 'p' => $p, 't' => $tipo] + $extra
    ));
    exit;
}
