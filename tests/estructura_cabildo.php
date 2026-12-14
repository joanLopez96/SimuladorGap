<?php

// Integración del cabildo conforme a la AI 134/2026 (SCJN): se invalidó la
// fracción I del art. 16 del Código Electoral de Hidalgo y la porción
// "20,000 y" de la fracción II. Hasta 50,000 habitantes: 5 MR + 4 RP.

$_SERVER['REQUEST_METHOD'] = 'GET';
require_once __DIR__ . '/../comprobar.php';

$casos = [
    // población => [regidoresMR, regidoresRP, total, fórmulas de discapacidad]
    2593   => [5, 4, 11, 1], // Eloxochitlán, el municipio más pequeño
    19999  => [5, 4, 11, 1], // antes de la sentencia: 4 MR + 3 RP = 9
    20000  => [5, 4, 11, 1],
    50000  => [5, 4, 11, 1], // "hasta 50,000" es inclusivo
    50001  => [8, 7, 17, 2],
    314331 => [8, 7, 17, 2], // Pachuca de Soto
];

$errores = 0;
foreach ($casos as $poblacion => [$mr, $rp, $total, $discapacidad]) {
    $cabildo = determinarEstructuraCabildo($poblacion);
    $obtenido = [
        $cabildo['regidoresMR'] ?? null,
        $cabildo['regidoresRP'] ?? null,
        $cabildo['total'] ?? null,
        determinarAccionesAfirmativas($poblacion)['personas_discapacidad'] ?? null,
    ];
    if ($obtenido !== [$mr, $rp, $total, $discapacidad]
        || ($cabildo['presidente'] ?? null) !== 1
        || ($cabildo['sindicos'] ?? null) !== 1) {
        fwrite(STDERR, 'Integración incorrecta para ' . $poblacion . ' habitantes: '
            . json_encode($cabildo, JSON_UNESCAPED_UNICODE) . PHP_EOL);
        $errores++;
    }
}

if (determinarEstructuraCabildo(null) !== null) {
    fwrite(STDERR, "Sin población no debe calcularse una integración.\n");
    $errores++;
}

if ($errores > 0) {
    exit(1);
}

echo count($casos) . " integraciones de cabildo correctas.\n";
