<?php
require_once __DIR__ . '/cache_helpers.php';
require_once __DIR__ . '/inegi_config.php';

function normalizarNombreMunicipio($nombre) {
    $nombre = strtr(trim((string) $nombre), [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
        'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ü' => 'U', 'Ñ' => 'N'
    ]);
    return preg_replace('/[^A-Z0-9]/', '', strtoupper($nombre));
}

function obtenerMunicipiosInegiHidalgo($forzar = false) {
    static $municipios = null;
    if ($municipios !== null) {
        return $municipios;
    }

    $cacheFile = __DIR__ . '/../cache/municipios_inegi_hidalgo.json';
    $municipiosAnteriores = null;
    if (is_file($cacheFile)) {
        $cache = json_decode((string) file_get_contents($cacheFile), true);
        if (validarMunicipiosInegiHidalgo($cache)) {
            $municipiosAnteriores = $cache;
            if (!$forzar && time() - filemtime($cacheFile) < CACHE_TTL_CATALOGO_MUNICIPIOS) {
                $municipios = $cache;
                return $municipios;
            }
        }
    }

    $contexto = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
    $respuesta = @file_get_contents('https://gaia.inegi.org.mx/wscatgeo/v2/mgem/13', false, $contexto);
    $datos = $respuesta === false ? null : json_decode($respuesta, true);
    $municipiosActualizados = [];
    foreach ($datos['datos'] ?? [] as $municipio) {
        $nombre = trim((string) ($municipio['nomgeo'] ?? ''));
        $clave = (string) ($municipio['cvegeo'] ?? '');
        if ($nombre !== '' && preg_match('/^13\d{3}$/', $clave)) {
            $municipiosActualizados[] = ['clave' => $clave, 'nombre' => $nombre];
        }
    }

    if (!validarMunicipiosInegiHidalgo($municipiosActualizados)) {
        error_log('No fue posible actualizar un catálogo válido de municipios de Hidalgo desde INEGI.');
        $municipios = $municipiosAnteriores ?? [];
        return $municipios;
    }

    $municipios = $municipiosActualizados;
    if (!guardarCacheJson($cacheFile, $municipios)) {
        error_log('No fue posible guardar el catálogo municipal de INEGI en caché.');
    }

    return $municipios;
}

function validarMunicipiosInegiHidalgo($municipios) {
    if (!is_array($municipios) || count($municipios) !== 84) {
        return false;
    }

    $claves = [];
    $nombres = [];
    foreach ($municipios as $municipio) {
        if (!is_array($municipio)
            || !isset($municipio['clave'], $municipio['nombre'])
            || !preg_match('/^13\d{3}$/', (string) $municipio['clave'])
            || trim((string) $municipio['nombre']) === '') {
            return false;
        }

        $clave = (string) $municipio['clave'];
        $nombre = normalizarNombreMunicipio($municipio['nombre']);
        if (isset($claves[$clave]) || $nombre === '' || isset($nombres[$nombre])) {
            return false;
        }

        $claves[$clave] = true;
        $nombres[$nombre] = true;
    }

    return true;
}
