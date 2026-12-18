<?php
// Configuración para la API de Indicadores del INEGI
$inegiToken = getenv('INEGI_API_TOKEN');
$secretos = is_file(__DIR__ . '/secretos.php') ? require __DIR__ . '/secretos.php' : [];
$inegiToken = $inegiToken !== false && trim((string) $inegiToken) !== ''
    ? (string) $inegiToken
    : (string) ($secretos['inegi_token'] ?? '');
define('INEGI_API_TOKEN', $inegiToken);

// Verifica las Consultas del INEGI si tu cuenta usa otro catálogo.
define('INEGI_INDICADOR_POBLACION', '1002000001');
define('INEGI_INDICADOR_POBLACION_hombres', '1002000002');
define('INEGI_INDICADOR_POBLACION_mujeres', '1002000003');
define('INEGI_INDICADOR_INDIGENA', '6207019014');  // Población indígena
define('INEGI_INDICADOR_LGBTQ', '6207133067');  // Población LGBTQ+
define('INEGI_INDICADOR_POBLACION_JOVEN', '1002000070,1002000073');  // Población de 20 a 29 años
define('INEGI_INDICADOR_POBLACION_ADULTA', '1002000007');  // Población adulta
// Clave de entidad federativa de Hidalgo 
define('INEGI_ESTADO', '13');


// Configuración para la API de Indicadores del IEEH
$ieehToken = getenv('IEEH_API_TOKEN');
$ieehToken = $ieehToken !== false && trim((string) $ieehToken) !== ''
    ? (string) $ieehToken
    : (string) ($secretos['ieeh_token'] ?? '');
define('Ieeh_API_TOKEN', $ieehToken);
define('IEEH_API_BASE_URL', 'https://sistemas.ieehidalgo.org.mx/api/v1/distritos-electorales-locales');
define('IEEH_API_MUNICIPIOS_URL', 'https://sistemas.ieehidalgo.org.mx/api/v1/municipios-ieeh');

// Vigencias de caché compartidas por los módulos de datos.
define('CACHE_TTL_INDICADORES', 30 * 24 * 60 * 60);
define('CACHE_TTL_INDICADORES_SIN_DATO', 30 * 60);
define('CACHE_TTL_CATALOGO_MUNICIPIOS', 7 * 24 * 60 * 60);
define('CACHE_TTL_CATALOGOS_IEEH', 7 * 24 * 60 * 60);
define('CACHE_TTL_CATALOGO_API', 7 * 24 * 60 * 60);

?>



 