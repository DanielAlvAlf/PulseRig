<?php
/* ==========================================================================
   PulseRig — funciones comunes
   Pequeñas utilidades que usan todas las páginas.
   ========================================================================== */

/**
 * Escapa un texto para mostrarlo en el HTML sin riesgo (evita XSS).
 * Todo dato que venga del usuario o de la base de datos pasa por aquí:
 *   <?= e($usuario['nombre']) ?>
 */
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Redirige a otra página y termina el script.
 * $ruta es relativa a la raíz del proyecto, por ejemplo 'pages/login.php'.
 */
function redirigir(string $raiz, string $ruta): void
{
    header('Location: ' . $raiz . $ruta);
    exit;
}
