<?php
/* ==========================================================================
   PulseRig — conexión a la base de datos
   Único sitio con los datos de acceso a MySQL/MariaDB. Al desplegar en
   AWS solo hay que cambiar estas cuatro constantes.

   Uso en cualquier página:
     require_once __DIR__ . '/../config/conexion.php';
     $pdo = conectar();
   ========================================================================== */

define('BD_HOST', 'localhost');
define('BD_NOMBRE', 'pulserig');
define('BD_USUARIO', 'root');
define('BD_CLAVE', '');            // XAMPP: root sin contraseña

/**
 * Devuelve la conexión PDO. Se crea la primera vez que se pide y las
 * siguientes llamadas reutilizan la misma (variable static).
 */
function conectar(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . BD_HOST . ';dbname=' . BD_NOMBRE . ';charset=utf8mb4';
        $pdo = new PDO($dsn, BD_USUARIO, BD_CLAVE, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // los fallos lanzan excepción
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // filas como arrays asociativos
            PDO::ATTR_EMULATE_PREPARES   => false,                   // consultas preparadas reales
        ]);
    }

    return $pdo;
}
