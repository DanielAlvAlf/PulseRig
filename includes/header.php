<?php
/* ==========================================================================
   PulseRig — plantilla de cabecera
   Abre el documento HTML, carga fuentes, iconos y CSS, y pinta el menú.
   Se cierra con includes/footer.php.

   Variables que debe definir la página ANTES de incluirla:
     $raiz          ''  en la portada, '../' en las páginas de pages/
                    (prefijo para que las rutas funcionen desde cualquier carpeta)
     $titulo        texto de la pestaña del navegador
     $pagina_actual clave de la página para marcarla en el menú:
                    'inicio', 'equipos', 'almacen', 'outlet', 'estadisticas',
                    'login', 'registro'
   ========================================================================== */

require_once __DIR__ . '/auth.php';

$usuario = usuario_actual();

// Enlaces del menú: clave => [ruta desde la raíz, icono, texto].
// Las páginas que aún no están en PHP siguen apuntando a su .html.
$menu = [
    'inicio'       => ['index.php',               'fa-house',          'Inicio'],
    'equipos'      => ['pages/equipos.html',      'fa-desktop',        'Mis equipos'],
    'almacen'      => ['pages/almacen.html',      'fa-boxes-stacked',  'Almacén'],
    'outlet'       => ['pages/outlet.html',       'fa-tags',           'Outlet'],
    'estadisticas' => ['pages/estadisticas.html', 'fa-chart-column',   'Estadísticas'],
];

/** Devuelve aria-current="page" si $clave es la página actual (resalta el enlace). */
function marcar_actual(string $clave, string $pagina_actual): string
{
    return $clave === $pagina_actual ? ' aria-current="page"' : '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($titulo) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <!-- Fuentes: Barlow Condensed (títulos), Barlow (texto) y Space Mono (datos) -->
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Barlow:wght@400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <!-- Iconos: Font Awesome 6 (versión gratuita) desde el CDN de cdnjs -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="<?= $raiz ?>css/styles.css">
</head>
<body>
  <div class="contenido">

    <!-- ===== CABECERA =====
         Menú común a todas las páginas. Solo cambian aria-current (página
         actual) y la zona de acceso: sin sesión, Entrar y Registro; con
         sesión, saludo y Cerrar sesión. -->
    <header class="menu-principal">
      <div class="contenedor">
        <a href="<?= $raiz ?>index.php" class="marca">
          <!-- Logo: sello redondo con un pulso que se mueve -->
          <span class="marca__sello" data-estado="sano">
            <svg viewBox="0 0 22 14" aria-hidden="true"><path class="pulso pulso--logo" d="M0 7h6l2-5 3 10 2-5h9"></path></svg>
          </span>
          PulseRig
        </a>
        <button class="menu-toggle" type="button" data-toggle="collapse" data-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú">
          <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>
        <nav class="menu-grupo collapse" id="menuPrincipal">
          <ul class="menu-enlaces">
            <?php foreach ($menu as $clave => [$ruta, $icono, $texto]): ?>
              <li><a href="<?= $raiz . $ruta ?>"<?= marcar_actual($clave, $pagina_actual) ?>><i class="fa-solid <?= $icono ?>" aria-hidden="true"></i> <?= $texto ?></a></li>
            <?php endforeach; ?>
          </ul>
          <div class="menu-acceso">
            <?php if ($usuario): ?>
              <!-- Con sesión: saludo (con aviso si es administrador) y salir -->
              <span class="menu-saludo">Hola, <?= e($usuario['nombre']) ?><?= es_admin() ? ' · admin' : '' ?></span>
              <a href="<?= $raiz ?>pages/logout.php" class="btn btn-secundario"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Cerrar sesión</a>
            <?php else: ?>
              <!-- Sin sesión: entrar o registrarse -->
              <a href="<?= $raiz ?>pages/login.php" class="btn btn-secundario"<?= marcar_actual('login', $pagina_actual) ?>><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Entrar</a>
              <a href="<?= $raiz ?>pages/registro.html" class="btn btn-primario"<?= marcar_actual('registro', $pagina_actual) ?>><i class="fa-solid fa-user-plus" aria-hidden="true"></i> Registro</a>
            <?php endif; ?>
          </div>
        </nav>
      </div>
    </header>
    <!-- ===== FIN CABECERA ===== -->
