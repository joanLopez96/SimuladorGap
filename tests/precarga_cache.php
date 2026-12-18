<?php

$comprobar = (string) file_get_contents(__DIR__ . '/../comprobar.php');
$index = (string) file_get_contents(__DIR__ . '/../index.php');

$fallos = [];
foreach ([
    'INEGI_INDICADOR_POBLACION',
    'INEGI_INDICADOR_POBLACION_hombres',
    'INEGI_INDICADOR_POBLACION_mujeres',
    'INEGI_INDICADOR_INDIGENA',
    'INEGI_INDICADOR_POBLACION_ADULTA',
    'INEGI_INDICADOR_POBLACION_JOVEN'
] as $indicador) {
    if (strpos($comprobar, $indicador) === false) {
        $fallos[] = 'Falta el indicador en la precarga: ' . $indicador;
    }
}

if (strpos($comprobar, 'estado_precarga_cache') === false) {
    $fallos[] = 'No existe el estado único de precarga.';
}
if (strpos($index, 'estado_precarga_cache') === false
    || strpos($index, 'precargarCacheMunicipal(0)') === false) {
    $fallos[] = 'El navegador no consulta el estado antes de iniciar la precarga.';
}

if ($fallos) {
    fwrite(STDERR, implode("\n", $fallos) . "\n");
    exit(1);
}

echo "Precarga completa y estado previo correctos.\n";
