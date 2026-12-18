<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../comprobar.php';
require_once __DIR__ . '/../db/cache_helpers.php';

function responderApi($codigo, $datos) {
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

function formatearFichaApi($ficha) {
    $cabildo = $ficha['cabildo'];
    $indigena = $ficha['reglas_postulacion']['ayuntamientos']['indigena'] ?? [];
    $diversidad = $ficha['diversidad_sexual'];

    return [
        'clave' => $ficha['clave_geoestadistica'],
        'nombre' => $ficha['nombre'],
        'planilla' => [
            'presidencia' => $cabildo['presidente'] ?? null,
            'sindicatura' => $cabildo['sindicos'] ?? null,
            'regidurias' => $ficha['regidores'],
            'regidurias_mr' => $cabildo['regidoresMR'] ?? null,
            'regidurias_rp' => $cabildo['regidoresRP'] ?? null,
            'total' => $ficha['totalPlanilla']
        ],
        'acciones_afirmativas' => [
            'personas_con_discapacidad' => $ficha['personas_discapacidad'],
            'personas_jovenes' => $ficha['personas_jovenes'],
            'diversidad_sexual_y_genero' => match ($diversidad) {
                'Disponible_Estatal' => 'obligatoria',
                'Sin_Obligacion' => 'sin_obligacion',
                default => 'pendiente'
            },
            'personas_indigenas' => $indigena['formulas_minimas'] ?? null
        ]
    ];
}

/** Devuelve la ficha de los 84 municipios, o null si alguna no se pudo construir. */
function construirCatalogoMunicipiosApi() {
    set_time_limit(300);
    $catalogo = obtenerMunicipiosInegiHidalgo();
    if (count($catalogo) !== 84) {
        return null;
    }

    $registros = [];
    foreach ($catalogo as $municipio) {
        $ficha = construirFichaMunicipal($municipio['clave']);
        if (isset($ficha['error']) || $ficha['poblacion_municipio'] === null) {
            return null;
        }
        $registro = formatearFichaApi($ficha);
        $registro['categoria_indigena'] = $ficha['categoria_indigena_oficial'];
        $registros[] = $registro;
    }
    return $registros;
}

/**
 * Usa el catálogo guardado durante el TTL definido. Si no, lo reconstruye.
 * Si la reconstrucción falla, responde con la última versión guardada.
 */
function obtenerCatalogoMunicipiosApi() {
    $archivo = __DIR__ . '/../cache/catalogo_municipios_api.json';
    $guardado = is_file($archivo) ? json_decode((string) file_get_contents($archivo), true) : null;
    $guardadoValido = is_array($guardado) && isset($guardado['municipios']);

    if ($guardadoValido && time() - filemtime($archivo) < CACHE_TTL_CATALOGO_API) {
        return $guardado['municipios'];
    }

    $registros = construirCatalogoMunicipiosApi();
    if ($registros !== null) {
        if (!is_dir(dirname($archivo))) {
            mkdir(dirname($archivo), 0755, true);
        }
        if (!guardarCacheJson($archivo,
            ['generado_en' => date('c'), 'municipios' => $registros],
        )) {
            error_log('No fue posible guardar el catálogo completo de la API municipal.');
        }
        return $registros;
    }

    return $guardadoValido ? $guardado['municipios'] : null;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responderApi(405, ['error' => 'Método no permitido. Usa GET.']);
}

$configApi = is_file(__DIR__ . '/../db/api_config.php') ? require __DIR__ . '/../db/api_config.php' : null;
$claveConfigurada = is_array($configApi) ? (string) ($configApi['clave'] ?? '') : '';
if ($claveConfigurada === '' || $claveConfigurada === 'CAMBIAR_ESTA_CLAVE') {
    responderApi(503, ['error' => 'La API no está configurada. Define la clave en db/api_config.php.']);
}

$claveRecibida = (string) ($_SERVER['HTTP_X_API_KEY'] ?? '');
if (!hash_equals($claveConfigurada, $claveRecibida)) {
    responderApi(401, ['error' => 'Clave de API no válida. Envía el encabezado X-API-Key.']);
}

if (isset($_GET['catalogo'])) {
    if ($_GET['catalogo'] !== 'completo') {
        responderApi(400, ['error' => 'Catálogo no válido. Usa catalogo=completo.']);
    }

    $municipios = obtenerCatalogoMunicipiosApi();
    if ($municipios === null) {
        responderApi(502, ['error' => 'No fue posible construir el catálogo municipal.']);
    }

    $categoriasValidas = ['Municipio indígena', 'Con representación indígena', 'Sin representación indígena'];
    $diversidadesValidas = ['obligatoria', 'sin_obligacion', 'pendiente'];
    $filtroCategoria = trim((string) ($_GET['categoria_indigena'] ?? ''));
    $filtroDiversidad = trim((string) ($_GET['diversidad'] ?? ''));

    if ($filtroCategoria !== '' && !in_array($filtroCategoria, $categoriasValidas, true)) {
        responderApi(400, ['error' => 'categoria_indigena no válida.', 'valores' => $categoriasValidas]);
    }
    if ($filtroDiversidad !== '' && !in_array($filtroDiversidad, $diversidadesValidas, true)) {
        responderApi(400, ['error' => 'diversidad no válida.', 'valores' => $diversidadesValidas]);
    }

    $filtrados = array_values(array_filter($municipios, function ($municipio) use ($filtroCategoria, $filtroDiversidad) {
        return ($filtroCategoria === '' || $municipio['categoria_indigena'] === $filtroCategoria)
            && ($filtroDiversidad === '' || $municipio['acciones_afirmativas']['diversidad_sexual_y_genero'] === $filtroDiversidad);
    }));

    responderApi(200, ['total' => count($filtrados), 'municipios' => $filtrados]);
}

if (!isset($_GET['municipio'])) {
    $municipios = obtenerCatalogoMunicipiosApi();
    if ($municipios === null) {
        responderApi(502, ['error' => 'No fue posible construir el catálogo municipal.']);
    }
    responderApi(200, ['total' => count($municipios), 'municipios' => $municipios]);
}

$ficha = construirFichaMunicipal(trim((string) $_GET['municipio']));
if (isset($ficha['error'])) {
    responderApi($ficha['codigo'], ['error' => $ficha['error']]);
}

responderApi(200, formatearFichaApi($ficha));
