<?php
header('Content-Type: application/json; charset=UTF-8');

function responder($codigo, $ok, $mensaje)
{
    http_response_code($codigo);
    echo json_encode(['ok' => $ok, 'mensaje' => $mensaje], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(405, false, 'Método no permitido.');
}

$clienteLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
$conexionSegura = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
if (!$clienteLocal && !$conexionSegura) {
    responder(403, false, 'La configuración remota requiere una conexión HTTPS.');
}

$usuario = trim($_POST['admin'] ?? '');
$contrasena = $_POST['contrasena'] ?? '';
if ($usuario === '' || $contrasena === '') {
    responder(422, false, 'Escribe el usuario y la contraseña de administrador.');
}

require_once __DIR__ . '/conn.php';
$consulta = mysqli_prepare($db_connection, 'SELECT contrasena FROM admin WHERE admin = ? LIMIT 1');
if ($consulta === false) {
    error_log('No se pudo preparar la consulta de autenticación de administrador: ' . mysqli_error($db_connection));
    responder(500, false, 'No se pudo verificar la cuenta de administrador.');
}

mysqli_stmt_bind_param($consulta, 's', $usuario);
if (!mysqli_stmt_execute($consulta)) {
    error_log('No se pudo ejecutar la consulta de autenticación de administrador: ' . mysqli_stmt_error($consulta));
    mysqli_stmt_close($consulta);
    responder(500, false, 'No se pudo verificar la cuenta de administrador.');
}

mysqli_stmt_bind_result($consulta, $contrasenaGuardada);
$adminEncontrado = mysqli_stmt_fetch($consulta);
mysqli_stmt_close($consulta);

$infoContrasena = $adminEncontrado ? password_get_info($contrasenaGuardada) : [];
$esHash = ($infoContrasena['algoName'] ?? 'unknown') !== 'unknown';
$credencialesValidas = $adminEncontrado && (
    $esHash
        ? password_verify($contrasena, $contrasenaGuardada)
        : hash_equals($contrasenaGuardada, $contrasena)
);
if (!$credencialesValidas) {
    responder(401, false, 'Usuario o contraseña incorrectos.');
}

if (!$esHash) {
    $nuevoHash = password_hash($contrasena, PASSWORD_DEFAULT);
    if ($nuevoHash === false) {
        error_log('No se pudo generar un hash para la contraseña de administrador.');
        responder(500, false, 'No se pudo proteger la contraseña de administrador.');
    }

    $actualizarContrasena = mysqli_prepare($db_connection, 'UPDATE admin SET contrasena = ? WHERE admin = ? AND contrasena = ?');
    if ($actualizarContrasena === false) {
        error_log('No se pudo preparar la actualización de la contraseña de administrador: ' . mysqli_error($db_connection));
        responder(500, false, 'No se pudo proteger la contraseña de administrador.');
    }
    mysqli_stmt_bind_param($actualizarContrasena, 'sss', $nuevoHash, $usuario, $contrasenaGuardada);
    if (!mysqli_stmt_execute($actualizarContrasena) || mysqli_stmt_affected_rows($actualizarContrasena) !== 1) {
        error_log('No se pudo actualizar la contraseña de administrador: ' . mysqli_stmt_error($actualizarContrasena));
        mysqli_stmt_close($actualizarContrasena);
        responder(500, false, 'No se pudo proteger la contraseña de administrador.');
    }
    mysqli_stmt_close($actualizarContrasena);
}

if (($_POST['accion'] ?? '') === 'verificar') {
    responder(200, true, 'Acceso verificado. Ya puedes usar las secciones de token y API.');
}

$token = strtolower(trim($_POST['token'] ?? ''));
if ($token === '') {
    responder(422, false, 'Escribe el token de INEGI.');
}
if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $token)) {
    responder(422, false, 'Formato de token inválido. Debe verse así: xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx.');
}

// Comprueba con la API que el token devuelve datos antes de guardarlo.
require_once __DIR__ . '/inegi_config.php';
$url = sprintf(
    'https://www.inegi.org.mx/app/api/indicadores/desarrolladores/jsonxml/INDICATOR/%s/es/%s/false/BISE/2.0/%s?type=json',
    INEGI_INDICADOR_POBLACION,
    INEGI_ESTADO,
    $token
);
$contexto = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
$respuesta = @file_get_contents($url, false, $contexto);
if ($respuesta === false) {
    responder(502, false, 'No se pudo contactar a INEGI para validar el token. Intenta de nuevo.');
}
$datos = json_decode($respuesta, true);
$valor = $datos['Series'][0]['OBSERVATIONS'][0]['OBS_VALUE'] ?? null;
if (!is_array($datos) || !is_numeric($valor)) {
    responder(422, false, 'INEGI no devolvió datos con este token. Verifica que sea correcto.');
}

$archivo = __DIR__ . '/secretos.php';
$secretos = is_file($archivo) ? require $archivo : [];
if (!is_array($secretos)) {
    $secretos = [];
}
$secretos['inegi_token'] = $token;

$contenido = "<?php\n\nreturn " . var_export($secretos, true) . ";\n";
$temporal = tempnam(__DIR__, '.secretos-');
if ($temporal === false
    || @file_put_contents($temporal, $contenido, LOCK_EX) === false
    || !@rename($temporal, $archivo)) {
    if ($temporal !== false) {
        @unlink($temporal);
    }
    responder(500, false, 'No se pudo guardar el token.');
}

responder(200, true, 'Token actualizado correctamente.');
