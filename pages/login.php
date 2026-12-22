<?php
/* ==========================================================================
   PulseRig — iniciar sesión
   1. Si ya hay sesión, no tiene sentido entrar otra vez: va a Mis equipos.
   2. Al enviar el formulario (POST) se comprueba el correo y la contraseña
      contra la tabla `usuarios`. Si son correctos se guarda el usuario en
      la sesión (con su rol) y se redirige; si no, se vuelve a mostrar el
      formulario con un mensaje de error y el correo ya escrito.
   ========================================================================== */

$raiz          = '../';
$titulo        = 'Iniciar sesión · PulseRig';
$pagina_actual = 'login';

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/auth.php';

// --- 1. Ya hay sesión: fuera del login ---
if (usuario_actual()) {
    redirigir($raiz, 'pages/equipos.html');
}

$email = '';
$error = '';

// --- 2. Se ha enviado el formulario ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Escribe tu correo y tu contraseña.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo no tiene un formato válido.';
    } else {
        // Consulta preparada: el correo nunca se pega dentro del SQL.
        $consulta = conectar()->prepare(
            'SELECT id, nombre, password_hash, rol FROM usuarios WHERE email = ?'
        );
        $consulta->execute([$email]);
        $fila = $consulta->fetch();

        // password_verify compara la contraseña con el hash guardado.
        // El mensaje es el mismo falle el correo o la contraseña, para no
        // revelar qué correos están registrados.
        if ($fila && password_verify($password, $fila['password_hash'])) {
            iniciar_sesion($fila);
            redirigir($raiz, 'pages/equipos.html');
        }
        $error = 'Correo o contraseña incorrectos.';
    }
}

require __DIR__ . '/../includes/header.php';
?>

    <main>
      <div class="contenedor pagina-acceso">
        <div class="pagina-acceso__caja">
          <p class="etiqueta-dato">Hoja de acceso</p>
          <h1>Iniciar sesión</h1>
          <p class="pagina-acceso__subtitulo">Accede a tus equipos, tu almacén y tus anuncios del Outlet.</p>

          <!-- El formulario se envía a esta misma página por POST -->
          <form action="login.php" method="post">
            <div class="grupo-campo">
              <label class="etiqueta-campo" for="email">Correo electrónico <span class="obligatorio">*</span></label>
              <div class="campo-con-icono">
                <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                <input class="campo" type="email" id="email" name="email" maxlength="150" autocomplete="email" value="<?= e($email) ?>" required>
              </div>
            </div>
            <div class="grupo-campo">
              <label class="etiqueta-campo" for="password">Contraseña <span class="obligatorio">*</span></label>
              <div class="campo-con-icono">
                <i class="fa-solid fa-lock" aria-hidden="true"></i>
                <input class="campo" type="password" id="password" name="password" autocomplete="current-password" required>
              </div>
            </div>

            <?php if ($error): ?>
              <!-- Error de acceso: role="alert" hace que los lectores de pantalla lo anuncien -->
              <p class="mensaje-error" role="alert"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> <?= e($error) ?></p>
            <?php endif; ?>

            <div class="acciones-formulario">
              <a href="../index.php" class="btn btn-secundario">Cancelar</a>
              <button type="submit" class="btn btn-primario"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Entrar</button>
            </div>
          </form>

          <p class="pagina-acceso__pie">¿Todavía no tienes cuenta? <a href="registro.html">Regístrate</a></p>
        </div>
      </div>
    </main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
