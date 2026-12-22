<?php
/* ==========================================================================
   PulseRig — crear cuenta
   La validación se hace en tres capas, con las MISMAS reglas:
     1. HTML5  (DIW):    type, required, minlength, maxlength y pattern.
     2. JavaScript (DWEC): js/validacion.js, con expresiones regulares y
                           mensajes junto a cada campo.
     3. PHP   (DAWES):   aquí abajo. Es la única que no se puede saltar
                         (las otras dos se desactivan desde el navegador).

   Reglas:
     nombre    2-100 caracteres: letras, espacios, guion y apóstrofo
     email     formato de correo, máximo 150, que no esté ya registrado
     password  8-72 caracteres, con al menos una letra y un número
               (72 es el máximo que admite password_hash con bcrypt)
     password2 igual que password

   Si todo es correcto: INSERT en `usuarios` (rol 'usuario' por defecto),
   se inicia la sesión y se va a Mis equipos.
   ========================================================================== */

$raiz          = '../';
$titulo        = 'Crear cuenta · PulseRig';
$pagina_actual = 'registro';
$scripts       = ['js/validacion.js'];   // validación en el navegador (la carga footer.php)

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/auth.php';

// Con sesión ya iniciada no hace falta registrarse.
if (usuario_actual()) {
    redirigir($raiz, 'pages/equipos.html');
}

// Expresiones regulares de las reglas (las mismas que en el HTML y en el JS).
const REGEX_NOMBRE   = "/^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ' \\-]{2,100}$/u";
const REGEX_PASSWORD = '/^(?=.*[A-Za-z])(?=.*\d).{8,72}$/u';

$datos   = ['nombre' => '', 'email' => ''];   // lo escrito, para no perderlo si hay errores
$errores = [];                                 // campo => mensaje

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['nombre'] = trim($_POST['nombre'] ?? '');
    $datos['email']  = trim($_POST['email'] ?? '');
    $password        = $_POST['password'] ?? '';
    $password2       = $_POST['password2'] ?? '';

    // --- Comprobaciones campo a campo ---
    if (!preg_match(REGEX_NOMBRE, $datos['nombre'])) {
        $errores['nombre'] = 'Entre 2 y 100 letras (se admiten espacios, guion y apóstrofo).';
    }

    if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($datos['email']) > 150) {
        $errores['email'] = 'Escribe un correo válido, por ejemplo nombre@dominio.com.';
    }

    if (!preg_match(REGEX_PASSWORD, $password)) {
        $errores['password'] = 'Entre 8 y 72 caracteres, con al menos una letra y un número.';
    }

    if ($password2 !== $password) {
        $errores['password2'] = 'Las contraseñas no coinciden.';
    }

    // --- El correo no puede estar ya registrado ---
    $pdo = conectar();
    if (!isset($errores['email'])) {
        $consulta = $pdo->prepare('SELECT 1 FROM usuarios WHERE email = ?');
        $consulta->execute([$datos['email']]);
        if ($consulta->fetchColumn()) {
            $errores['email'] = 'Ya existe una cuenta con este correo. ¿Quieres iniciar sesión?';
        }
    }

    // --- Todo correcto: crear la cuenta y entrar ---
    if (!$errores) {
        $insercion = $pdo->prepare(
            'INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)'
        );
        $insercion->execute([
            $datos['nombre'],
            $datos['email'],
            password_hash($password, PASSWORD_DEFAULT),   // nunca se guarda la contraseña tal cual
        ]);

        iniciar_sesion([
            'id'     => $pdo->lastInsertId(),
            'nombre' => $datos['nombre'],
            'rol'    => 'usuario',
        ]);
        redirigir($raiz, 'pages/equipos.html');
    }
}

/** Pinta el mensaje de error de un campo, o un párrafo vacío donde el JS escribirá el suyo. */
function error_campo(string $campo, array $errores): string
{
    return '<p class="mensaje-error" id="error-' . $campo . '" aria-live="polite">'
         . e($errores[$campo] ?? '') . '</p>';
}

/** aria-invalid="true" en los campos con error (los lectores de pantalla lo anuncian). */
function invalido(string $campo, array $errores): string
{
    return isset($errores[$campo]) ? ' aria-invalid="true"' : '';
}

require __DIR__ . '/../includes/header.php';
?>

    <main>
      <div class="contenedor pagina-acceso">
        <div class="pagina-acceso__caja">
          <p class="etiqueta-dato">Alta de usuario</p>
          <h1>Crear cuenta</h1>
          <p class="pagina-acceso__subtitulo">Registra tu primer equipo en un par de minutos.</p>

          <!-- id="formRegistro": js/validacion.js lo busca para validar en el navegador -->
          <form action="registro.php" method="post" id="formRegistro">
            <div class="grupo-campo">
              <label class="etiqueta-campo" for="nombre">Nombre <span class="obligatorio">*</span></label>
              <div class="campo-con-icono">
                <i class="fa-solid fa-user" aria-hidden="true"></i>
                <input class="campo" type="text" id="nombre" name="nombre"
                       minlength="2" maxlength="100" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ' \-]{2,100}"
                       title="Entre 2 y 100 letras (se admiten espacios, guion y apóstrofo)"
                       autocomplete="name" value="<?= e($datos['nombre']) ?>"
                       aria-describedby="error-nombre" required<?= invalido('nombre', $errores) ?>>
              </div>
              <?= error_campo('nombre', $errores) ?>
            </div>

            <div class="grupo-campo">
              <label class="etiqueta-campo" for="email">Correo electrónico <span class="obligatorio">*</span></label>
              <div class="campo-con-icono">
                <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                <input class="campo" type="email" id="email" name="email" maxlength="150"
                       autocomplete="email" value="<?= e($datos['email']) ?>"
                       aria-describedby="error-email" required<?= invalido('email', $errores) ?>>
              </div>
              <?= error_campo('email', $errores) ?>
            </div>

            <div class="grupo-campo">
              <label class="etiqueta-campo" for="password">Contraseña <span class="obligatorio">*</span></label>
              <div class="campo-con-icono">
                <i class="fa-solid fa-lock" aria-hidden="true"></i>
                <input class="campo" type="password" id="password" name="password"
                       minlength="8" maxlength="72" pattern="(?=.*[A-Za-z])(?=.*\d).{8,72}"
                       title="Entre 8 y 72 caracteres, con al menos una letra y un número"
                       autocomplete="new-password"
                       aria-describedby="ayuda-password error-password" required<?= invalido('password', $errores) ?>>
              </div>
              <p class="texto-ayuda" id="ayuda-password">Mínimo 8 caracteres, con al menos una letra y un número.</p>
              <?= error_campo('password', $errores) ?>
            </div>

            <div class="grupo-campo">
              <label class="etiqueta-campo" for="password2">Repite la contraseña <span class="obligatorio">*</span></label>
              <div class="campo-con-icono">
                <i class="fa-solid fa-lock" aria-hidden="true"></i>
                <input class="campo" type="password" id="password2" name="password2" maxlength="72"
                       autocomplete="new-password"
                       aria-describedby="error-password2" required<?= invalido('password2', $errores) ?>>
              </div>
              <?= error_campo('password2', $errores) ?>
            </div>

            <div class="acciones-formulario">
              <a href="../index.php" class="btn btn-secundario">Cancelar</a>
              <button type="submit" class="btn btn-primario"><i class="fa-solid fa-user-plus" aria-hidden="true"></i> Crear cuenta</button>
            </div>
          </form>

          <p class="pagina-acceso__pie">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
        </div>
      </div>
    </main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
