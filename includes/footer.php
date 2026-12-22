<?php
/* ==========================================================================
   PulseRig — plantilla de pie
   Cierra lo que abrió includes/header.php: pie de página, scripts y
   etiquetas </div>, </body> y </html>. Usa la misma variable $raiz.

   Variable opcional que puede definir la página:
     $scripts  lista de JS propios de esa página, con ruta desde la raíz
               (ej.: ['js/validacion.js']). Se cargan después de main.js.
   ========================================================================== */
?>

    <!-- ===== PIE ===== -->
    <footer class="pie-pagina">
      <div class="contenedor">
        <p>PulseRig · Daniel Álvarez Alfonso</p>
        <a href="<?= $raiz ?>pages/publico.html">Ver ficha pública de ejemplo</a>
      </div>
    </footer>
    <!-- ===== FIN PIE ===== -->

  </div>

  <script src="<?= $raiz ?>js/main.js"></script>
  <?php foreach ($scripts ?? [] as $script): ?>
    <script src="<?= $raiz . $script ?>"></script>
  <?php endforeach; ?>
</body>
</html>
