<?php

function resumirCache($directorio) {
    $resumen = [
        'archivos' => 0,
        'vigentes' => 0,
        'obsoletos' => 0,
        'ultima_actualizacion' => null
    ];

    foreach (glob(rtrim($directorio, '/\\') . '/*.json') ?: [] as $archivo) {
        $nombre = basename($archivo);
        $mtime = @filemtime($archivo);
        if ($mtime === false) {
            continue;
        }

        $resumen['archivos']++;
        $fecha = date('c', $mtime);
        if ($resumen['ultima_actualizacion'] === null || $mtime > strtotime($resumen['ultima_actualizacion'])) {
            $resumen['ultima_actualizacion'] = $fecha;
        }

        $ttl = CACHE_TTL_INDICADORES;
        if (strpos($nombre, 'ieeh_') === 0
            || strpos($nombre, 'municipios_inegi') === 0
            || strpos($nombre, 'catalogo_municipios_api') === 0) {
            $ttl = CACHE_TTL_CATALOGO_MUNICIPIOS;
        }

        if (strpos($nombre, 'inegi_') === 0) {
            $contenido = json_decode((string) @file_get_contents($archivo), true);
            if (is_array($contenido) && array_key_exists('valor', $contenido) && $contenido['valor'] === null) {
                $ttl = CACHE_TTL_INDICADORES_SIN_DATO;
            }
        }

        if (time() - $mtime < $ttl) {
            $resumen['vigentes']++;
        } else {
            $resumen['obsoletos']++;
        }
    }

    return $resumen;
}
