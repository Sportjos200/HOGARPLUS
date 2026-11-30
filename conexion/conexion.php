<?php
// Conexión a la base de datos
require_once __DIR__ . '/../extend/config.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (basename(dirname($_SERVER['SCRIPT_FILENAME'])) != 'login') {
    require_once __DIR__ . '/../extend/permiso.php';
}

// Datos de conexion (XAMPP por defecto). Cambialos si tu MySQL usa otro usuario o clave.
const BD_HOST = 'localhost';
const BD_USUARIO = 'root';
const BD_CLAVE = '';
const BD_NOMBRE = 'bdhogarplus';
const BD_PUERTO = 3306;

// Los errores de MySQL se lanzan como excepciones (mysqli_sql_exception).
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Si ocurre un error no controlado, se registra en el log de PHP y el usuario
// ve un aviso amable en lugar de un error tecnico.
set_exception_handler(function (Throwable $error) {
    error_log('HOGARPLUS: ' . $error->getMessage() . ' en ' . $error->getFile() . ':' . $error->getLine());
    if (!headers_sent()) {
        $c = empty($_SESSION['nivel']) ? 'salir' : 'home';
        alerta('Ocurrio un error inesperado. Intenta nuevamente.', 'error', $c, $c);
    }
    echo '<p style="color:red">Ocurrio un error inesperado. Intenta nuevamente.</p>';
});

$con = new mysqli(BD_HOST, BD_USUARIO, BD_CLAVE, BD_NOMBRE, BD_PUERTO);
$con->set_charset('utf8mb4');
