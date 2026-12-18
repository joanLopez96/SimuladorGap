<?php
// Diagnóstico temporal: súbelo junto a comprobar.php, ábrelo en el navegador y BÓRRALO después.
header('Content-Type: text/plain; charset=utf-8');
require_once __DIR__ . '/db/inegi_config.php';

function linea($ok, $texto) { echo ($ok ? '[OK]    ' : '[FALLA] ') . $texto . "\n"; }

echo "PHP " . PHP_VERSION . " | usuario: " . (function_exists('posix_geteuid') ? (posix_getpwuid(posix_geteuid())['name'] ?? '?') : get_current_user()) . "\n\n";

linea(ini_get('allow_url_fopen'), 'allow_url_fopen = ' . var_export((bool) ini_get('allow_url_fopen'), true) . ' (necesario para file_get_contents a INEGI)');
linea(extension_loaded('openssl'), 'extensión openssl');
linea(function_exists('curl_init'), 'extensión curl (necesaria para la API del IEEH)');

$cache = __DIR__ . '/cache';
linea(is_dir($cache), 'existe la carpeta cache/');
linea(is_writable($cache), 'cache/ tiene permiso de escritura para PHP');
$prueba = $cache . '/.prueba_escritura';
$escribe = @file_put_contents($prueba, 'x') !== false;
linea($escribe, 'se puede crear un archivo en cache/');
if ($escribe) { @unlink($prueba); }
$noEscribibles = 0;
foreach (glob($cache . '/*.json') ?: [] as $f) { if (!is_writable($f)) { $noEscribibles++; } }
linea($noEscribibles === 0, "archivos .json de cache/ sin permiso de escritura: $noEscribibles");
$f = $cache . '/inegi_1002000001_13.json';
if (is_file($f)) {
    $edad = time() - filemtime($f);
    linea($edad < CACHE_TTL_INDICADORES, 'antigüedad del caché estatal: ' . round($edad / 3600, 1) . ' h (más de ' . round(CACHE_TTL_INDICADORES / 86400) . ' días obliga a consultar INEGI)');
}

linea(INEGI_API_TOKEN !== '' && INEGI_API_TOKEN !== 'TU_TOKEN_AQUI', 'token de INEGI configurado');

$url = sprintf('https://www.inegi.org.mx/app/api/indicadores/desarrolladores/jsonxml/INDICATOR/%s/es/%s/false/BISE/2.0/%s?type=json',
    INEGI_INDICADOR_POBLACION, INEGI_ESTADO, INEGI_API_TOKEN);
$ctx = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
$t = microtime(true);
$r = @file_get_contents($url, false, $ctx);
$err = error_get_last();
$datos = $r === false ? null : json_decode($r, true);
$http = isset($http_response_header[0]) ? $http_response_header[0] : 'sin respuesta';
linea(isset($datos['Series']), 'consulta a INEGI con file_get_contents: ' . $http . ' en ' . round(microtime(true) - $t, 2) . ' s'
    . ($r === false && $err ? ' | ' . str_replace(INEGI_API_TOKEN, '***', $err['message']) : ''));
if ($r !== false && !isset($datos['Series'])) { echo "        Respuesta: " . substr(str_replace(INEGI_API_TOKEN, '***', $r), 0, 200) . "\n"; }

$r2 = @file_get_contents('https://gaia.inegi.org.mx/wscatgeo/v2/mgem/13', false, $ctx);
$d2 = $r2 === false ? null : json_decode($r2, true);
linea(count($d2['datos'] ?? []) === 84, 'catálogo de municipios de INEGI (gaia.inegi.org.mx): ' . count($d2['datos'] ?? []) . ' municipios');
