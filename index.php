<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>IEEH | Simulador de acciones afirmativas</title>
  <link rel="icon" type="image/png" href="images/icons/IEEH.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="vendor/select2/select2.min.css">
  <link rel="stylesheet" href="css/institucional.css">
</head>
<body>
  <header class="site-header">
    <div class="header-content">
      <div class="brand">
        <a class="brand-home" href="#inicio" aria-label="Ir al inicio">
          <span class="logo-frame"><img src="images/IEEH.png" alt="Logotipo IEEH" id="logoIEEH"></span>
        </a>
        <div class="brand-text">
          <a class="brand-title" href="#inicio">Instituto Estatal Electoral de Hidalgo</a>
          <h1>Simulador para la Integración de Grupos de Atención Prioritaria</h1>
          <p>Consulta la información sobre la integración de las planillas de postulación para cada municipio del estado de Hidalgo.</p>
        </div>
      </div>
      <nav class="main-tabs" aria-label="Pestañas principales">
        <div class="tabs-shell" data-active-tab="simulador">
          <button class="tab-button is-active" type="button" data-tab="simulador" aria-selected="true">
            <span class="tab-icon"><i data-lucide="layout-grid" aria-hidden="true"></i></span>
            <span class="tab-text">Simulador de Integración</span>
          </button>
          <button class="tab-button" type="button" data-tab="competitividad" aria-selected="false">
            <span class="tab-icon"><i data-lucide="bar-chart-3" aria-hidden="true"></i></span>
            <span class="tab-text">Competitividad y Rentabilidad</span>
          </button>
        </div>
      </nav>
      <div class="header-actions">
        <details class="accessibility-controls">
          <summary aria-label="Abrir opciones de accesibilidad" title="Accesibilidad">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line><line x1="11" y1="8" x2="11" y2="14"></line><line x1="8" y1="11" x2="14" y2="11"></line></svg>
          </summary>
          <div class="accessibility-panel" aria-labelledby="accessibilityTitle">
            <h2 id="accessibilityTitle">Accesibilidad</h2>
            <p>Ajustar tamaño de texto</p>
            <div class="text-size-controls" role="group" aria-label="Ajustar tamaño del texto">
              <button id="decreaseTextSize" type="button" aria-label="Reducir tamaño del texto">A−</button>
              <output id="textSizeValue" aria-live="polite" aria-atomic="true">100%</output>
              <button id="increaseTextSize" type="button" aria-label="Aumentar tamaño del texto">A+</button>
            </div>
            <button id="resetTextSize" class="text-size-reset" type="button">Restablecer</button>
          </div>
        </details>
        <label class="switch" title="Cambiar tema">
          <span class="sun"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g fill="#ffd43b"><circle r="5" cy="12" cx="12"></circle><path d="m21 13h-1a1 1 0 0 1 0-2h1a1 1 0 0 1 0 2zm-17 0h-1a1 1 0 0 1 0-2h1a1 1 0 0 1 0 2zm13.66-5.66a1 1 0 0 1 -.66-.29 1 1 0 0 1 0-1.41l.71-.71a1 1 0 1 1 1.41 1.41l-.71.71a1 1 0 0 1 -.75.29zm-12.02 12.02a1 1 0 0 1 -.71-.29 1 1 0 0 1 0-1.41l.71-.66a1 1 0 0 1 1.41 1.41l-.71.71a1 1 0 0 1 -.7.24zm6.36-14.36a1 1 0 0 1 -1-1v-1a1 1 0 0 1 2 0v1a1 1 0 0 1 -1 1zm0 17a1 1 0 0 1 -1-1v-1a1 1 0 0 1 2 0v1a1 1 0 0 1 -1 1zm-5.66-14.66a1 1 0 0 1 -.7-.29l-.71-.71a1 1 0 0 1 1.41-1.41l.71.71a1 1 0 0 1 0 1.41 1 1 0 0 1 -.71.29zm12.02 12.02a1 1 0 0 1 -.7-.29l-.66-.71a1 1 0 0 1 1.36-1.36l.71.71a1 1 0 0 1 0 1.41 1 1 0 0 1 -.71.24z"></path></g></svg></span>
          <span class="moon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><path d="m223.5 32c-123.5 0-223.5 100.3-223.5 224s100 224 223.5 224c60.6 0 115.5-24.2 155.8-63.4 5-4.9 6.3-12.5 3.1-18.7s-10.1-9.7-17-8.5c-9.8 1.7-19.8 2.6-30.1 2.6-96.9 0-175.5-78.8-175.5-176 0-65.8 36-123.1 89.3-153.3 6.1-3.5 9.2-10.5 7.7-17.3s-7.3-11.9-14.3-12.5c-6.3-.5-12.6-.8-19-.8z"></path></svg></span>   
          <input type="checkbox" class="input" id="darkModeToggle">
          <span class="slider"></span>
        </label>
      </div>
    </div>
  </header>

  <dialog class="token-settings-dialog" id="tokenSettingsDialog" aria-labelledby="tokenSettingsTitle">
    <div class="token-settings-panel">
      <div class="token-settings-heading">
        <div>
          <span class="token-settings-eyebrow">Administración</span>
          <h2 id="tokenSettingsTitle">Configuración</h2>
        </div>
        <button class="token-settings-close" id="closeTokenSettings" type="button" aria-label="Cerrar configuración">
          <i data-lucide="x" aria-hidden="true"></i>
        </button>
      </div>
      <p class="token-settings-description">Inicia sesión como administrador y elige una de las acciones. Cada sección se guarda por separado.</p>

      <div class="token-settings-section" id="adminSection">
        <span class="token-settings-eyebrow" id="adminSectionEyebrow">Acceso de administrador</span>
        <div id="adminLoginFields">
          <label class="token-settings-label" for="adminUsername">Usuario administrador</label>
          <input class="token-settings-input" id="adminUsername" type="text" autocomplete="username">
          <label class="token-settings-label" for="adminPassword">Contraseña</label>
          <input class="token-settings-input" id="adminPassword" type="password" autocomplete="current-password">
          <div class="token-settings-actions" id="verificarAdminActions">
            <button class="token-settings-save" id="verificarAdmin" type="button">Verificar acceso</button>
          </div>
        </div>
        <div class="token-settings-actions" id="adminVerifiedActions" hidden>
          <button class="token-settings-cancel" id="cerrarConfiguracion" type="button">Cerrar ventana</button>
        </div>
        <p class="token-settings-status" id="adminStatus" role="status" aria-live="polite" hidden></p>
      </div>

      <section class="token-settings-section" id="inegiSection" aria-labelledby="inegiSectionTitle" hidden>
        <h3 id="inegiSectionTitle">Token de INEGI</h3>
        <p class="token-settings-description">Reemplaza la credencial que usa el simulador para consultar los indicadores.</p>
        <label class="token-settings-label" for="newInegiToken">Token nuevo</label>
        <input class="token-settings-input" id="newInegiToken" type="password" autocomplete="new-password" placeholder="Pega aquí el token nuevo">
        <div class="token-settings-actions">
          <button class="token-settings-save" id="guardarInegiToken" type="button">Guardar token</button>
        </div>
        <p class="token-settings-status" id="inegiStatus" role="status" aria-live="polite" hidden></p>
      </section>

      <section class="token-settings-section" id="apiSection" aria-labelledby="apiSectionTitle" hidden>
        <h3 id="apiSectionTitle">API de municipios</h3>
        <p class="token-settings-description">Genera una clave para que otra aplicación consulte los municipios. Generar una clave nueva invalida la anterior.</p>
        <p><a href="api/documentacion.html" target="_blank" rel="noopener noreferrer">Ver documentación de la API</a></p>
        <label class="token-settings-label" for="apiEndpointUrl">Endpoint</label>
        <input class="token-settings-input" id="apiEndpointUrl" type="text" readonly>
        <div id="apiKeyResult" hidden>
          <label class="token-settings-label" for="apiKeyValue">Clave de API (cópiala ahora, no se volverá a mostrar)</label>
          <input class="token-settings-input" id="apiKeyValue" type="text" readonly>
          <div class="token-settings-actions">
            <button class="token-settings-cancel" id="copiarApiKey" type="button">Copiar clave</button>
          </div>
        </div>
        <div class="token-settings-actions">
          <button class="token-settings-save" id="generarApiKey" type="button">Generar clave de API</button>
        </div>
        <p class="token-settings-status" id="apiStatus" role="status" aria-live="polite" hidden></p>
      </section>

      <section class="token-settings-section" id="cacheSection" aria-labelledby="cacheSectionTitle" hidden>
        <h3 id="cacheSectionTitle">Caché de datos</h3>
        <p class="token-settings-description">Actualiza las fuentes o consulta cuántos archivos están vigentes y obsoletos.</p>
        <div id="cacheSummary" class="token-settings-description" aria-live="polite">Consultando resumen...</div>
        <div class="token-settings-actions">
          <button class="token-settings-save" id="actualizarCatalogos" type="button">Actualizar catálogos</button>
          <button class="token-settings-save" id="actualizarCacheCompleto" type="button">Actualizar todo</button>
        </div>
        <p class="token-settings-status" id="cacheStatus" role="status" aria-live="polite" hidden></p>
      </section>

      <div class="token-settings-actions">
        <button class="token-settings-cancel" id="cancelTokenSettings" type="button">Cerrar</button>
      </div>
    </div>
  </dialog>

  <main id="inicio">
    <div class="tab-panel is-active" data-panel="simulador">

    <div class="content-width sim-dashboard">
    <section class="consultation" aria-labelledby="consulta-title">
      <div class="section-heading">
        
        <div>
          <h2 id="consulta-title"><i data-lucide="map-pin" aria-hidden="true"></i>Selecciona el Municipio</h2>
          <p>Busca o elige el municipio de Hidalgo que deseas consultar. Los resultados se actualizan automáticamente.</p>
        </div>
      </div>
      <div class="consultation-grid">
        <div class="municipality-control">
          <label for="municipio"><i data-lucide="map-pin" aria-hidden="true"></i>Municipio</label>
          <div class="municipality-select-wrap">
            <i class="select-location-icon" data-lucide="map-pinned" aria-hidden="true"></i>
            <?php
            require_once __DIR__ . '/db/municipios_inegi.php';
            $municipios = obtenerMunicipiosInegiHidalgo();
            ?>
            <select id="municipio" class="municipality-select" <?= $municipios ? '' : 'disabled' ?>>
              <option value=""><?= $municipios ? 'Seleccione un municipio' : 'No fue posible cargar los municipios de INEGI' ?></option>
              <?php foreach ($municipios as $municipio): ?>
                <option value="<?= htmlspecialchars($municipio['clave'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($municipio['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          
        </div>
        <div class="map-wrap">
          <?php include __DIR__ . '/images/mapa-hidalgo.svg'; ?>
          <div class="municipio-tooltip" role="tooltip" hidden></div>
        </div>
        <div id="population-summary" class="population-summary" aria-live="polite">
          <p id="poblacion" class="population"></p>
        </div>
      </div>
    </section>

    <section id="results" class="results" aria-live="polite">
      <div class="result-summary">
        <div>
          
          <h2><i data-lucide="chart-no-axes-column-increasing" aria-hidden="true"></i>Resultados de la Consulta</h2>
        </div>
        <div class="result-badges">
          <p id="result-municipality" class="municipality-type">Selecciona un municipio</p>
          <p id="tipo" class="municipality-type"></p>
        </div>
      </div>


      <div class="result-section">
        <div class="result-section-title"><h3>Integrantes de la planilla</h3><span>Composición total</span></div>
        <div class="data-grid planilla-grid">
          <article class="data-item"><span><i data-lucide="user-round" aria-hidden="true"></i><span id="pres">Presidenta(o)</span></span><strong id="president">-</strong></article>
          <article class="data-item"><span><i data-lucide="badge-check" aria-hidden="true"></i><span>Síndica(o)</span></span><strong id="sindic">-</strong></article>
          <article class="data-item"><span><i data-lucide="users-round" aria-hidden="true"></i><span>Regidoras(es)</span></span><strong id="regido">-</strong></article>
          <article class="data-item total-item"><span><i data-lucide="users" aria-hidden="true"></i><span>Total</span></span><strong id="total">-</strong></article>
        </div>
      </div>

      <div class="result-section">
        <div class="result-section-title"><h3><i data-lucide="clipboard-list" aria-hidden="true"></i>Número de fórmulas a postular</h3><span>Acciones afirmativas</span></div>
        <div class="data-grid formulas-grid">
          <article class="data-item">
            <span><i data-lucide="accessibility" aria-hidden="true"></i><span>Personas con discapacidad</span></span>
            <strong id="persDisc" class="requirement-value">-</strong>
          </article>
          <article class="data-item">
            <span><i data-lucide="person-standing" aria-hidden="true"></i><span>Personas jóvenes</span></span>
            <strong id="persMenor" class="requirement-value">-</strong>
          </article>
          <article class="data-item">
            <span><i data-lucide="rainbow" aria-hidden="true"></i><span>Personas de la diversidad sexual y de género</span></span>
            <strong id="persLGBT" class="requirement-value">-</strong>
          </article>
          <article class="data-item">
            <span><i data-lucide="globe-2" aria-hidden="true"></i><span>Personas indígenas</span></span>
            <strong id="persIndi" class="requirement-value">-</strong>
          </article>
        </div>
        <p class="indigenous-source-note">
          La información correspondiente a la población indígena se obtuvo de la
          <strong>“Tabla de Postulación Indígena en Ayuntamientos”</strong>, ubicada en la página 38 de la
          <a href="https://www.ieehidalgo.org.mx/images/sesiones/2026/Octubre/Carpeta_Complementaria_Ayuntamientos_VF_.pdf#page=38" target="_blank" rel="noopener noreferrer"><strong>Carpeta Complementaria de Ayuntamientos</strong></a>.
          Los datos tienen como fuente el <strong>INEGI, Censo de Población y Vivienda 2020</strong>, con base en el
          <strong>Oficio 317.4/.251/2023</strong>.
        </p>
      </div>

    </section>
    </div>

    <section class="content-width planilla-card" id="planilla-sim" aria-labelledby="planilla-titulo" hidden>
      <header class="planilla-cabecera">
        <h3 class="planilla-titulo" id="planilla-titulo">Simulación de planilla</h3>
        <span class="planilla-pill" data-pill></span>
      </header>

      <aside class="planilla-como-usar" aria-labelledby="planilla-como-usar-titulo">
        <h4 class="planilla-como-usar-titulo" id="planilla-como-usar-titulo">Cómo usar el simulador</h4>
        <ol class="planilla-como-usar-pasos">
          <li><strong>Arrastre y seleccione</strong><span>Elija una fórmula del banco y colóquela en una casilla válida.</span></li>
          <li><strong>Indique el género</strong><span>Seleccione Mujer u Hombre para comprobar la paridad.</span></li>
          <li><strong>Revise el estado</strong><span>Verifique que no existan reglas pendientes o incumplidas.</span></li>
          <li><strong>Descargue la planilla</strong><span>Genere el PDF cuando la simulación esté completa.</span></li>
        </ol>
      </aside>

      <div data-contenido></div>
      <p class="planilla-aviso" data-aviso aria-live="assertive"></p>
      <p class="planilla-sr-only" data-anuncios aria-live="polite"></p>
    </section>

    </div>

    <div class="tab-panel" data-panel="competitividad">
      <section class="intro-band intro-band--competitividad">
        <div class="content-width intro-grid">
          <div>
            <h4 class="beige">Lineamientos Electorales</h4>
            <h1>Competitividad y Rentabilidad</h1>
            <p class="intro-copy">Consulta y compara la posición relativa de cada partido por municipio o distrito electoral local.</p>
          </div>
        </div>
      </section>

      <section class="content-width competition-section" aria-labelledby="competitividad-title">
        <div class="competition-toolbar">
          <div class="competition-toolbar-info">
            <h2 id="competitividad-title">Indicadores por distrito local</h2>
            <p id="competitionDescription">Los resultados se ordenan por porcentaje de mayor a menor, los registros sin porcentaje se separan al final como no participantes.</p>
          </div>
          <div class="competition-search-wrap">
            <select id="filtroAmbitoCompetitividad" class="competition-search-input competition-party-select" aria-label="Seleccionar ámbito geográfico">
              <option value="distrito" selected>Por distrito</option>
              <option value="municipio">Por municipio</option>
            </select>
            <select id="filtroPartidoDistrital" class="competition-search-input competition-party-select" aria-label="Seleccionar partido">
              <option value="MORENA" selected>MORENA</option>
              <option value="PAN">PAN</option>
              <option value="PRI">PRI</option>
              <option value="PVEM">PVEM</option>
              <option value="PT">PT</option>
              <option value="MC">MC</option>
              <option value="PANALH">PANALH</option>
              <option value="PRDH">PRDH</option>
            </select>
          </div>
        </div>
        <div class="district-view-tabs" role="tablist" aria-label="Tipo de indicador">
          <button class="district-view-tab is-active" id="tabCompetitividad" type="button" role="tab" aria-selected="true" aria-controls="districtResults" data-source="competitividad">Competitividad</button>
          <button class="district-view-tab" id="tabRentabilidad" type="button" role="tab" aria-selected="false" aria-controls="districtResults" data-source="rentabilidad">Rentabilidad</button>
        </div>
        <div class="competition-export-actions" aria-label="Descargar resultados">
          <span>Descargar selección:</span>
          <button class="competition-export-button" id="descargarCompetitividadPdf" type="button" disabled>
            <i data-lucide="file-down" aria-hidden="true"></i>
            PDF
          </button>
          <button class="competition-export-button competition-export-button--secondary" id="descargarCompetitividadCsv" type="button" disabled>
            <i data-lucide="sheet" aria-hidden="true"></i>
            CSV / Excel
          </button>
        </div>
        <p id="districtDataStatus" class="district-data-status" role="status" aria-live="polite">Selecciona la pestaña para consultar los indicadores distritales.</p>
        <div id="districtResults" class="district-ranking-grid" role="tabpanel" aria-labelledby="tabCompetitividad" aria-live="polite"></div>
      </section>
    </div>
  </main>

  <footer class="site-footer">
    <div class="content-width site-footer-layout">
      <section class="site-footer-info" aria-labelledby="siteFooterContactTitle">
        <h2 class="site-footer-title" id="siteFooterContactTitle">Contáctanos</h2>
        <address class="site-footer-contact">
          <a class="site-footer-contact-item" href="https://maps.app.goo.gl/SWi5TqXtpxwsPv3J6" target="_blank" rel="noopener noreferrer">
            <img src="https://new.ieehidalgo.org.mx/wp-content/uploads/2025/11/ubi.png" alt="" aria-hidden="true">
            <span>Boulevard Everardo Márquez #115, Ex-Hacienda de Coscotitlán, Pachuca de Soto Hidalgo, C.P. 42064</span>
          </a>
          <a class="site-footer-contact-item" href="tel:+527717170207">
            <img src="https://new.ieehidalgo.org.mx/wp-content/themes/online-documentation/images/phone.png" alt="" aria-hidden="true">
            <span>01 (771) 71 7 02 07</span>
          </a>
          <a class="site-footer-contact-item" href="mailto:contacto@ieeh.mx">
            <img src="https://new.ieehidalgo.org.mx/wp-content/themes/online-documentation/images/mail.png" alt="" aria-hidden="true">
            <span>contacto@ieeh.mx</span>
          </a>
          <p class="site-footer-contact-item">
            <img src="https://new.ieehidalgo.org.mx/wp-content/uploads/2025/11/calendar-1024x1024.png" alt="" aria-hidden="true">
            <span>Lunes a Viernes 9:00 a 16:30 horas.</span>
          </p>
        </address>
      </section>
      <section class="site-footer-social" aria-labelledby="siteFooterSocialTitle">
        <h2 class="site-footer-title" id="siteFooterSocialTitle">Instituto Estatal Electoral de Hidalgo</h2>
        <p>Contacto y redes sociales del Instituto Estatal Electoral de Hidalgo.</p>
        <nav class="site-footer-social-links" aria-label="Redes sociales del IEEH">
          <a href="https://www.facebook.com/IEEHidalgo" target="_blank" rel="noopener noreferrer" aria-label="Facebook del IEEH">
            <img src="https://cdn.simpleicons.org/facebook/FFFFFF" alt="" aria-hidden="true">
          </a>
          <a href="https://twitter.com/IEEHidalgo" target="_blank" rel="noopener noreferrer" aria-label="X del IEEH">
            <img src="https://cdn.simpleicons.org/x/FFFFFF" alt="" aria-hidden="true">
          </a>
          <a href="https://www.youtube.com/user/ieehidalgo" target="_blank" rel="noopener noreferrer" aria-label="YouTube del IEEH">
            <img src="https://cdn.simpleicons.org/youtube/FFFFFF" alt="" aria-hidden="true">
          </a>
          <a href="https://www.instagram.com/ieehidalgo" target="_blank" rel="noopener noreferrer" aria-label="Instagram del IEEH">
            <img src="https://cdn.simpleicons.org/instagram/FFFFFF" alt="" aria-hidden="true">
          </a>
        </nav>
      </section>
      <div class="site-footer-bottom site-footer-layout-bottom">
        <span>© Derechos Reservados, Instituto Estatal Electoral de Hidalgo</span>
        <div class="site-footer-credit">
          <span class="site-footer-credit-text">Simulador de grupos de atención prioritaria</span>
          <button class="token-settings-trigger token-settings-trigger--brand" id="openTokenSettings" type="button" aria-label="Abrir configuración del token de INEGI" title="Configuración de INEGI">
            <i data-lucide="settings" aria-hidden="true"></i>
          </button>
        </div>
      </div>
    </div>
  </footer>

  <script src="vendor/jquery/jquery-3.2.1.min.js"></script>
  <script src="vendor/select2/select2.min.js"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="node_modules/jspdf/dist/jspdf.umd.min.js"></script>
  <script src="js/planilla.js"></script>
  <script>
    $(function () {
      $('#municipio').select2({ minimumResultsForSearch: 12, width: '100%' });
      $('#population-summary').hide();

      var path = (window.location.pathname || '/').replace(/\/index\.php$/i, '').replace(/\/+$/, '');
      var ajaxUrl = path ? path + '/comprobar.php' : '/comprobar.php';

      function precargarCacheMunicipal(inicio) {
        $.post(ajaxUrl, { consulta: 'precargar_cache_municipal', inicio: inicio })
          .done(function (respuesta) {
            if (respuesta.advertencias && respuesta.advertencias.length) {
              console.warn('Caché de INEGI sin actualizar (se usa el anterior): ' + respuesta.advertencias.join(', '));
            }
            if (!respuesta.completo) {
              precargarCacheMunicipal(respuesta.siguiente);
            }
          })
          .fail(function (xhr) {
            var mensaje = xhr.responseJSON && xhr.responseJSON.error;
            console.error(mensaje || 'No fue posible completar la precarga del caché de INEGI.');
          });
      }

      $.post(ajaxUrl, { consulta: 'estado_precarga_cache' })
        .done(function (respuesta) {
          if (!respuesta.todo_vigente) {
            precargarCacheMunicipal(0);
          }
        })
        .fail(function () {
          precargarCacheMunicipal(0);
        });

      var tokenSettingsDialog = document.getElementById('tokenSettingsDialog');
      var adminUsernameInput = document.getElementById('adminUsername');
      var adminPasswordInput = document.getElementById('adminPassword');
      var adminLoginFields = document.getElementById('adminLoginFields');
      var verificarAdminActions = document.getElementById('verificarAdminActions');
      var adminVerifiedActions = document.getElementById('adminVerifiedActions');
      var adminSectionEyebrow = document.getElementById('adminSectionEyebrow');
      var adminStatus = document.getElementById('adminStatus');
      var inegiSection = document.getElementById('inegiSection');
      var tokenSettingsInput = document.getElementById('newInegiToken');
      var inegiStatus = document.getElementById('inegiStatus');
      var apiSection = document.getElementById('apiSection');
      var apiStatus = document.getElementById('apiStatus');
      var apiKeyResult = document.getElementById('apiKeyResult');
      var apiKeyValueInput = document.getElementById('apiKeyValue');
      var apiEndpointInput = document.getElementById('apiEndpointUrl');
      var cacheSection = document.getElementById('cacheSection');
      var cacheSummary = document.getElementById('cacheSummary');
      var cacheStatus = document.getElementById('cacheStatus');
      apiEndpointInput.value = new URL('api/municipios.php', window.location.href).href;

      function credencialesAdmin() {
        return { admin: adminUsernameInput.value, contrasena: adminPasswordInput.value };
      }

      function mostrarEstado(elemento, mensaje) {
        elemento.textContent = mensaje;
        elemento.hidden = false;
      }

      function mensajeDeError(xhr, respaldo) {
        if (xhr.status === 401) {
          adminPasswordInput.value = '';
        }
        return (xhr.responseJSON && xhr.responseJSON.mensaje) || respaldo;
      }

      function mostrarSecciones(verificado) {
        adminUsernameInput.readOnly = verificado;
        adminPasswordInput.readOnly = verificado;
        adminLoginFields.hidden = verificado;
        adminVerifiedActions.hidden = !verificado;
        adminSectionEyebrow.textContent = verificado ? 'Acceso verificado' : 'Acceso de administrador';
        inegiSection.hidden = !verificado;
        apiSection.hidden = !verificado;
        cacheSection.hidden = !verificado;
      }

      function limpiarConfiguracion() {
        adminUsernameInput.value = '';
        adminPasswordInput.value = '';
        tokenSettingsInput.value = '';
        apiKeyValueInput.value = '';
        apiKeyResult.hidden = true;
        adminStatus.hidden = true;
        inegiStatus.hidden = true;
        apiStatus.hidden = true;
        cacheStatus.hidden = true;
        mostrarSecciones(false);
      }

      $('#openTokenSettings').on('click', function () {
        tokenSettingsDialog.showModal();
        adminUsernameInput.focus();
      });

      tokenSettingsDialog.addEventListener('close', limpiarConfiguracion);

      $('#closeTokenSettings, #cancelTokenSettings').on('click', function () {
        tokenSettingsDialog.close();
      });

      $('#cerrarConfiguracion').on('click', function () {
        tokenSettingsDialog.close();
      });

      $('#verificarAdmin').on('click', function () {
        var boton = this;
        if (adminUsernameInput.value.trim() === '' || adminPasswordInput.value === '') {
          mostrarEstado(adminStatus, 'Escribe el usuario y la contraseña de administrador.');
          return;
        }
        boton.disabled = true;
        $.post('db/guardar_token.php', $.extend(credencialesAdmin(), { accion: 'verificar' }))
          .done(function (response) {
            mostrarSecciones(true);
            adminStatus.hidden = true;
            consultarResumenCache();
            tokenSettingsInput.focus();
          })
          .fail(function (xhr) {
            mostrarEstado(adminStatus, mensajeDeError(xhr, 'No se pudo verificar el acceso.'));
          })
          .always(function () {
            boton.disabled = false;
          });
      });

      function renderizarResumenCache(resumen) {
        if (!resumen) {
          cacheSummary.textContent = 'No fue posible obtener el resumen.';
          return;
        }
        var ultima = resumen.ultima_actualizacion
          ? new Date(resumen.ultima_actualizacion).toLocaleString('es-MX')
          : 'Sin actualización registrada';
        cacheSummary.textContent =
          resumen.archivos + ' archivos: ' +
          resumen.vigentes + ' vigentes, ' +
          resumen.obsoletos + ' obsoletos. ' +
          'Última actualización: ' + ultima + '.';
      }

      function consultarResumenCache() {
        cacheSummary.textContent = 'Consultando resumen...';
        $.post('db/actualizar_cache.php', $.extend(credencialesAdmin(), { modo: 'resumen' }))
          .done(function (response) {
            renderizarResumenCache(response.resumen);
          })
          .fail(function (xhr) {
            cacheSummary.textContent = mensajeDeError(xhr, 'No fue posible consultar el resumen del caché.');
          });
      }

      function actualizarCache(modo, boton) {
        boton.disabled = true;
        mostrarEstado(cacheStatus, 'Actualizando caché...');
        $.post('db/actualizar_cache.php', $.extend(credencialesAdmin(), { modo: modo }))
          .done(function (response) {
            renderizarResumenCache(response.resumen);
            var advertencias = response.errores && response.errores.length
              ? ' Advertencias: ' + response.errores.length + '.'
              : '';
            mostrarEstado(cacheStatus, response.mensaje + advertencias);
          })
          .fail(function (xhr) {
            mostrarEstado(cacheStatus, mensajeDeError(xhr, 'No fue posible actualizar el caché.'));
          })
          .always(function () {
            boton.disabled = false;
          });
      }

      $('#actualizarCatalogos').on('click', function () {
        actualizarCache('catalogos', this);
      });

      $('#actualizarCacheCompleto').on('click', function () {
        actualizarCache('todos', this);
      });

      $('#guardarInegiToken').on('click', function () {
        var boton = this;
        if (tokenSettingsInput.value.trim() === '') {
          mostrarEstado(inegiStatus, 'Escribe el token nuevo.');
          return;
        }
        boton.disabled = true;
        $.post('db/guardar_token.php', $.extend(credencialesAdmin(), {
          token: tokenSettingsInput.value,
          accion: 'guardar'
        }))
          .done(function (response) {
            tokenSettingsInput.value = '';
            mostrarEstado(inegiStatus, response.mensaje);
          })
          .fail(function (xhr) {
            mostrarEstado(inegiStatus, mensajeDeError(xhr, 'No se pudo actualizar el token.'));
          })
          .always(function () {
            boton.disabled = false;
          });
      });

      $('#generarApiKey').on('click', function () {
        var boton = this;
        boton.disabled = true;
        $.post('db/generar_api_key.php', credencialesAdmin())
          .done(function (response) {
            apiKeyValueInput.value = response.clave;
            apiKeyResult.hidden = false;
            mostrarEstado(apiStatus, response.mensaje);
          })
          .fail(function (xhr) {
            mostrarEstado(apiStatus, mensajeDeError(xhr, 'No se pudo generar la clave de API.'));
          })
          .always(function () {
            boton.disabled = false;
          });
      });

      $('#copiarApiKey').on('click', function () {
        apiKeyValueInput.select();
        document.execCommand('copy');
        mostrarEstado(apiStatus, 'Clave copiada.');
      });

      function normalizeMunicipalityName(municipalityName) {
        return $.trim(municipalityName)
          .toLowerCase()
          .normalize('NFD')
          .replace(/[\u0300-\u036f]/g, '')
          .replace(/[.\s]+/g, ' ');
      }

      function getMunicipalityPath(municipalityName) {
        var normalizedName = normalizeMunicipalityName(municipalityName);
        return $('#mapaHidalgo .municipio').filter(function () {
          return normalizeMunicipalityName($(this).data('name')) === normalizedName;
        });
      }

      function setRequirementValue(selector, value, state) {
        $(selector)
          .text(value)
          .toggleClass('unavailable', state === 'unavailable')
          .toggleClass('indigenous', state === 'required')
          .toggleClass('pending', state === 'pending');
      }

      var numeroConsultaMunicipal = 0;

      $('#municipio').on('change', function () {
        var municipioId = this.value;
        var numeroConsulta = ++numeroConsultaMunicipal;
        var selectedMunicipalityName = municipioId ? $('#municipio option:selected').text() : '';

        $('#result-municipality').text(municipioId ? 'Consultando: ' + selectedMunicipalityName : 'Selecciona un municipio');
        $('#tipo').empty();
        $('#president, #sindic, #regido, #total').text('-');
        $('#persDisc, #persMenor, #persLGBT, #persIndi')
          .text('-').removeClass('unavailable indigenous pending');
        $('#planilla-sim').prop('hidden', true);
        $('#population-summary').stop(true, true).hide().find('#poblacion').empty();
        $('#mapaHidalgo .municipio').removeClass('active');

        if (!municipioId) {
          return;
        }

        $.post(ajaxUrl, { municipio: municipioId }).done(function (data) {
          if (numeroConsulta !== numeroConsultaMunicipal) {
            return;
          }
          var info = JSON.parse(data);
          var html;
          if (info.poblacion_municipio) {
            // Dato en vivo desde la API de Indicadores del INEGI.
            html = '<span class="population-entry"><i data-lucide="map-pin" aria-hidden="true"></i><span>Población actual del municipio <small>(INEGI)</small><strong>' + Number(info.poblacion_municipio).toLocaleString('es-MX') + ' personas</strong></span></span>';
            if (info.poblacion_estado) {
              html += '<span class="population-entry"><i data-lucide="map" aria-hidden="true"></i><span>Población actual de Hidalgo <small>(INEGI)</small><strong>' + Number(info.poblacion_estado).toLocaleString('es-MX') + ' personas</strong></span></span>';
            }
          } else {
            html = '<span class="population-entry"><i data-lucide="map-pin" aria-hidden="true"></i><span>Población actual <small>(INEGI 2020)</small><strong>' + info.poblacion + ' personas</strong></span></span>';
          }
          $('#poblacion').html(html);
          lucide.createIcons();
          $('#population-summary').stop(true, true).fadeIn(180);

          var tipo = (info.tipo || '').toString();
          var reglasMunicipales = info.reglas_postulacion && info.reglas_postulacion.ayuntamientos
            ? info.reglas_postulacion.ayuntamientos
            : {};
          var reglaDiscapacidad = reglasMunicipales.discapacidad || {};
          var reglaJoven = reglasMunicipales.joven || {};
          var reglaDiversidad = reglasMunicipales.diversidad_sexual_y_de_genero || {};
          var reglaIndigena = reglasMunicipales.indigena || {};
          var reglasGenerales = info.reglas_postulacion && info.reglas_postulacion.generales
            ? info.reglas_postulacion.generales
            : {};
          $('#tipo').text(tipo);
          $('#president').text(info.presidente);
          $('#sindic').text(info.sindicos);
          var regidoresPlanilla = info.cabildo ? Number(info.cabildo.regidoresMR) : null;
          var totalPlanilla = info.cabildo
            ? Number(info.cabildo.presidente) + Number(info.cabildo.sindicos) + regidoresPlanilla
            : null;
          $('#regido').text(regidoresPlanilla === null ? '-' : regidoresPlanilla);
          $('#total').text(totalPlanilla === null ? '-' : totalPlanilla);

          var discapacidadCount = reglaDiscapacidad.formulas_completas_minimas;
          setRequirementValue(
            '#persDisc',
            discapacidadCount === null || discapacidadCount === undefined
              ? 'Pendiente'
              : String(discapacidadCount),
            discapacidadCount === null || discapacidadCount === undefined ? 'pending' : 'required'
          );

          var jovenCount = reglaJoven.formulas_completas_minimas;
          setRequirementValue(
            '#persMenor',
            jovenCount === null || jovenCount === undefined
              ? 'Pendiente'
              : String(jovenCount),
            jovenCount === null || jovenCount === undefined ? 'pending' : 'required'
          );

          var diversidadCount = reglaDiversidad.formulas_completas_minimas;
          if (reglaDiversidad.obligatoria === true) {
            setRequirementValue('#persLGBT', String(diversidadCount || 1), 'required');
          } else if (reglaDiversidad.obligatoria === false) {
            setRequirementValue('#persLGBT', 'Sin obligación en este municipio', 'unavailable');
          } else {
            setRequirementValue('#persLGBT', 'Pendiente de población', 'pending');
          }

          var indigenaCount = reglaIndigena.formulas_minimas;
          if (indigenaCount === null || indigenaCount === undefined) {
            setRequirementValue('#persIndi', 'Pendiente', 'pending');
          } else if (Number(indigenaCount) === 0) {
            setRequirementValue('#persIndi', 'N/A', 'unavailable');
          } else {
            setRequirementValue(
              '#persIndi',
              String(indigenaCount),
              'required'
            );
          }
          $('#result-municipality').text('Municipio: ' + selectedMunicipalityName);
          $('#mapaHidalgo .municipio').removeClass('active');
          getMunicipalityPath(selectedMunicipalityName).addClass('active').appendTo('#mapaHidalgo');

          var cantidadFormula = function (valor) {
            return valor === null || valor === undefined ? null : Number(valor);
          };
          if (info.cabildo) {
            window.PlanillaSimulacion.render({
              municipio: selectedMunicipalityName,
              total: totalPlanilla,
              regidurias: regidoresPlanilla,
              poblacion: info.poblacion_hombres != null && info.poblacion_mujeres != null
                ? { hombres: Number(info.poblacion_hombres), mujeres: Number(info.poblacion_mujeres) }
                : null,
              formulas: {
                joven: cantidadFormula(jovenCount),
                discapacidad: cantidadFormula(discapacidadCount),
                indigena: cantidadFormula(indigenaCount),
                diversidad: reglaDiversidad.obligatoria === true
                  ? Number(diversidadCount || 1)
                  : reglaDiversidad.obligatoria === false ? 0 : null
              },
              permitirCompartirGaps: reglasGenerales.no_contabilizar_una_candidatura_en_mas_de_un_gap === false
            });
            $('#planilla-sim').prop('hidden', false);
          } else {
            $('#planilla-sim').prop('hidden', true);
          }
        }).fail(function () {
          if (numeroConsulta !== numeroConsultaMunicipal) {
            return;
          }
          $('#result-municipality').text('No fue posible consultar el municipio');
          alert('No fue posible consultar la información. Verifique que la aplicación se ejecute desde un servidor PHP.');
        });
      });

      var mapaMunicipios = $('#mapaHidalgo');
      var tooltipMunicipio = $('.map-wrap .municipio-tooltip');

      mapaMunicipios.find('.municipio').each(function () {
        var nombre = $(this).data('name');
        $(this).attr('aria-label', nombre).find('title').remove();
      });

      mapaMunicipios.on('mouseenter', '.municipio', function (event) {
        tooltipMunicipio.text($(this).data('name')).prop('hidden', false);
        posicionarTooltipMunicipio(event);
      }).on('mousemove', '.municipio', function (event) {
        posicionarTooltipMunicipio(event);
      }).on('mouseleave', '.municipio', function () {
        tooltipMunicipio.prop('hidden', true);
      });

      function posicionarTooltipMunicipio(event) {
        var contenedor = tooltipMunicipio.parent();
        var limites = contenedor[0].getBoundingClientRect();
        var ancho = tooltipMunicipio.outerWidth();
        var alto = tooltipMunicipio.outerHeight();
        var x = event.clientX - limites.left + 14;
        var y = event.clientY - limites.top - alto - 14;
        x = Math.min(x, limites.width - ancho - 8);
        y = Math.max(8, y);
        tooltipMunicipio.css({ left: x + 'px', top: y + 'px' });
      }

      // Permite seleccionar el municipio haciendo clic directamente en el mapa
      $('#mapaHidalgo').on('click', '.municipio', function () {
        var municipalityName = normalizeMunicipalityName($(this).data('name'));
        $('#municipio option').each(function () {
          if (normalizeMunicipalityName($(this).text()) === municipalityName) {
            $('#municipio').val($(this).val()).trigger('change');
            return false;
          }
        });
      });
    });
  </script>
  <script>
    $(function () {
      var datosDistritalesCache = {};
      var fuenteDistritalActual = 'competitividad';
      var solicitudDistritalActual = null;
      var numeroSolicitudDistrital = 0;
      var datosCompetitividadActuales = null;

      function obtenerUrlComprobar() {
        var path = window.location.pathname || '/';
        path = path.replace(/\/index\.php$/i, '').replace(/\/+$/, '');
        return path ? path + '/comprobar.php' : '/comprobar.php';   }

      function renderizarRanking(registros, ambito, indicador) {
        var grid = $('#districtResults').empty();
        if (!registros.length) {
          datosCompetitividadActuales = null;
          actualizarBotonesDescarga(false);
          $('#districtDataStatus').text('No hay registros para mostrar.');
          return;
        }

        var ordenados = registros.slice().sort(function (a, b) {
          var porcentajeA = a.porcentaje === null ? null : Number(a.porcentaje);
          var porcentajeB = b.porcentaje === null ? null : Number(b.porcentaje);
          if (porcentajeA === null && porcentajeB !== null) {
            return 1;
          }
          if (porcentajeA !== null && porcentajeB === null) {
            return -1;
          }
          if (porcentajeA !== porcentajeB) {
            return porcentajeB - porcentajeA;
          }
          return Number(a.id) - Number(b.id);
        });

        var registrosConPorcentaje = ordenados.filter(function (registro) {
          var valor = registro && registro.porcentaje;
          return valor !== null && valor !== undefined && !Number.isNaN(Number(valor));
        });
        var registrosSinPorcentaje = ordenados.filter(function (registro) {
          var valor = registro && registro.porcentaje;
          return valor === null || valor === undefined || Number.isNaN(Number(valor));
        });
        var registrosRanking = registrosConPorcentaje;
        var nombreAmbito = ambito === 'municipio' ? 'Municipios' : 'Distritos';
        var nombreIndicador = indicador === 'rentabilidad' ? 'Rentabilidad' : 'Competitividad';
        var niveles = [];
        var pendientes = registrosRanking.slice();
        [
          { nombre: 'Alta', clase: 'alta' },
          { nombre: 'Media', clase: 'media' },
          { nombre: 'Baja', clase: 'baja' }
        ].forEach(function (nivel, nivelIndex) {
          var cantidadObjetivo = nivelIndex === 2
            ? pendientes.length
            : Math.ceil(pendientes.length / (3 - nivelIndex));
          var elementos = pendientes.splice(0, cantidadObjetivo);
          while (
            ambito !== 'municipio' &&
            elementos.length &&
            pendientes.length &&
            Number(elementos[elementos.length - 1].porcentaje) === Number(pendientes[0].porcentaje)
          ) {
            elementos.push(pendientes.shift());
          }
          niveles.push({
            nombre: nivel.nombre,
            clase: nivel.clase,
            registros: elementos
          });
        });

        niveles.forEach(function (nivel) {
          var section = $('<section>').addClass('district-ranking-tier district-ranking-tier--' + nivel.clase);
          var header = $('<header>').addClass('district-ranking-header');
          var heading = $('<div>').addClass('district-ranking-heading');
          $('<span>').addClass('district-ranking-label').text(nivel.nombre).appendTo(heading);
          heading.appendTo(header);
          $('<span>').text(nivel.registros.length + ' ' + nombreAmbito.toLowerCase()).appendTo(header);
          section.append(header);
          var list = $('<ol>').addClass('district-ranking-list');
          nivel.registros.forEach(function (registro) {
            var globalIndex = registrosRanking.indexOf(registro);
            var posicion = globalIndex + 1;
            var item = $('<li>').addClass('district-ranking-item');
            $('<span>').addClass('district-ranking-position').text('#' + posicion).appendTo(item);
            var detail = $('<div>').addClass('district-ranking-detail');
            $('<strong>').text(registro.nombre).appendTo(detail);
            if (ambito === 'distrito') {
              $('<span>').text('Distrito ' + String(registro.clave)).appendTo(detail);
            }
            item.append(detail);
            $('<strong>').addClass('district-ranking-value')
              .text(registro.porcentaje === null ? '—' : String(registro.porcentaje) + '%')
              .appendTo(item);
            list.append(item);
          });
          section.append(list);
          grid.append(section);
        });

        if (registrosSinPorcentaje.length) {
          var sinPorcentajeSection = $('<section>').addClass('district-ranking-tier district-ranking-tier--sin-porcentaje');
          var sinPorcentajeHeader = $('<header>').addClass('district-ranking-header');
          var sinPorcentajeHeading = $('<div>').addClass('district-ranking-heading');
          $('<span>').addClass('district-ranking-label').text('Sin porcentaje').appendTo(sinPorcentajeHeading);
          sinPorcentajeHeading.appendTo(sinPorcentajeHeader);
          $('<span>').text(registrosSinPorcentaje.length + ' ' + nombreAmbito.toLowerCase()).appendTo(sinPorcentajeHeader);
          sinPorcentajeSection.append(sinPorcentajeHeader);

          var sinPorcentajeTable = $('<table>').addClass('district-ranking-table');
          var sinPorcentajeHead = $('<thead>');
          var sinPorcentajeRowHead = $('<tr>');
          $('<th>').text('No.').appendTo(sinPorcentajeRowHead);
          $('<th>').text('Municipio').appendTo(sinPorcentajeRowHead);
          $('<th>').text('Descripción').appendTo(sinPorcentajeRowHead);
          sinPorcentajeHead.append(sinPorcentajeRowHead);
          sinPorcentajeTable.append(sinPorcentajeHead);

          var sinPorcentajeBody = $('<tbody>');
          registrosSinPorcentaje.forEach(function (registro, index) {
            var fila = $('<tr>');
            $('<td>').addClass('district-ranking-table-number').text(index + 1).appendTo(fila);
            $('<td>').append(
              $('<strong>').addClass('district-ranking-table-name').text(registro.nombre)
            ).appendTo(fila);
            $('<td>').addClass('district-ranking-table-description')
              .text(registro.descripcion || 'No cuenta con porcentaje registrado en este bloque.')
              .appendTo(fila);
            sinPorcentajeBody.append(fila);
          });
          sinPorcentajeTable.append(sinPorcentajeBody);
          sinPorcentajeSection.append(sinPorcentajeTable);
          grid.append(sinPorcentajeSection);
        }

        var registrosExportables = [];
        niveles.forEach(function (nivel) {
          nivel.registros.forEach(function (registro) {
            registrosExportables.push({
              posicion: registrosRanking.indexOf(registro) + 1,
              clave: registro.clave,
              nombre: registro.nombre,
              porcentaje: Number(registro.porcentaje),
              bloque: nivel.nombre
            });
          });
        });
        registrosSinPorcentaje.forEach(function (registro) {
          registrosExportables.push({
            posicion: '',
            clave: registro.clave,
            nombre: registro.nombre,
            porcentaje: null,
            bloque: 'Sin porcentaje',
            descripcion: registro.descripcion || 'No cuenta con porcentaje registrado en este bloque.'
          });
        });
        datosCompetitividadActuales = {
          ambito: ambito,
          indicador: indicador,
          partido: $('#filtroPartidoDistrital').val(),
          registros: registrosExportables
        };
        actualizarBotonesDescarga(true);
        grid.removeClass('is-updating');
        void grid[0].offsetWidth;
        grid.addClass('is-updating');
        $('#districtDataStatus').text('Ranking de ' + registrosRanking.length + ' ' + nombreAmbito.toLowerCase());
      }

      function actualizarBotonesDescarga(habilitados) {
        $('#descargarCompetitividadPdf, #descargarCompetitividadCsv').prop('disabled', !habilitados);
      }

      function normalizarNombreArchivo(texto) {
        return String(texto).normalize('NFD')
          .replace(/[\u0300-\u036f]/g, '')
          .replace(/[^a-zA-Z0-9_-]+/g, '-')
          .replace(/^-+|-+$/g, '')
          .toLowerCase();
      }

      function nombreArchivoExportacion(extension) {
        var datos = datosCompetitividadActuales;
        var partes = ['competitividad-rentabilidad', datos.indicador, datos.ambito, datos.partido];
        return normalizarNombreArchivo(partes.join('-')) + '.' + extension;
      }

      function escaparCsv(valor) {
        var texto = valor === null || valor === undefined ? '' : String(valor);
        return '"' + texto.replace(/"/g, '""') + '"';
      }

      function descargarCompetitividadCsv() {
        if (!datosCompetitividadActuales) return;

        var datos = datosCompetitividadActuales;
        var filas = [[
          'Posición', 'Ámbito', 'Indicador', 'Partido', 'Clave', 'Lugar', 'Bloque', 'Porcentaje', 'Observaciones'
        ]];
        datos.registros.forEach(function (registro) {
          filas.push([
            registro.posicion,
            datos.ambito === 'municipio' ? 'Municipio' : 'Distrito',
            datos.indicador === 'rentabilidad' ? 'Rentabilidad' : 'Competitividad',
            datos.partido,
            registro.clave,
            registro.nombre,
            registro.bloque,
            registro.porcentaje === null ? '' : registro.porcentaje.toFixed(2) + '%',
            registro.descripcion || ''
          ]);
        });
        var contenido = '\uFEFFsep=,\r\n' + filas.map(function (fila) {
          return fila.map(escaparCsv).join(',');
        }).join('\r\n');
        var enlace = document.createElement('a');
        var url = URL.createObjectURL(new Blob([contenido], { type: 'text/csv;charset=utf-8;' }));
        enlace.href = url;
        enlace.download = nombreArchivoExportacion('csv');
        document.body.appendChild(enlace);
        enlace.click();
        enlace.remove();
        URL.revokeObjectURL(url);
      }

      function descargarCompetitividadPdf() {
        if (!datosCompetitividadActuales) return;
        if (!window.jspdf || !window.jspdf.jsPDF) {
          $('#districtDataStatus').text('No se pudo cargar la herramienta para generar el PDF.');
          return;
        }

        var datos = datosCompetitividadActuales;
        var pdf = new window.jspdf.jsPDF({ orientation: 'landscape' });
        var margen = 14;
        var ancho = pdf.internal.pageSize.getWidth();
        var alto = pdf.internal.pageSize.getHeight();
        var y = margen;

        function nuevaPagina() {
          pdf.addPage();
          y = margen;
        }

        function escribirEncabezado() {
          pdf.setFont('helvetica', 'bold');
          pdf.setFontSize(16);
          pdf.text('Indicadores de Competitividad y Rentabilidad', margen, y);
          y += 7;
          pdf.setFontSize(10);
          pdf.setFont('helvetica', 'normal');
          var etiquetas = [
            'Indicador: ' + (datos.indicador === 'rentabilidad' ? 'Rentabilidad' : 'Competitividad'),
            'Ámbito: ' + (datos.ambito === 'municipio' ? 'Municipios' : 'Distritos'),
            'Partido: ' + datos.partido
          ];
          pdf.text(etiquetas.join('  |  '), margen, y);
          y += 7;
          pdf.setFont('helvetica', 'bold');
          pdf.text('#', margen, y);
          pdf.text('Clave', margen + 10, y);
          pdf.text(datos.ambito === 'municipio' ? 'Municipio' : 'Distrito', margen + 34, y);
          pdf.text('Bloque', margen + 145, y);
          pdf.text('Porcentaje', margen + 190, y);
          y += 4;
          pdf.setDrawColor(148, 163, 184);
          pdf.line(margen, y, ancho - margen, y);
          y += 6;
        }

        escribirEncabezado();
        datos.registros.forEach(function (registro) {
          pdf.setFont('helvetica', 'normal');
          pdf.setFontSize(9);
          var lineasNombre = pdf.splitTextToSize(registro.nombre, 105);
          var alturaFila = Math.max(6, lineasNombre.length * 4.5);
          if (y + alturaFila > alto - margen) {
            nuevaPagina();
            escribirEncabezado();
          }
          pdf.text(String(registro.posicion || '—'), margen, y);
          pdf.text(String(registro.clave), margen + 10, y);
          pdf.text(lineasNombre, margen + 34, y);
          pdf.text(registro.bloque, margen + 145, y);
          pdf.text(registro.porcentaje === null ? 'Sin dato' : registro.porcentaje.toFixed(2) + '%', margen + 190, y);
          y += alturaFila;
        });

        pdf.save(nombreArchivoExportacion('pdf'));
      }

      function cargarDatosCompetitividad() {
        var ambito = $('#filtroAmbitoCompetitividad').val();
        var indicador = fuenteDistritalActual;
        var partido = $('#filtroPartidoDistrital').val();
        var cacheKey = ambito + ':' + indicador + ':' + partido;
        var solicitudId = ++numeroSolicitudDistrital;
        datosCompetitividadActuales = null;
        actualizarBotonesDescarga(false);
        if (solicitudDistritalActual) {
          solicitudDistritalActual.abort();
          solicitudDistritalActual = null;
        }
        if (datosDistritalesCache[cacheKey]) {
          renderizarRanking(datosDistritalesCache[cacheKey], ambito, indicador);
          return;
        }

        $('#districtResults').empty();
        $('#districtDataStatus').text('Consultando ' + indicador + ' y el catálogo de ' + (ambito === 'municipio' ? 'municipios' : 'distritos') + ' del IEEH...');
        var solicitud = $.ajax({
          url: obtenerUrlComprobar(),
          method: 'POST',
          dataType: 'json',
          data: {
            consulta: 'bloques_competitividad',
            ambito: ambito,
            indicador: indicador,
            partido: partido
          }
        });
        solicitudDistritalActual = solicitud;
        solicitud.done(function (respuesta) {
          if (solicitudId !== numeroSolicitudDistrital) {
            return;
          }
          if (respuesta && respuesta.error) {
            $('#districtDataStatus').text(respuesta.error);
            return;
          }
          if (!respuesta || !Array.isArray(respuesta.registros)) {
            $('#districtDataStatus').text('La respuesta no contiene registros válidos.');
            return;
          }
          datosDistritalesCache[cacheKey] = respuesta.registros;
          renderizarRanking(respuesta.registros, ambito, indicador);
        }).fail(function (xhr, status) {
          if (solicitudId !== numeroSolicitudDistrital || status === 'abort') {
            return;
          }
          var mensaje = xhr.responseJSON && xhr.responseJSON.error
            ? xhr.responseJSON.error
            : 'No fue posible obtener los datos. Intenta nuevamente.';
          $('#districtDataStatus').text(mensaje);
        }).always(function () {
          if (solicitudId === numeroSolicitudDistrital && solicitudDistritalActual === solicitud) {
            solicitudDistritalActual = null;
          }
        });
      }

      $('.tab-button').on('click', function () {
        const tab = $(this).data('tab');
        if ($(this).hasClass('is-active')) {
          return;
        }
        $('.tab-button').removeClass('is-active').attr('aria-selected', 'false');
        $(this).addClass('is-active').attr('aria-selected', 'true');
        $('.tabs-shell').attr('data-active-tab', tab);
        $('.tab-panel').removeClass('is-active');
        $('.tab-panel[data-panel="' + tab + '"]').addClass('is-active');
        if (window.lucide && typeof lucide.createIcons === 'function') {
          lucide.createIcons();
        }
        if (tab === 'competitividad') {
          cargarDatosCompetitividad();
        }
      });

      $('.district-view-tab').on('click', function () {
        fuenteDistritalActual = String($(this).data('source'));
        $('.district-view-tab').removeClass('is-active').attr('aria-selected', 'false');
        $(this).addClass('is-active').attr('aria-selected', 'true');
        $('#districtResults').attr('aria-labelledby', this.id);
        $('#competitividad-title').text(
          (fuenteDistritalActual === 'rentabilidad' ? 'Rentabilidad' : 'Competitividad') +
          ($('#filtroAmbitoCompetitividad').val() === 'municipio' ? ' municipal' : ' distrital')
        );
        cargarDatosCompetitividad();
      });

      $('#filtroAmbitoCompetitividad').on('change', function () {
        $('#competitividad-title').text(
          (fuenteDistritalActual === 'rentabilidad' ? 'Rentabilidad' : 'Competitividad') +
          (this.value === 'municipio' ? ' municipal' : ' distrital')
        );
        cargarDatosCompetitividad();
      });

      $('#filtroPartidoDistrital').on('change', function () {
        cargarDatosCompetitividad();
      });

      $('#descargarCompetitividadPdf').on('click', descargarCompetitividadPdf);
      $('#descargarCompetitividadCsv').on('click', descargarCompetitividadCsv);
    });

    // Aplica y recuerda la preferencia de modo oscuro en localStorage
    (function () {
      var toggle = document.getElementById('darkModeToggle');
      var saved = localStorage.getItem('theme');
      if (saved === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
        toggle.checked = true;
      }
      toggle.addEventListener('change', function () {
        if (toggle.checked) {
          document.documentElement.setAttribute('data-theme', 'dark');
          localStorage.setItem('theme', 'dark');
        } else {
          document.documentElement.removeAttribute('data-theme');
          localStorage.setItem('theme', 'light');
        }
      });
    })();

    (function () {
      var minScale = 80;
      var maxScale = 150;
      var step = 10;
      var defaultScale = 100;
      var storageKey = 'textSizeScale';
      var decreaseButton = document.getElementById('decreaseTextSize');
      var increaseButton = document.getElementById('increaseTextSize');
      var resetButton = document.getElementById('resetTextSize');
      var sizeValue = document.getElementById('textSizeValue');
      var savedScale = parseInt(localStorage.getItem(storageKey), 10);
      var scale = Number.isInteger(savedScale)
        && savedScale >= minScale
        && savedScale <= maxScale
        && (savedScale - minScale) % step === 0
        ? savedScale
        : defaultScale;

      function applyTextScale(newScale) {
        scale = Math.max(minScale, Math.min(maxScale, newScale));
        document.documentElement.style.zoom = scale + '%';
        sizeValue.textContent = scale + '%';
        decreaseButton.disabled = scale === minScale;
        increaseButton.disabled = scale === maxScale;
        resetButton.disabled = scale === defaultScale;
        localStorage.setItem(storageKey, String(scale));
      }

      decreaseButton.addEventListener('click', function () {
        applyTextScale(scale - step);
      });
      increaseButton.addEventListener('click', function () {
        applyTextScale(scale + step);
      });
      resetButton.addEventListener('click', function () {
        applyTextScale(defaultScale);
      });

      var accessibilityControls = document.querySelector('.accessibility-controls');
      document.addEventListener('click', function (event) {
        if (accessibilityControls.open && !accessibilityControls.contains(event.target)) {
          accessibilityControls.open = false;
        }
      });
      document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && accessibilityControls.open) {
          accessibilityControls.open = false;
          accessibilityControls.querySelector('summary').focus();
        }
      });

      applyTextScale(scale);
    })();
  </script>
  <script>
    lucide.createIcons();
  </script>
</body>
</html>