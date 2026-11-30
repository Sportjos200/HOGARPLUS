<?php
// Control de acceso: sesion iniciada y nivel de usuario.
require_once __DIR__ . '/config.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('requerir_nivel')) {
    function es_peticion_ajax(): bool
    {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    // Detiene la peticion si no hay sesion o si el nivel del usuario
    // no esta entre los permitidos para esta pagina o accion.
    function requerir_nivel(array $permitidos = NIVELES_VALIDOS): void
    {
        $nivel = $_SESSION['nivel'] ?? null;

        // Las sesiones abiertas con la version anterior no tienen idUsuario.
        if (!in_array($nivel, NIVELES_VALIDOS, true) || empty($_SESSION['idUsuario'])) {
            $_SESSION = [];
            if (es_peticion_ajax()) {
                http_response_code(401);
                echo "<label style='color:red;'>La sesion ha expirado</label>";
                exit;
            }
            header('Location: ' . BASE_URL . '/');
            exit;
        }

        if (!in_array($nivel, $permitidos, true)) {
            http_response_code(403);
            if (es_peticion_ajax()) {
                echo "<label style='color:red;'>No tienes permisos para esta accion</label>";
                exit;
            }
            header('Location: ' . BASE_URL . '/extend/alerta.php?' . http_build_query([
                'msj' => 'No tienes permisos para esta accion', 'c' => 'home', 'p' => 'home', 't' => 'error'
            ]));
            exit;
        }
    }
}

if (!function_exists('csrf_token')) {
    function usuario_id(): int
    {
        return (int) ($_SESSION['idUsuario'] ?? 0);
    }

    function es_propietario(): bool
    {
        return ($_SESSION['nivel'] ?? '') === 'PROPIETARIO';
    }

    // Token CSRF: cada formulario que cambia datos lo envia y el controlador lo comprueba,
    // asi otra pagina no puede enviar formularios en nombre del usuario.
    function csrf_token(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    function csrf_campo(): string
    {
        return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
    }

    // Exige que la peticion sea POST y traiga un token CSRF valido.
    function exigir_post_csrf(string $c, string $p = 'in'): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            alerta('Utiliza el formulario', 'error', $c, $p);
        }
        $token = (string) ($_POST['csrf'] ?? '');
        if ($token === '' || !hash_equals(csrf_token(), $token)) {
            alerta('El formulario expiro. Vuelve a intentarlo', 'error', $c, $p);
        }
    }
}

// Todas las paginas que incluyen este archivo exigen una sesion valida.
requerir_nivel();
