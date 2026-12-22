<?php
/* ==========================================================================
   PulseRig — sesiones y permisos
   La sesión guarda el usuario que ha entrado en $_SESSION['usuario']:
     ['id' => 1, 'nombre' => 'Dani Demo', 'rol' => 'usuario' | 'admin']

   Uso al principio de cada página:
     require_once __DIR__ . '/../includes/auth.php';
     exigir_login($raiz);   // páginas privadas (cualquier usuario con sesión)
     exigir_admin($raiz);   // páginas solo para el administrador
   ========================================================================== */

require_once __DIR__ . '/funciones.php';

// Abre (o recupera) la sesión en cuanto se incluye este archivo.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Devuelve el usuario con sesión iniciada, o null si no hay nadie. */
function usuario_actual(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

/** true si el usuario con sesión es administrador. */
function es_admin(): bool
{
    return (usuario_actual()['rol'] ?? '') === 'admin';
}

/**
 * Guarda en la sesión al usuario que acaba de entrar.
 * session_regenerate_id() cambia el identificador de sesión al entrar,
 * para que nadie pueda reutilizar uno anterior (fijación de sesión).
 */
function iniciar_sesion(array $usuario): void
{
    session_regenerate_id(true);
    $_SESSION['usuario'] = [
        'id'     => (int) $usuario['id'],
        'nombre' => $usuario['nombre'],
        'rol'    => $usuario['rol'],
    ];
}

/** Borra la sesión por completo (datos y cookie). */
function cerrar_sesion(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/** Si no hay sesión, manda al login. */
function exigir_login(string $raiz): void
{
    if (usuario_actual() === null) {
        redirigir($raiz, 'pages/login.php');
    }
}

/** Si no es administrador, manda a la portada (o al login si no hay sesión). */
function exigir_admin(string $raiz): void
{
    exigir_login($raiz);
    if (!es_admin()) {
        redirigir($raiz, 'index.php');
    }
}
