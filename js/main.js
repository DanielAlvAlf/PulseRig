/* ==========================================================================
   PulseRig — interacciones de la interfaz
   Sustituye al JavaScript de Bootstrap. Solo hace tres cosas, y todas
   consisten en poner o quitar la clase .show (el CSS decide cómo se ve):

     1. Desplegables (data-toggle="collapse"): menú ☰ y panel de filtros.
     2. Ventanas de confirmación (data-toggle="modal"): las abre.
     3. Cerrar ventanas: botón con data-dismiss="modal", clic en el fondo
        oscuro o tecla Escape.

   Uso en el HTML:
     <button data-toggle="collapse" data-target="#idDelPanel">…</button>
     <button data-toggle="modal" data-target="#idDeLaVentana">…</button>
     <button data-dismiss="modal">Cancelar</button>  (dentro de la ventana)
   ========================================================================== */

document.addEventListener('click', function (evento) {
  // --- 1 y 2: botones que abren algo ---
  var boton = evento.target.closest('[data-toggle]');
  if (boton) {
    var destino = document.querySelector(boton.getAttribute('data-target'));
    if (!destino) return;

    if (boton.getAttribute('data-toggle') === 'collapse') {
      var abierto = destino.classList.toggle('show');
      boton.setAttribute('aria-expanded', abierto ? 'true' : 'false');
    } else if (boton.getAttribute('data-toggle') === 'modal') {
      destino.classList.add('show');
    }
    return;
  }

  // --- 3: cerrar una ventana con su botón o pulsando en el fondo ---
  var cerrar = evento.target.closest('[data-dismiss="modal"]');
  if (cerrar) {
    cerrar.closest('.modal-confirmacion').classList.remove('show');
  } else if (evento.target.classList.contains('modal-confirmacion')) {
    evento.target.classList.remove('show');
  }
});

// --- 3: cerrar la ventana abierta con la tecla Escape ---
document.addEventListener('keydown', function (evento) {
  if (evento.key !== 'Escape') return;
  var ventana = document.querySelector('.modal-confirmacion.show');
  if (ventana) ventana.classList.remove('show');
});
