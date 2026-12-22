<?php
/* ==========================================================================
   PORTADA DE PULSERIG · Rediseño "hoja de calco"
   La página parece un plano técnico. Tiene 4 bloques:
     1. Hero: texto + despiece de una torre de ejemplo con su cajetín.
     2. Monitor de constantes: un canal con pulso animado por cada equipo.
     3. Lista de piezas: tabla de componentes con su garantía.
     4. Funciones: tres tarjetas con lo que hace la aplicación.

   Colores de estado: cualquier elemento con data-estado="sano | atencion | critico"
   se pinta con el color de ese estado (ver styles.css, sección ESTADOS).

   Es una página pública: no exige sesión. Los datos siguen siendo de
   ejemplo; más adelante se leerán de la base de datos.
   ========================================================================== */

$raiz          = '';            // la portada está en la raíz del proyecto
$titulo        = 'PulseRig — Bitácora de mantenimiento y salud de tu hardware';
$pagina_actual = 'inicio';

require __DIR__ . '/includes/header.php';
?>

    <main>
      <div class="contenedor">

        <!-- ===== 1. HERO ===== -->
        <section class="hero portada">
          <div class="hero__texto">
            <p class="etiqueta-dato">Hoja 1 de 1 · Inventario de hardware</p>
            <h1>Conoce cada pieza de tu equipo</h1>
            <p class="hero__descripcion">
              Registra los componentes de tus torres, portátiles y servidores. PulseRig sigue sus garantías,
              temperaturas y mantenimientos, y te da el pulso de cada equipo en un Health Score de 0 a 100.
            </p>
            <div class="hero__acciones">
              <a href="pages/registro.html" class="btn btn-primario"><i class="fa-solid fa-pen-ruler" aria-hidden="true"></i> Dibujar mi primer equipo</a>
              <a href="pages/outlet.html" class="btn btn-secundario"><i class="fa-solid fa-tags" aria-hidden="true"></i> Ver el Outlet</a>
            </div>
          </div>

          <!-- Despiece de ejemplo: dibujo de la torre + cajetín del plano -->
          <figure class="despiece">
            <div class="despiece__dibujo">
              <svg viewBox="0 0 580 450" role="img" aria-label="Despiece de ejemplo de una torre con cinco componentes señalados">

                <!-- Piezas de la torre (solo contorno) -->
                <g class="despiece__piezas">
                  <rect x="30" y="20" width="250" height="400"></rect>   <!-- caja -->
                  <rect x="48" y="38" width="200" height="250" stroke-dasharray="5 4"></rect> <!-- placa base -->
                  <rect x="110" y="80" width="72" height="72"></rect>    <!-- disipador CPU -->
                  <circle cx="146" cy="116" r="24"></circle>
                  <rect x="198" y="66" width="8" height="96"></rect>     <!-- RAM -->
                  <rect x="212" y="66" width="8" height="96"></rect>
                  <rect x="122" y="178" width="46" height="12"></rect>   <!-- SSD -->
                  <rect x="80" y="226" width="236" height="44"></rect>   <!-- GPU -->
                  <circle cx="146" cy="248" r="16"></circle>
                  <circle cx="222" cy="248" r="16"></circle>
                  <rect x="48" y="330" width="120" height="70"></rect>   <!-- fuente -->
                  <circle cx="108" cy="365" r="22"></circle>
                </g>

                <!-- LED de la CPU: parpadea como un latido -->
                <circle class="latido" data-estado="sano" cx="146" cy="116" r="4"></circle>

                <!-- Líneas que unen cada pieza con su etiqueta -->
                <g class="despiece__lineas">
                  <polyline points="170,104 300,60 340,60"></polyline>
                  <polyline points="220,90 300,130 340,130"></polyline>
                  <polyline points="168,184 300,200 340,200"></polyline>
                  <polyline points="316,248 340,270"></polyline>
                  <polyline points="168,365 300,350 340,350"></polyline>
                </g>

                <!-- Etiquetas: número, modelo y dato (el color lo da data-estado) -->
                <g class="despiece__etiquetas">
                  <circle cx="352" cy="60" r="11"></circle><text class="despiece__num" x="352" y="64">1</text>
                  <text class="despiece__modelo" x="372" y="58">Ryzen 7 7800X3D</text>
                  <text data-estado="sano" x="372" y="76">71 °C en carga</text>

                  <circle cx="352" cy="130" r="11"></circle><text class="despiece__num" x="352" y="134">2</text>
                  <text class="despiece__modelo" x="372" y="128">Vengeance DDR5-6000</text>
                  <text data-estado="sano" x="372" y="146">garantía de por vida</text>

                  <circle cx="352" cy="200" r="11"></circle><text class="despiece__num" x="352" y="204">3</text>
                  <text class="despiece__modelo" x="372" y="198">Samsung 990 PRO 1 TB</text>
                  <text data-estado="sano" x="372" y="216">garantía hasta 03/2029</text>

                  <circle cx="352" cy="270" r="11"></circle><text class="despiece__num" x="352" y="274">4</text>
                  <text class="despiece__modelo" x="372" y="268">RTX 4070 SUPER Ventus 2X</text>
                  <text data-estado="atencion" x="372" y="286">garantía caduca en 23 días</text>

                  <circle cx="352" cy="350" r="11"></circle><text class="despiece__num" x="352" y="354">5</text>
                  <text class="despiece__modelo" x="372" y="348">Corsair RM850e</text>
                  <text data-estado="sano" x="372" y="366">garantía hasta 02/2031</text>
                </g>
              </svg>
            </div>

            <!-- Cajetín: el recuadro de datos que llevan los planos en una esquina -->
            <div class="cajetin">
              <div>
                <span class="etiqueta-dato">Plano</span>
                <strong>Torre principal</strong>
              </div>
              <div>
                <span class="etiqueta-dato">Revisado</span>
                <strong class="cifra">04/10/2026</strong>
              </div>
              <div data-estado="sano">
                <span class="etiqueta-dato">Health Score</span>
                <strong class="cajetin__puntuacion">85 · Sano</strong>
              </div>
              <div class="cajetin__pulso" data-estado="sano">
                <span class="etiqueta-dato">Pulso</span>
                <svg viewBox="0 0 300 40" preserveAspectRatio="none" aria-hidden="true"><path class="pulso pulso--lento" d="M0 24h40l6-4 6 4h10l5 10 8-30 8 26 5-6h22l8-5 8 5h44l6-4 6 4h10l5 10 8-30 8 26 5-6h22l8-5 8 5h34"></path></svg>
              </div>
            </div>
            <figcaption class="texto-pequeno">Datos de ejemplo</figcaption>
          </figure>
        </section>
        <!-- ===== FIN HERO ===== -->

        <!-- ===== 2. MONITOR DE CONSTANTES ===== -->
        <section class="seccion-publica">
          <div class="seccion-publica__intro">
            <h2>Constantes de tus equipos</h2>
            <p class="texto-secundario">
              Cada equipo late a su ritmo. Si algo se calienta o se queda sin mantenimiento, el pulso cambia
              y el Health Score baja:
              <span data-estado="critico">0–39 crítico</span> ·
              <span data-estado="atencion">40–69 atención</span> ·
              <span data-estado="sano">70–100 sano</span>.
            </p>
          </div>

          <div class="monitor">
            <p class="monitor__cabecera etiqueta-dato">
              <span><span class="latido" data-estado="sano">●</span> Monitor · 3 equipos</span>
              <span>Datos de ejemplo</span>
            </p>

            <!-- Un canal por equipo: nombre, pulso y puntuación. data-estado colorea todo el canal -->
            <div class="monitor__canal" data-estado="sano">
              <div>
                <strong>Torre principal</strong>
                <span class="etiqueta-dato">CPU 58 °C · mant. 12 d</span>
              </div>
              <svg viewBox="0 0 300 60" preserveAspectRatio="none" aria-hidden="true"><path class="pulso pulso--lento" d="M0 34h40l6-4 6 4h10l5 12 8-40 8 36 5-8h22l8-6 8 6h44l6-4 6 4h10l5 12 8-40 8 36 5-8h22l8-6 8 6h34"></path></svg>
              <p class="monitor__lectura"><span class="monitor__cifra">85</span> Sano</p>
            </div>

            <div class="monitor__canal" data-estado="atencion">
              <div>
                <strong>Portátil de trabajo</strong>
                <span class="etiqueta-dato">CPU 88 °C · mant. 94 d</span>
              </div>
              <svg viewBox="0 0 300 60" preserveAspectRatio="none" aria-hidden="true"><path class="pulso pulso--rapido" d="M0 34h22l5 12 7-36 7 32 5-6h12l5 12 7-30 7 26 4-6h30l6-4 6 4h8l5 12 7-38 7 34 5-8h16l5 12 7-28 7 24 4-6h40"></path></svg>
              <p class="monitor__lectura"><span class="monitor__cifra">54</span> Atención</p>
            </div>

            <div class="monitor__canal" data-estado="critico">
              <div>
                <strong>Servidor casero</strong>
                <span class="etiqueta-dato">mant. 210 d · garantía caducada</span>
              </div>
              <svg viewBox="0 0 300 60" preserveAspectRatio="none" aria-hidden="true"><path class="pulso" d="M0 34h90l4 6 6-20 6 18 4-4h120l4 6 6-14 6 12 4-4h50"></path></svg>
              <p class="monitor__lectura"><span class="monitor__cifra">32</span> Crítico</p>
            </div>
          </div>
        </section>
        <!-- ===== FIN MONITOR ===== -->

        <!-- ===== 3. LISTA DE PIEZAS ===== -->
        <section class="seccion-publica">
          <div class="seccion-publica__intro">
            <h2>Lista de piezas</h2>
            <p class="texto-secundario">Cada componente lleva su garantía y su estado. Las piezas sin montar van al almacén.</p>
          </div>
          <div class="tabla-plano">
            <table>
              <thead>
                <tr><th>Ref.</th><th>Componente</th><th>Modelo</th><th>Garantía</th><th>Dónde</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>CPU</td><td>AMD Ryzen 7 7800X3D</td><td data-estado="sano">hasta 03/2027</td><td>Torre principal</td></tr>
                <tr><td>4</td><td>GPU</td><td>MSI RTX 4070 SUPER Ventus 2X</td><td data-estado="atencion">caduca en 23 días</td><td>Torre principal</td></tr>
                <tr><td>—</td><td>Refrigeración</td><td>Noctua NH-D15</td><td data-estado="sano">hasta 08/2030</td><td>Almacén</td></tr>
                <tr><td>—</td><td>Almacenamiento</td><td>WD Blue 4 TB</td><td data-estado="critico">caducada</td><td>Almacén</td></tr>
              </tbody>
            </table>
          </div>
        </section>
        <!-- ===== FIN LISTA DE PIEZAS ===== -->

        <!-- ===== 4. FUNCIONES ===== -->
        <section class="seccion-publica">
          <div class="rejilla">
            <article class="funcion">
              <p class="etiqueta-dato">Escala 0–100</p>
              <h3>Health Score</h3>
              <p class="texto-secundario">Temperaturas, días desde el último mantenimiento y garantías en una cifra por equipo.</p>
            </article>
            <article class="funcion">
              <p class="etiqueta-dato">Piezas sin montar</p>
              <h3>Almacén</h3>
              <p class="texto-secundario">Repuestos, piezas retiradas y compras sin instalar, con su procedencia.</p>
            </article>
            <article class="funcion">
              <p class="etiqueta-dato">Comprar y vender</p>
              <h3>Outlet con certificado</h3>
              <p class="texto-secundario">Vende las piezas que sobran con su Health Score real: el comprador ve su historial.</p>
            </article>
          </div>
        </section>
        <!-- ===== FIN FUNCIONES ===== -->

      </div>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
