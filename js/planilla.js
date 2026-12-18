/*
 * Simulación de planilla del Simulador de Integración.
 * Expone window.PlanillaSimulacion con render(datos) y reiniciar().
 *
 * datos = {
 *   municipio: 'Nombre del municipio',
 *   total: 9,
 *   regidurias: 9,
 *   formulas: { joven: 1, discapacidad: 1, indigena: 1, diversidad: 0 }
 *     cada valor: null = pendiente de confirmar, 0 = sin obligación, n >= 1 = fórmulas a postular,
 *   permitirCompartirGaps: true solo donde una fórmula puede cubrir distintos GAP
 * }
 */
(function () {
  'use strict';

  /* Reglas de colocación según Reglas-simulador.json (ayuntamientos).
     Ajustar aquí sin tocar la lógica. */
  var REGLAS_PLANILLA = {
    grupos: {
      joven: {
        nombre: 'Personas jóvenes', clase: 'joven',
        cargos: ['presidencia', 'sindicatura', 'regiduria'],
        regiduriasPermitidas: [1, 2],
        descripcion: 'presidencia, sindicatura, 1.ª o 2.ª regiduría'
      },
      discapacidad: {
        nombre: 'Personas con discapacidad', clase: 'discapacidad',
        cargos: ['presidencia', 'sindicatura', 'regiduria'],
        descripcion: 'cualquier casilla de la planilla'
      },
      indigena: {
        nombre: 'Personas indígenas', clase: 'indigena',
        cargos: ['presidencia', 'sindicatura', 'regiduria'],
        descripcion: 'cualquier casilla de la planilla'
      },
      diversidad: {
        nombre: 'Diversidad sexual y de género', clase: 'diversidad',
        cargos: ['presidencia', 'sindicatura', 'regiduria'],
        descripcion: 'cualquier casilla de la planilla'
      }
    },
    /* Lugar libre: fórmula sin grupo de atención prioritaria. Ocupa las casillas que no son GAP y no tiene restricciones de cargo. */
    lugarLibre: {
      nombre: 'Lugar libre', clase: 'libre',
      cargos: ['presidencia', 'sindicatura', 'regiduria'],
      descripcion: 'cualquier casilla de la planilla'
    },
    cargos: {
      presidencia: { etiqueta: 'Presidenta(o)' },
      sindicatura: { etiqueta: 'Síndica(o)' },
      regiduria: { etiqueta: 'Regidora(or)' }
    },
    /* En estos municipios la presidencia debe ser una fórmula indígena (si hay fórmulas indígenas). */
    presidenciaIndigena: {
      municipios: [
        'Acaxochitlán', 'Alfajayucan', 'Atlapexco', 'Calnali', 'Cardonal', 'Chilcuautla',
        'Huautla', 'Huazalingo', 'Huehuetla', 'Huejutla de Reyes', 'Ixmiquilpan', 'Jaltocán',
        'Lolotla', 'Nicolás Flores', 'San Bartolo Tutotepec', 'San Felipe Orizatlán',
        'San Salvador', 'Santiago de Anaya', 'Tasquillo', 'Tecozautla', 'Tenango de Doria',
        'Tepehuacán de Guerrero', 'Tianguistengo', 'Tlanchinol', 'Xochiatipan', 'Yahualica', 'Zimapán'
      ],
      grupo: 'indigena',
      descripcion: 'En este municipio la presidencia debe ser una fórmula indígena.'
    },
    /* Paridad de la planilla (Reglas-simulador.json): la mitad de las casillas deben ser mujeres
       (si el número es impar, la mayoría). Solo se capturan Mujer y Hombre.
       [POR CONFIRMAR] Alternancia vertical y paridad por casilla: ver validacionesAdicionales. */
    paridad: {
      activa: true
    },
    /* [POR CONFIRMAR] Hooks: funciones (bloque, casilla, estado) => motivo de error o null.
       Aquí se agregarán la alternancia vertical y la regla de doble fórmula por persona. */
    validacionesAdicionales: []
  };

  var raiz = null;
  var estado = null;
  var ultimosDatos = null;
  var arrastre = null;
  var ignorarClic = false;
  var timerAviso = null;

  function escapar(texto) {
    return String(texto).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  function normalizar(texto) {
    return String(texto).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/\s+/g, ' ').trim();
  }

  function textoRegla(grupo) {
    return grupo.descripcion;
  }

  /* Definición (nombre, cargos, clase) del bloque: GAP o lugar libre. */
  function definicionDe(bloque) {
    return bloque.grupo === 'libre' ? REGLAS_PLANILLA.lugarLibre : REGLAS_PLANILLA.grupos[bloque.grupo];
  }

  function puedeEnCasilla(grupo, casilla) {
    if (grupo.cargos.indexOf(casilla.cargo) === -1) return false;
    if (casilla.cargo === 'regiduria' && grupo.regiduriasPermitidas &&
        grupo.regiduriasPermitidas.indexOf(casilla.lugar) === -1) {
      return false;
    }
    return true;
  }

  function aplicaPresidenciaIndigena() {
    var regla = REGLAS_PLANILLA.presidenciaIndigena;
    var enLista = regla.municipios.some(function (m) { return normalizar(m) === normalizar(estado.municipio); });
    return enLista && estado.bloques.some(function (b) { return b.grupo === regla.grupo; });
  }

  /* Solo se marca incumplida cuando la presidencia ya no puede ser indígena
     (ocupada por otro grupo o sin fórmulas pendientes por colocar). */
  function motivoPresidenciaIndigena() {
    if (!aplicaPresidenciaIndigena()) return null;
    var presidencia = buscarCasilla('presidencia-1');
    var bloquesPresidencia = presidencia.bloques.map(buscarBloque);
    if (bloquesPresidencia.some(function (bloque) {
      return bloque.grupo === REGLAS_PLANILLA.presidenciaIndigena.grupo;
    })) return null;
    var grupoPendiente = estado.bloques.some(function (b) {
      return !b.casilla && b.grupo === REGLAS_PLANILLA.presidenciaIndigena.grupo;
    });
    if (grupoPendiente && (!presidencia.bloques.length || estado.compartirGaps)) return null;
    return REGLAS_PLANILLA.presidenciaIndigena.descripcion;
  }

  function construirEstado(datos) {
    var casillas = [
      { id: 'presidencia-1', cargo: 'presidencia', etiqueta: REGLAS_PLANILLA.cargos.presidencia.etiqueta, bloques: [] },
      { id: 'sindicatura-1', cargo: 'sindicatura', etiqueta: REGLAS_PLANILLA.cargos.sindicatura.etiqueta, bloques: [] }
    ];
    var regidurias = Math.max(0, parseInt(datos.regidurias, 10) || 0);
    for (var i = 1; i <= regidurias; i++) {
      casillas.push({ id: 'regiduria-' + i, cargo: 'regiduria', lugar: i, etiqueta: 'Regidora(or) ' + i, bloques: [] });
    }

    var bloques = [];
    var avisos = [];
    Object.keys(REGLAS_PLANILLA.grupos).forEach(function (clave) {
      var grupo = REGLAS_PLANILLA.grupos[clave];
      var cantidad = parseInt((datos.formulas || {})[clave], 10);
      if (isNaN(cantidad)) {
        avisos.push({ grupo: clave, texto: 'Pendiente de confirmar', pendiente: true });
      } else if (cantidad <= 0) {
        avisos.push({ grupo: clave, texto: 'Sin obligación en este municipio' });
      } else {
        for (var j = 1; j <= cantidad; j++) {
          bloques.push({ id: clave + '-' + j, grupo: clave, indice: j, total: cantidad, casilla: null, genero: null });
        }
      }
    });

    /* Las casillas que no ocupa una fórmula GAP se llenan con lugares libres. */
    var lugares = Math.max(0, casillas.length - bloques.length);
    for (var k = 1; k <= lugares; k++) {
      bloques.push({ id: 'libre-' + k, grupo: 'libre', indice: k, total: lugares, casilla: null, genero: null });
    }

    return {
      municipio: datos.municipio || '',
      total: datos.total,
      regidurias: regidurias,
      compartirGaps: datos.permitirCompartirGaps === true,
      casillas: casillas,
      bloques: bloques,
      avisos: avisos,
      poblacion: datos.poblacion || null,
      seleccion: null
    };
  }

  function buscarBloque(id) {
    return estado.bloques.filter(function (b) { return b.id === id; })[0];
  }

  function buscarCasilla(id) {
    return estado.casillas.filter(function (c) { return c.id === id; })[0];
  }

  function etiquetaFormula(bloque) {
    var prefijo = bloque.grupo === 'libre' ? '' : 'fórmula ';
    return definicionDe(bloque).nombre + ' (' + prefijo + bloque.indice + ' de ' + bloque.total + ')';
  }

  function motivoIncumplimiento(bloque, casilla) {
    var grupo = definicionDe(bloque);
    if (!puedeEnCasilla(grupo, casilla)) {
      return grupo.nombre + ' solo puede colocarse en ' + grupo.descripcion + '.';
    }
    for (var i = 0; i < REGLAS_PLANILLA.validacionesAdicionales.length; i++) {
      var motivo = REGLAS_PLANILLA.validacionesAdicionales[i](bloque, casilla, estado);
      if (motivo) return motivo;
    }
    return null;
  }

  function validarColocacion(bloque, casilla) {
    if (casilla.bloques.indexOf(bloque.id) !== -1) return null;
    if (casilla.bloques.length) {
      if (!estado.compartirGaps || bloque.grupo === 'libre') {
        return 'Esa casilla ya tiene una fórmula. Retírela antes de colocar otra.';
      }
      var gruposEnCasilla = casilla.bloques.map(function (id) {
        return buscarBloque(id).grupo;
      });
      if (gruposEnCasilla.indexOf('libre') !== -1 || gruposEnCasilla.indexOf(bloque.grupo) !== -1) {
        return 'Solo puede compartir casilla con fórmulas de GAP diferentes.';
      }
      var generoIncompatible = casilla.bloques.some(function (id) {
        var existente = buscarBloque(id);
        return existente.genero && bloque.genero && existente.genero !== bloque.genero;
      });
      if (generoIncompatible) {
        return 'Las fórmulas de una casilla compartida deben tener el mismo género.';
      }
    }
    var motivo = motivoIncumplimiento(bloque, casilla);
    if (motivo) return motivo;
    return null;
  }

  function retirar(bloqueId) {
    var bloque = buscarBloque(bloqueId);
    if (bloque.casilla) {
      var casilla = buscarCasilla(bloque.casilla);
      casilla.bloques.splice(casilla.bloques.indexOf(bloqueId), 1);
      bloque.casilla = null;
    }
  }

  function colocar(bloqueId, casillaId) {
    var bloque = buscarBloque(bloqueId);
    var casilla = buscarCasilla(casillaId);
    if (casilla.bloques.indexOf(bloqueId) !== -1) return { ok: true, mensaje: '' };
    var motivo = validarColocacion(bloque, casilla);
    if (motivo) return { ok: false, mensaje: motivo, regla: !casilla.bloques.length };
    var generoCompartido = bloque.genero;
    casilla.bloques.forEach(function (id) {
      var generoExistente = buscarBloque(id).genero;
      if (!generoCompartido && generoExistente) generoCompartido = generoExistente;
    });
    retirar(bloqueId);
    casilla.bloques.push(bloqueId);
    bloque.casilla = casillaId;
    if (casilla.bloques.length > 1) {
      casilla.bloques.forEach(function (id) {
        buscarBloque(id).genero = generoCompartido || null;
      });
    }
    estado.seleccion = null;
    return { ok: true, mensaje: etiquetaFormula(bloque) + ' colocada en ' + casilla.etiqueta + '.' };
  }

  /* Paridad se calcula por fórmula postulada, no por cada GAP que cubre. */
  function formulasColocadas() {
    return estado.casillas.filter(function (casilla) {
      return casilla.bloques.length > 0;
    }).map(function (casilla) {
      return buscarBloque(casilla.bloques[0]);
    });
  }

  /* Paridad de la planilla completa. Con n casillas: mujeres >= ceil(n/2) y hombres <= floor(n/2).
     Se marca error en cuanto los hombres ya superan su máximo (no se puede corregir al seguir colocando),
     y al completar la planilla si faltan mujeres. */
  function motivoParidad() {
    var regla = REGLAS_PLANILLA.paridad;
    if (!regla.activa) return null;
    var n = estado.casillas.length;
    var colocadas = formulasColocadas().filter(function (b) { return b.genero; });
    var hombres = colocadas.filter(function (b) { return b.genero === 'hombre'; }).length;
    var mujeres = colocadas.filter(function (b) { return b.genero === 'mujer'; }).length;
    var maxHombres = Math.floor(n / 2);
    var minMujeres = Math.ceil(n / 2);
    if (hombres > maxHombres) {
      return 'Paridad: hay ' + hombres + ' hombres y el máximo para esta planilla es ' + maxHombres + '.';
    }
    var completa = estado.bloques.every(function (b) { return b.casilla; });
    if (completa && mujeres < minMujeres) {
      return 'Paridad: la planilla necesita al menos ' + minMujeres + ' mujeres y tiene ' + mujeres + '.';
    }
    return null;
  }

  function evaluarEstado() {
    var incumplidos = [];
    estado.bloques.forEach(function (b) {
      if (!b.casilla) return;
      var motivo = motivoIncumplimiento(b, buscarCasilla(b.casilla));
      if (motivo) incumplidos.push(motivo);
    });
    var motivoPres = motivoPresidenciaIndigena();
    if (motivoPres) incumplidos.push(motivoPres);
    var motivoPar = motivoParidad();
    if (motivoPar) incumplidos.push(motivoPar);
    if (incumplidos.length) return { tipo: 'error', texto: 'Regla incumplida: ' + incumplidos[0] };
    var pendientes = estado.bloques.filter(function (b) { return !b.casilla; }).length;
    if (pendientes) return { tipo: 'aviso', texto: 'Faltan ' + pendientes + ' fórmula(s) por colocar para cumplir las reglas.' };
    var sinGenero = formulasColocadas().filter(function (b) { return !b.genero; }).length;
    if (sinGenero) return { tipo: 'aviso', texto: 'Falta indicar el género de ' + sinGenero + ' fórmula(s) en el banco.' };
    if (estado.avisos.some(function (aviso) { return aviso.pendiente; })) {
      return { tipo: 'aviso', texto: 'Hay requisitos pendientes de confirmar para este municipio.' };
    }
    return { tipo: 'ok', texto: 'La planilla cumple las reglas de este municipio' };
  }

  function anunciar(texto) {
    var el = raiz.querySelector('[data-anuncios]');
    el.textContent = '';
    setTimeout(function () { el.textContent = texto; }, 50);
  }

  function mostrarAviso(texto) {
    var el = raiz.querySelector('[data-aviso]');
    el.textContent = texto;
    clearTimeout(timerAviso);
    timerAviso = setTimeout(function () { el.textContent = ''; }, 6000);
  }

  function mostrarReglaIncumplida(texto) {
    var mensaje = 'Regla incumplida: ' + texto;
    var contenedor = raiz.querySelector('[data-estado]');
    contenedor.className = 'planilla-estado is-error';
    raiz.querySelector('[data-estado-icono]').textContent = '!';
    raiz.querySelector('[data-estado-texto]').textContent = mensaje;
    anunciar(mensaje);
  }

  /* ---------- Render ---------- */

  function htmlBloque(bloque, enBanco) {
    var grupo = definicionDe(bloque);
    var seleccionado = estado.seleccion === bloque.id;
    var clases = ['planilla-bloque', 'grupo-' + grupo.clase];
    if (seleccionado) clases.push('is-seleccionada');
    if (enBanco && bloque.casilla) clases.push('is-colocada');

    var detalle = bloque.grupo === 'libre' ? 'Lugar ' : 'Fórmula ';
    var chip = enBanco
      ? '<span class="planilla-banco-chip">' + (bloque.casilla ? '✓ Usada' : 'Disponible') + '</span>'
      : '';
    var contenido = chip + '<span class="planilla-bloque-grupo">' + escapar(grupo.nombre) + '</span>' +
      '<span class="planilla-bloque-detalle">' + detalle + bloque.indice + ' de ' + bloque.total + '</span>';
    var nombreCasilla = bloque.casilla ? buscarCasilla(bloque.casilla).etiqueta : '';

    if (!enBanco) {
      return '<span class="' + clases.join(' ') + '" data-bloque="' + bloque.id + '">' + contenido + '</span>';
    }
    if (bloque.casilla) {
      contenido += '<span class="planilla-bloque-estado">Colocada en ' + escapar(nombreCasilla) + '</span>';
    }
    var accesible = etiquetaFormula(bloque) + (bloque.casilla ? ', colocada en ' + nombreCasilla : ', en el banco');
    return '<button type="button" class="' + clases.join(' ') + '" data-bloque="' + bloque.id +
      '" aria-pressed="' + seleccionado + '" aria-label="' + escapar(accesible) + '">' + contenido + '</button>';
  }

  function htmlCasilla(casilla) {
    var interior = '<span class="planilla-casilla-cargo">' + escapar(casilla.etiqueta) + '</span>';
    var descripcion = casilla.etiqueta + ': vacía';
    if (casilla.bloques.length) {
      var bloques = casilla.bloques.map(buscarBloque);
      interior += bloques.map(function (bloque) {
        return htmlBloque(bloque, false);
      }).join('');
      if (bloques.length > 1) {
        interior += '<span class="planilla-casilla-compartida">Una fórmula cubre ' + bloques.length + ' GAP</span>';
      }
      descripcion = casilla.etiqueta + ': ' + bloques.map(function (bloque) {
        return definicionDe(bloque).nombre;
      }).join(', ') + (bloques.length > 1 ? ', una fórmula compartida' : '');
    } else {
      interior += '<span class="planilla-casilla-vacia">Vacía</span>';
    }
    interior += '<span class="planilla-suelta" aria-hidden="true">Suelta aquí</span>';
    return '<button type="button" class="planilla-casilla' +
      (casilla.bloques.length ? ' is-ocupada' : '') +
      (casilla.bloques.length > 1 ? ' is-compartida' : '') +
      '" data-casilla="' + casilla.id + '" aria-label="' + escapar(descripcion) + '">' + interior + '</button>';
  }

  function htmlFila(etiqueta, casillas, variante) {
    return '<div class="planilla-fila planilla-fila--' + variante + '">' +
      '<span class="planilla-fila-etiqueta">' + etiqueta + '</span>' +
      '<div class="planilla-casillas planilla-casillas--' + variante + '">' +
      casillas.map(htmlCasilla).join('') + '</div></div>';
  }

  /* Género de la fórmula: se captura en el banco; null = sin género capturado. */
  var OPCIONES_GENERO = [
    { valor: '', texto: 'Género' },
    { valor: 'mujer', texto: 'Mujer' },
    { valor: 'hombre', texto: 'Hombre' }
  ];

  function htmlBloqueBanco(bloque) {
    var opciones = OPCIONES_GENERO.map(function (o) {
      var marcada = (bloque.genero || '') === o.valor ? ' selected' : '';
      return '<option value="' + o.valor + '"' + marcada + '>' + o.texto + '</option>';
    }).join('');
    var clase = bloque.grupo === 'libre' ? 'libre' : REGLAS_PLANILLA.grupos[bloque.grupo].clase;
    var estadoUso = bloque.casilla ? ' is-usada' : ' is-disponible';
    return '<div class="planilla-banco-item grupo-' + clase + estadoUso + (bloque.genero ? '' : ' is-genero-pendiente') + '">' +
      htmlBloque(bloque, true) +
      '<select class="planilla-genero" data-genero="' + bloque.id + '"' +
      (bloque.casilla && !bloque.genero ? ' aria-invalid="true"' : '') +
      ' aria-label="Género de ' + escapar(etiquetaFormula(bloque)) + '">' +
      opciones + '</select></div>';
  }

  function seccionBanco(clase, nombre, cantidad, contenido) {
    return '<section class="planilla-grupo-banco" aria-label="' + escapar(nombre) + '">' +
      '<h5 class="planilla-grupo-titulo"><span class="planilla-grupo-punto grupo-' + clase + '" aria-hidden="true"></span>' +
      escapar(nombre) + (cantidad ? ' <span class="planilla-grupo-cuenta">' + cantidad + '</span>' : '') + '</h5>' +
      '<div class="planilla-grupo-items">' + contenido + '</div></section>';
  }

  function htmlBanco() {
    var html = '';
    Object.keys(REGLAS_PLANILLA.grupos).forEach(function (clave) {
      var grupo = REGLAS_PLANILLA.grupos[clave];
      var bloques = estado.bloques.filter(function (b) { return b.grupo === clave; });
      var items = bloques.map(htmlBloqueBanco);
      estado.avisos.filter(function (a) { return a.grupo === clave; }).forEach(function (a) {
        items.push('<div class="planilla-bloque is-no-disponible" aria-disabled="true">' +
          '<span class="planilla-bloque-grupo">' + escapar(grupo.nombre) + '</span>' +
          '<span class="planilla-bloque-detalle">' + escapar(a.texto) + '</span></div>');
      });
      if (items.length) html += seccionBanco(grupo.clase, grupo.nombre, bloques.length, items.join(''));
    });
    var libres = estado.bloques.filter(function (b) { return b.grupo === 'libre'; });
    if (libres.length) {
      html += seccionBanco('libre', 'Lugares libres', libres.length, libres.map(htmlBloqueBanco).join(''));
    }
    return html || '<p class="planilla-ayuda">Este municipio no tiene fórmulas obligatorias por colocar.</p>';
  }

  function htmlChips() {
    var chips = [];
    Object.keys(REGLAS_PLANILLA.grupos).forEach(function (clave) {
      var grupo = REGLAS_PLANILLA.grupos[clave];
      if (estado.bloques.some(function (b) { return b.grupo === clave; })) {
        chips.push('<li class="planilla-chip grupo-' + grupo.clase + '">' + escapar(grupo.nombre + ': ' + textoRegla(grupo)) + '</li>');
      }
    });
    if (aplicaPresidenciaIndigena()) {
      chips.push('<li class="planilla-chip grupo-indigena">Presidencia indígena obligatoria en este municipio</li>');
    }
    return '<ul class="planilla-chips" aria-label="Reglas activas">' + chips.join('') + '</ul>';
  }

  function htmlContenido() {
    var seleccionado = estado.seleccion ? buscarBloque(estado.seleccion) : null;
    var colocadas = estado.casillas.filter(function (casilla) {
      return casilla.bloques.length > 0;
    }).length;
    var total = estado.casillas.length;
    var porcentaje = total ? Math.round(colocadas / total * 100) : 0;
    var casillasDeCargo = function (cargo) {
      return estado.casillas.filter(function (c) { return c.cargo === cargo; });
    };
    var devolver = seleccionado && seleccionado.casilla
      ? '<button type="button" class="planilla-btn" data-accion="devolver">Devolver al banco</button>'
      : '';

    return '<div class="planilla-estado is-ok" data-estado>' +
      '<div class="planilla-estado-mensaje">' +
        '<span data-estado-icono aria-hidden="true">✓</span>' +
        '<span data-estado-texto>La planilla cumple las reglas de este municipio</span>' +
      '</div>' +
      '<div class="planilla-acciones">' +
        '<button type="button" class="planilla-btn" data-accion="reiniciar">Reiniciar</button>' +
      '</div>' +
    '</div>' +
    '<div class="planilla-layout">' +
      '<div class="planilla-columna planilla-columna--banco">' +
        '<div class="planilla-banco-cabecera"><h4 class="planilla-subtitulo">Banco de fórmulas</h4>' + devolver + '</div>' +
        '<div class="planilla-banco" data-zona="banco">' + htmlBanco() + '</div>' +
      '</div>' +
      '<div class="planilla-columna planilla-columna--planilla">' +
        '<h4 class="planilla-subtitulo">Planilla del municipio</h4>' +
        '<div class="planilla-progreso">' +
          '<div class="planilla-progreso-barra is-' + (porcentaje === 100 ? 'completo' : porcentaje >= 50 ? 'medio' : 'inicial') + '" role="progressbar" aria-label="Casillas ocupadas" aria-valuemin="0" aria-valuemax="' + total + '" aria-valuenow="' + colocadas + '">' +
            '<span style="width:' + porcentaje + '%"></span></div>' +
          '<p class="planilla-progreso-texto">' + colocadas + ' de ' + total + ' casillas ocupadas</p>' +
        '</div>' +
        '<div class="planilla-filas">' +
          htmlFila('Presidenta(o)', casillasDeCargo('presidencia'), 'linea') +
          htmlFila('Síndica(o)', casillasDeCargo('sindicatura'), 'linea') +
          htmlFila('Regidoras(es) · ' + casillasDeCargo('regiduria').length + ' lugares', casillasDeCargo('regiduria'), 'rejilla') +
        '</div>' +
        htmlChips() +
        '<div class="planilla-descarga">' +
          '<button type="button" class="planilla-btn planilla-btn--primario" data-accion="descargar" aria-describedby="planilla-descarga-ayuda" disabled>Descargar PDF</button>' +
          '<p id="planilla-descarga-ayuda">Disponible cuando la planilla esté completa y cumpla las reglas confirmadas.</p>' +
        '</div>' +
      '</div>' +
    '</div>';
  }

  function actualizarEstado() {
    var estadoActual = evaluarEstado();
    var contenedor = raiz.querySelector('[data-estado]');
    contenedor.className = 'planilla-estado is-' + (estadoActual.tipo === 'ok' ? 'ok' : estadoActual.tipo === 'error' ? 'error' : 'aviso');
    raiz.querySelector('[data-estado-icono]').textContent = estadoActual.tipo === 'ok' ? '✓' : '!';
    raiz.querySelector('[data-estado-texto]').textContent = estadoActual.texto;
    raiz.querySelector('[data-accion="descargar"]').disabled = estadoActual.tipo !== 'ok';
  }

  async function descargarPlanilla() {
    if (evaluarEstado().tipo !== 'ok') {
      mostrarAviso('Complete la planilla y confirme las reglas antes de descargarla.');
      return;
    }
    if (!window.jspdf || !window.jspdf.jsPDF) {
      mostrarAviso('No se pudo cargar la herramienta para generar el PDF.');
      return;
    }

    try {
      var respuestaImagen = await fetch('images/marca_agua.jpg');
      if (!respuestaImagen.ok) throw new Error('No fue posible cargar la marca de agua.');
      var blobImagen = await respuestaImagen.blob();
      var marcaAgua = await new Promise(function (resolver, rechazar) {
        var lector = new FileReader();
        lector.onload = function () { resolver(lector.result); };
        lector.onerror = function () { rechazar(new Error('No fue posible leer la marca de agua.')); };
        lector.readAsDataURL(blobImagen);
      });

      var pdf = new window.jspdf.jsPDF({ orientation: 'portrait', unit: 'mm', format: [210, 272] });
      var margen = 18;
      var margenSuperior = 72;
      var margenInferior = 24;
      var ancho = pdf.internal.pageSize.getWidth() - margen * 2;
      var limite = pdf.internal.pageSize.getHeight() - margenInferior;
      var y = margenSuperior;

      function agregarMarcaAgua() {
        var anchoPagina = pdf.internal.pageSize.getWidth();
        var altoPagina = pdf.internal.pageSize.getHeight();
        pdf.addImage(marcaAgua, 'JPEG', 0, 0, anchoPagina, altoPagina, undefined, 'FAST');
      }

      agregarMarcaAgua();

      function escribir(texto, estilo, tamano) {
        pdf.setFont('helvetica', estilo);
        pdf.setFontSize(tamano);
        var lineas = pdf.splitTextToSize(texto, ancho);
        lineas.forEach(function (linea) {
          if (y + 6 > limite) {
            pdf.addPage();
            y = margenSuperior;
            agregarMarcaAgua();
          }
          pdf.text(linea, margen, y);
          y += 6;
        });
      }

      escribir('Simulación de planilla', 'bold', 18);
      y += 3;
      escribir('Municipio: ' + estado.municipio, 'normal', 12);
      escribir('Integrantes: ' + estado.casillas.length, 'normal', 12);
      escribir('Estado: ' + evaluarEstado().texto, 'normal', 12);
      y += 6;

      estado.casillas.forEach(function (casilla) {
        var bloques = casilla.bloques.map(buscarBloque);
        if (y + 18 > limite) {
          pdf.addPage();
          y = margenSuperior;
          agregarMarcaAgua();
        }
        escribir(casilla.etiqueta, 'bold', 12);
        var gruposGAP = bloques.map(function (bloque) {
          return definicionDe(bloque).nombre;
        });
        escribir(bloques.length > 1
          ? 'Una fórmula cubre: ' + gruposGAP.join(', ')
          : gruposGAP[0], 'normal', 11);
        escribir('Género: ' + (bloques[0].genero === 'mujer' ? 'Mujer' : 'Hombre'), 'normal', 11);
        y += 4;
      });

      var nombre = normalizar(estado.municipio).replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
      pdf.save('planilla-' + nombre + '.pdf');
      anunciar('Descarga del PDF iniciada.');
    } catch (error) {
      console.error('No fue posible generar el PDF de la planilla.', error);
      mostrarAviso('No fue posible generar el PDF de la planilla. Inténtelo de nuevo.');
    }
  }

  function pintar(enfocarSelector) {
    raiz.querySelector('[data-pill]').textContent = estado.municipio + ' · ' + estado.total + ' integrantes';
    raiz.querySelector('[data-contenido]').innerHTML = htmlContenido();
    actualizarEstado();
    if (enfocarSelector) {
      var el = raiz.querySelector(enfocarSelector);
      if (el) el.focus({ preventScroll: true });
    }
  }

  function selectorBloqueBanco(id) {
    return '[data-zona="banco"] [data-bloque="' + id + '"]';
  }

  function nombreDeSeleccion(bloque) {
    return etiquetaFormula(bloque) + (bloque.casilla
      ? ', colocada en ' + buscarCasilla(bloque.casilla).etiqueta
      : '');
  }

  /* ---------- Teclado ---------- */

  function seleccionar(bloqueId) {
    estado.seleccion = bloqueId;
    var bloque = buscarBloque(bloqueId);
    var mensaje = bloque.casilla
      ? nombreDeSeleccion(bloque) + ' seleccionada. Elija otra casilla o devuélvala al banco.'
      : nombreDeSeleccion(bloque) + ' seleccionada. Tab para elegir una casilla y Enter para colocarla.';
    pintar(bloque.casilla ? '[data-casilla="' + bloque.casilla + '"]' : selectorBloqueBanco(bloqueId));
    anunciar(mensaje);
  }

  function alternarSeleccion(bloqueId) {
    if (estado.seleccion === bloqueId) {
      estado.seleccion = null;
      pintar(selectorBloqueBanco(bloqueId));
      anunciar('Selección cancelada.');
      return;
    }
    seleccionar(bloqueId);
  }

  function gestionarCasilla(casillaId) {
    var casilla = buscarCasilla(casillaId);
    if (estado.seleccion) {
      var resultado = colocar(estado.seleccion, casillaId);
      if (!resultado.ok) {
        if (resultado.regla) mostrarReglaIncumplida(resultado.mensaje);
        else mostrarAviso(resultado.mensaje);
        return;
      }
      if (resultado.mensaje) anunciar(resultado.mensaje);
      pintar('[data-casilla="' + casillaId + '"]');
      return;
    }
    if (casilla.bloques.length) {
      seleccionar(casilla.bloques[0]);
      return;
    }
    anunciar('Casilla vacía. Seleccione primero una fórmula del banco.');
  }

  function alHacerClic(e) {
    var accion = e.target.closest('[data-accion]');
    if (accion) {
      ejecutarAccion(accion.getAttribute('data-accion'));
      return;
    }
    var esRaton = e.detail > 0;
    if (ignorarClic && esRaton) {
      ignorarClic = false;
      return;
    }
    ignorarClic = false;
    var casillaEl = e.target.closest('[data-casilla]');
    var bloqueEl = e.target.closest('[data-bloque]');
    if (bloqueEl && !(estado.seleccion && casillaEl)) {
      alternarSeleccion(bloqueEl.getAttribute('data-bloque'));
      return;
    }
    if (casillaEl) gestionarCasilla(casillaEl.getAttribute('data-casilla'));
  }

  function ejecutarAccion(accion) {
    if (accion === 'reiniciar') reiniciar();
    else if (accion === 'descargar') descargarPlanilla();
    else if (accion === 'devolver' && estado.seleccion) {
      var id = estado.seleccion;
      retirar(id);
      estado.seleccion = null;
      pintar(selectorBloqueBanco(id));
      anunciar(etiquetaFormula(buscarBloque(id)) + ' devuelta al banco.');
    }
  }

  function alCambiarGenero(e) {
    var select = e.target.closest('[data-genero]');
    if (!select) return;
    var bloque = buscarBloque(select.getAttribute('data-genero'));
    if (!bloque) return;
    bloque.genero = select.value || null;
    if (bloque.casilla) {
      buscarCasilla(bloque.casilla).bloques.forEach(function (id) {
        buscarBloque(id).genero = bloque.genero;
      });
    }
    var etiqueta = bloque.genero
      ? OPCIONES_GENERO.filter(function (o) { return o.valor === bloque.genero; })[0].texto
      : 'pendiente';
    pintar('[data-genero="' + bloque.id + '"]');
    anunciar('Género de ' + etiquetaFormula(bloque) + ': ' + etiqueta + '.');
  }

  function alTeclear(e) {
    if (e.key !== 'Escape' || !estado.seleccion) return;
    var id = estado.seleccion;
    estado.seleccion = null;
    pintar(selectorBloqueBanco(id));
    anunciar('Selección cancelada.');
  }

  /* ---------- Arrastre con Pointer Events (mouse y touch) ---------- */

  function marcarDestinos(bloque) {
    raiz.classList.add('is-arrastrando');
    estado.casillas.forEach(function (c) {
      var el = raiz.querySelector('[data-casilla="' + c.id + '"]');
      if (!el) return;
      if (c.bloques.indexOf(bloque.id) !== -1) el.classList.add('is-origen');
      else if (validarColocacion(bloque, c)) el.classList.add('is-invalida');
      else el.classList.add('is-valida');
    });
    if (bloque.casilla) raiz.querySelector('[data-zona="banco"]').classList.add('is-valida');
  }

  function resaltarObjetivo(x, y) {
    var bajo = document.elementFromPoint(x, y);
    var objetivo = bajo && bajo.closest('[data-casilla]');
    raiz.querySelectorAll('[data-casilla]').forEach(function (c) {
      c.classList.toggle('is-objetivo', c === objetivo);
    });
  }

  function moverGhost(x, y) {
    arrastre.ghost.style.transform = 'translate(' + (x - arrastre.offX) + 'px,' + (y - arrastre.offY) + 'px) rotate(-3deg)';
  }

  function iniciarArrastre(e) {
    arrastre.activo = true;
    try { arrastre.elemento.setPointerCapture(e.pointerId); } catch (err) { /* sin captura: el arrastre sigue por document */ }
    var ghost = arrastre.elemento.cloneNode(true);
    ghost.classList.add('planilla-ghost');
    ghost.classList.remove('is-colocada', 'is-seleccionada');
    ghost.setAttribute('aria-hidden', 'true');
    ghost.style.width = arrastre.rect.width + 'px';
    document.body.appendChild(ghost);
    arrastre.ghost = ghost;
    arrastre.elemento.classList.add('is-arrastrando');
    marcarDestinos(arrastre.bloque);
  }

  function limpiarArrastre(a) {
    raiz.classList.remove('is-arrastrando');
    raiz.querySelectorAll('.is-valida, .is-invalida, .is-origen, .is-objetivo, .is-arrastrando').forEach(function (el) {
      el.classList.remove('is-valida', 'is-invalida', 'is-origen', 'is-objetivo', 'is-arrastrando');
    });
    try { a.elemento.releasePointerCapture(a.id); } catch (err) { /* ya liberada */ }
  }

  function volverAlOrigen(a) {
    if (!a.ghost) return;
    var reducir = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var ghost = a.ghost;
    ghost.style.transition = reducir ? 'none' : 'transform 280ms cubic-bezier(0.2, 0.8, 0.2, 1)';
    ghost.style.transform = 'translate(' + a.rect.left + 'px,' + a.rect.top + 'px) rotate(0deg)';
    setTimeout(function () { ghost.remove(); }, reducir ? 0 : 300);
  }

  function alPresionar(e) {
    if (e.button !== undefined && e.button !== 0) return;
    ignorarClic = false;
    var el = e.target.closest('[data-bloque]');
    if (!el) return;
    var bloque = buscarBloque(el.getAttribute('data-bloque'));
    if (!bloque) return;
    var rect = el.getBoundingClientRect();
    arrastre = {
      bloque: bloque,
      elemento: el,
      id: e.pointerId,
      x0: e.clientX,
      y0: e.clientY,
      rect: rect,
      offX: e.clientX - rect.left,
      offY: e.clientY - rect.top,
      activo: false,
      ghost: null
    };
  }

  function alMover(e) {
    if (!arrastre || e.pointerId !== arrastre.id) return;
    if (!arrastre.activo) {
      if (Math.abs(e.clientX - arrastre.x0) + Math.abs(e.clientY - arrastre.y0) < 6) return;
      iniciarArrastre(e);
    }
    moverGhost(e.clientX, e.clientY);
    resaltarObjetivo(e.clientX, e.clientY);
  }

  function alSoltar(e) {
    if (!arrastre || e.pointerId !== arrastre.id) return;
    var a = arrastre;
    arrastre = null;
    if (!a.activo) return;
    ignorarClic = true;

    var bajo = document.elementFromPoint(e.clientX, e.clientY);
    var casillaEl = bajo && bajo.closest('[data-casilla]');
    var bancoEl = bajo && bajo.closest('[data-zona="banco"]');
    var resultado = null;
    if (casillaEl) {
      resultado = colocar(a.bloque.id, casillaEl.getAttribute('data-casilla'));
    } else if (bancoEl && a.bloque.casilla) {
      retirar(a.bloque.id);
      resultado = { ok: true, mensaje: etiquetaFormula(a.bloque) + ' devuelta al banco.' };
    }

    limpiarArrastre(a);
    if (resultado && resultado.ok) {
      if (a.ghost) a.ghost.remove();
      if (resultado.mensaje) anunciar(resultado.mensaje);
      pintar();
      return;
    }
    volverAlOrigen(a);
    if (resultado && !resultado.ok) {
      if (resultado.regla) mostrarReglaIncumplida(resultado.mensaje);
      else mostrarAviso(resultado.mensaje);
    }
  }

  function cancelarArrastre() {
    if (!arrastre) return;
    var a = arrastre;
    arrastre = null;
    if (a.activo) {
      limpiarArrastre(a);
      volverAlOrigen(a);
    }
  }

  /* ---------- Acciones públicas ---------- */

  function reiniciar() {
    if (!ultimosDatos) return;
    estado = construirEstado(ultimosDatos);
    pintar();
    anunciar('Simulación reiniciada.');
  }

  function render(datos) {
    ultimosDatos = datos;
    estado = construirEstado(datos);
    pintar();
    anunciar('Simulación de planilla de ' + estado.municipio + ' lista. ' + estado.casillas.length + ' casillas por llenar.');
  }

  function iniciar() {
    raiz = document.getElementById('planilla-sim');
    if (!raiz) return;
    raiz.addEventListener('click', alHacerClic);
    raiz.addEventListener('pointerdown', alPresionar);
    raiz.addEventListener('keydown', alTeclear);
    raiz.addEventListener('change', alCambiarGenero);
    document.addEventListener('pointermove', alMover);
    document.addEventListener('pointerup', alSoltar);
    document.addEventListener('pointercancel', cancelarArrastre);
  }

  window.PlanillaSimulacion = {
    REGLAS_PLANILLA: REGLAS_PLANILLA,
    render: render,
    reiniciar: reiniciar
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', iniciar);
  } else {
    iniciar();
  }
})();
