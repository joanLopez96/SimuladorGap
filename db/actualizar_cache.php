<?php
header('Content-Type: application/json; charset=UTF-8');

function responderCache($codigo, $mensaje, $datos = []) {
    http_response_code($codigo);
    echo json_encode(array_merge(['ok' => $codigo >= 200 && $codigo < 300, 'mensaje' => $mensaje], $datos), JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderCache(405, 'Método no permitido.');
}

$clienteLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
$conexionSegura = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
if (!$clienteLocal && !$conexionSegura) {
    responderCache(403, 'La actualización remota requiere una conexión HTTPS.');
}

$usuario = trim($_POST['admin'] ?? '');
$contrasena = $_POST['contrasena'] ?? '';
if ($usuario === '' || $contrasena === '') {
    responderCache(422, 'Escribe el usuario y la contraseña de administrador.');
}

require_once __DIR__ . '/conn.php';
$consulta = mysqli_prepare($db_connection, 'SELECT contrasena FROM admin WHERE admin = ? LIMIT 1');
if ($consulta === false) {
    responderCache(500, 'No se pudo verificar la cuenta de administrador.');
}
mysqli_stmt_bind_param($consulta, 's', $usuario);
mysqli_stmt_execute($consulta);
mysqli_stmt_bind_result($consulta, $contrasenaGuardada);
$adminEncontrado = mysqli_stmt_fetch($consulta);
mysqli_stmt_close($consulta);

$infoContrasena = $adminEncontrado ? password_get_info($contrasenaGuardada) : [];
$esHash = ($infoContrasena['algoName'] ?? 'unknown') !== 'unknown';
$credencialesValidas = $adminEncontrado && (
    $esHash ? password_verify($contrasena, $contrasenaGuardada) : hash_equals($contrasenaGuardada, $contrasena)
);
if (!$credencialesValidas) {
    responderCache(401, 'Usuario o contraseña incorrectos.');
}

set_time_limit(600);
require_once __DIR__ . '/../comprobar.php';
require_once __DIR__ . '/cache_status.php';

$modo = $_POST['modo'] ?? 'catalogos';
$errores = [];

if ($modo === 'resumen') {
    require_once __DIR__ . '/cache_status.php';
    $resumen = resumirCache(__DIR__ . '/../cache');
    responderCache(200, 'Resumen del caché obtenido.', ['resumen' => $resumen]);
}

$forzarCatalogos = in_array($modo, ['catalogos', 'todos'], true);
obtenerMunicipiosInegiHidalgo($forzarCatalogos);
obtenerCatalogoDistritosIeeh($forzarCatalogos);
obtenerCatalogoMunicipiosIeeh($forzarCatalogos);

if ($modo === 'todos') {
    $estadoCache = null;
    obtenerIndicadorInegi(INEGI_INDICADOR_POBLACION, INEGI_ESTADO, false, $estadoCache, true);
    if (in_array($estadoCache, ['error', 'sin_dato', 'no_guardado'], true)) {
        $errores[] = 'Población estatal';
    }

    $municipios = obtenerMunicipiosInegiHidalgo();
    $indicadores = [
        INEGI_INDICADOR_POBLACION,
        INEGI_INDICADOR_POBLACION_hombres,
        INEGI_INDICADOR_POBLACION_mujeres,
        INEGI_INDICADOR_INDIGENA,
        INEGI_INDICADOR_POBLACION_ADULTA,
        INEGI_INDICADOR_POBLACION_JOVEN
    ];
    foreach ($municipios as $municipio) {
        foreach ($indicadores as $indicador) {
            $estadoCache = null;
            obtenerIndicadorInegi($indicador, $municipio['clave'], false, $estadoCache, true);
            if (in_array($estadoCache, ['error', 'sin_dato', 'no_guardado'], true)) {
                $errores[] = $municipio['clave'] . ':' . $indicador;
            }
        }
    }
}

$resumen = resumirCache(__DIR__ . '/../cache');
responderCache(200, empty($errores) ? 'Caché actualizado correctamente.' : 'Caché actualizado con algunas advertencias.', [
    'resumen' => $resumen,
    'errores' => array_values(array_unique($errores))
]);
