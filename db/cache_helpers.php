<?php

function guardarCacheJson($ruta, $datos) {
    $directorio = dirname($ruta);
    if (!is_dir($directorio)) {
        if (!mkdir($directorio, 0755, true) && !is_dir($directorio)) {
            return false;
        }
    }

    $json = json_encode($datos, JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return false;
    }

    $temporal = tempnam($directorio, '.cache-');
    if ($temporal === false) {
        return false;
    }

    $escrito = @file_put_contents($temporal, $json, LOCK_EX);
    if ($escrito === false) {
        @unlink($temporal);
        return false;
    }
    if (is_file($ruta) && !@rename($temporal, $ruta)) {
        if (!@unlink($ruta) || !@rename($temporal, $ruta)) {
            @unlink($temporal);
            return false;
        }
    } elseif (!is_file($ruta) && !@rename($temporal, $ruta)) {
        @unlink($temporal);
        return false;
    }

    clearstatcache(true, $ruta);
    return true;
}
