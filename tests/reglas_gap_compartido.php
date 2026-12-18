<?php

$_SERVER['REQUEST_METHOD'] = 'GET';
require_once __DIR__ . '/../comprobar.php';

$casos = [
    'Ixmiquilpan' => false,
    'Huejutla de Reyes' => false,
    'HUEJUTLA DE REYES' => false,
    'Pachuca de Soto' => true
];

foreach ($casos as $municipio => $noCompartirEsperado) {
    $reglas = construirReglasPostulacion([], [], 100000, $municipio);
    $noCompartirObtenido = $reglas['generales']['no_contabilizar_una_candidatura_en_mas_de_un_gap'];
    if ($noCompartirObtenido !== $noCompartirEsperado) {
        fwrite(STDERR, 'Regla de GAP compartido incorrecta para ' . $municipio . PHP_EOL);
        exit(1);
    }
}

echo count($casos) . " reglas de GAP compartido correctas.\n";
