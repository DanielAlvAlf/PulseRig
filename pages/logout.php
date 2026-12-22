<?php
/* ==========================================================================
   PulseRig — cerrar sesión
   No tiene vista: borra la sesión y vuelve a la portada.
   ========================================================================== */

require_once __DIR__ . '/../includes/auth.php';

cerrar_sesion();
redirigir('../', 'index.php');
