<?php

require_once __DIR__ . '/../db/inegi_config.php';
require_once __DIR__ . '/../db/cache_status.php';

$directorio = sys_get_temp_dir() . '/simuladorgap_cache_' . uniqid();
if (!mkdir($directorio, 0755, true)) {
    fwrite(STDERR, "No se pudo crear el directorio temporal de prueba.\n");
    exit(1);
}

$vigente = $directorio . '/inegi_1002000001_13001.json';
$obsoleto = $directorio . '/municipios_inegi_hidalgo.json';
file_put_contents($vigente, json_encode(['valor' => 100]));
file_put_contents($obsoleto, json_encode([['clave' => '13001', 'nombre' => 'Prueba']]));
touch($obsoleto, time() - CACHE_TTL_CATALOGO_MUNICIPIOS - 60);

$resumen = resumirCache($directorio);
if ($resumen['archivos'] !== 2 || $resumen['vigentes'] !== 1 || $resumen['obsoletos'] !== 1) {
    fwrite(STDERR, 'El resumen no contó correctamente los archivos vigentes y obsoletos.' . "\n");
    exit(1);
}
if ($resumen['ultima_actualizacion'] === null) {
    fwrite(STDERR, 'El resumen no registró la última actualización.' . "\n");
    exit(1);
}

@unlink($vigente);
@unlink($obsoleto);
@rmdir($directorio);

echo "Resumen de caché correcto.\n";
