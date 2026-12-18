<?php

require_once __DIR__ . '/../db/inegi_config.php';
require_once __DIR__ . '/../db/cache_helpers.php';

$fallos = [];

$vigenciasEsperadas = [
    'CACHE_TTL_INDICADORES' => 30 * 24 * 60 * 60,
    'CACHE_TTL_INDICADORES_SIN_DATO' => 30 * 60,
    'CACHE_TTL_CATALOGO_MUNICIPIOS' => 7 * 24 * 60 * 60,
    'CACHE_TTL_CATALOGOS_IEEH' => 7 * 24 * 60 * 60,
    'CACHE_TTL_CATALOGO_API' => 7 * 24 * 60 * 60,
];

foreach ($vigenciasEsperadas as $nombre => $esperado) {
    if (!defined($nombre) || constant($nombre) !== $esperado) {
        $fallos[] = $nombre . ' tiene una vigencia incorrecta.';
    }
}

$archivoPrueba = __DIR__ . '/../cache/.prueba_cache_vigencias.json';
$resultado = guardarCacheJson($archivoPrueba, ['valor' => 123, 'etiqueta' => 'prueba']);
if (!$resultado || !is_file($archivoPrueba)) {
    $fallos[] = 'No se pudo guardar JSON mediante la escritura segura.';
} else {
    $contenido = json_decode((string) file_get_contents($archivoPrueba), true);
    if (!is_array($contenido) || $contenido['valor'] !== 123 || $contenido['etiqueta'] !== 'prueba') {
        $fallos[] = 'El JSON escrito no conserva los datos esperados.';
    }
    @unlink($archivoPrueba);
}

$temporales = glob(dirname($archivoPrueba) . '/.cache-*') ?: [];
if (count($temporales) !== 0) {
    $fallos[] = 'Quedaron archivos temporales de caché.';
}

if ($fallos) {
    fwrite(STDERR, implode("\n", $fallos) . "\n");
    exit(1);
}

echo "Configuración de vigencias y escritura segura correctas.\n";
