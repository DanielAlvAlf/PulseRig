/* ==========================================================================
   PulseRig — validación del formulario de registro en el navegador
   Comprueba cada campo con expresiones regulares mientras se escribe y al
   enviar. Las reglas son las mismas que el HTML5 (pattern, minlength…) y
   que el PHP de pages/registro.php, que vuelve a comprobarlo todo.

   Cómo muestra los errores:
     - Escribe el mensaje en el <p class="mensaje-error" id="error-CAMPO">
       que hay debajo de cada campo.
     - Marca el campo con aria-invalid="true" (accesibilidad).
     - Llama a setCustomValidity(): así el navegador también trata el campo
       como no válido y no deja enviar el formulario hasta corregirlo.
   ========================================================================== */

(function () {
  var formulario = document.getElementById('formRegistro');
  if (!formulario) return;   // este script solo actúa en la página de registro

  // --- Reglas: expresión regular + mensaje de error de cada campo ---
  var REGEX_NOMBRE   = /^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ' \-]{2,100}$/;
  var REGEX_EMAIL    = /^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i;   // algo@algo.dominio
  var REGEX_PASSWORD = /^(?=.*[A-Za-z])(?=.*\d).{8,72}$/; // letra + número, 8-72

  var campos = {
    nombre: document.getElementById('nombre'),
    email: document.getElementById('email'),
    password: document.getElementById('password'),
    password2: document.getElementById('password2')
  };

  /**
   * Devuelve el mensaje de error de un campo, o '' si es correcto.
   * Vacío y formato se comprueban por separado para dar mensajes claros.
   */
  function comprobar(nombreCampo) {
    var valor = campos[nombreCampo].value;

    switch (nombreCampo) {
      case 'nombre':
        if (valor.trim() === '') return 'Escribe tu nombre.';
        if (!REGEX_NOMBRE.test(valor.trim())) return 'Entre 2 y 100 letras (se admiten espacios, guion y apóstrofo).';
        return '';

      case 'email':
        if (valor.trim() === '') return 'Escribe tu correo electrónico.';
        if (!REGEX_EMAIL.test(valor.trim())) return 'Escribe un correo válido, por ejemplo nombre@dominio.com.';
        return '';

      case 'password':
        if (valor === '') return 'Escribe una contraseña.';
        if (!REGEX_PASSWORD.test(valor)) return 'Entre 8 y 72 caracteres, con al menos una letra y un número.';
        return '';

      case 'password2':
        if (valor === '') return 'Repite la contraseña.';
        if (valor !== campos.password.value) return 'Las contraseñas no coinciden.';
        return '';
    }
    return '';
  }

  /** Comprueba un campo y muestra u oculta su mensaje. Devuelve true si es válido. */
  function validarCampo(nombreCampo) {
    var campo = campos[nombreCampo];
    var mensaje = comprobar(nombreCampo);
    var parrafoError = document.getElementById('error-' + nombreCampo);

    parrafoError.textContent = mensaje;   // textContent: nunca interpreta HTML
    campo.setCustomValidity(mensaje);     // '' = válido para el navegador

    if (mensaje) {
      campo.setAttribute('aria-invalid', 'true');
    } else {
      campo.removeAttribute('aria-invalid');
    }
    return mensaje === '';
  }

  // --- Eventos de cada campo ---
  Object.keys(campos).forEach(function (nombreCampo) {
    var campo = campos[nombreCampo];

    // Al salir del campo se valida siempre.
    campo.addEventListener('blur', function () {
      validarCampo(nombreCampo);
    });

    // Mientras se escribe, solo se revalida si ya mostraba un error:
    // así el mensaje desaparece en cuanto se corrige, pero no aparece
    // antes de que la persona haya terminado de escribir.
    campo.addEventListener('input', function () {
      if (campo.getAttribute('aria-invalid') === 'true') {
        validarCampo(nombreCampo);
      }
      // Si cambia la contraseña, la repetición puede dejar de coincidir.
      if (nombreCampo === 'password' && campos.password2.value !== '') {
        validarCampo('password2');
      }
    });
  });

  // --- Al enviar: se validan todos y, si alguno falla, no se envía ---
  // El clic en el botón llega antes que la validación nativa del navegador,
  // así que aquí se actualizan todos los mensajes primero.
  formulario.querySelector('[type="submit"]').addEventListener('click', function () {
    Object.keys(campos).forEach(validarCampo);
  });

  formulario.addEventListener('submit', function (evento) {
    var todoValido = true;
    Object.keys(campos).forEach(function (nombreCampo) {
      if (!validarCampo(nombreCampo)) todoValido = false;
    });

    if (!todoValido) {
      evento.preventDefault();
      // Lleva el foco al primer campo con error.
      formulario.querySelector('[aria-invalid="true"]').focus();
    }
  });
})();
