<?php
// Configuración para la API de Indicadores del INEGI
define('INEGI_API_TOKEN', 'ff99c513-a7dc-a1e2-0fff-ade1a13d9527');
//9cc747db-8f77-7e30-1c78-91484a93ee39
//ff99c513-a7dc-a1e2-0fff-ade1a13d9527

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
define('Ieeh_API_TOKEN', 'ieeh_12429cbd_1b6d761184484536b8a0133f681ae38376b49e2f9a42bc73');
define('IEEH_API_BASE_URL', 'https://sistemas.ieehidalgo.org.mx/api/v1/distritos-electorales-locales');
define('IEEH_API_MUNICIPIOS_URL', 'https://sistemas.ieehidalgo.org.mx/api/v1/municipios-ieeh');

// Vigencias de caché compartidas por los módulos de datos.
define('CACHE_TTL_INDICADORES', 30 * 24 * 60 * 60);
define('CACHE_TTL_INDICADORES_SIN_DATO', 30 * 60);
define('CACHE_TTL_CATALOGO_MUNICIPIOS', 7 * 24 * 60 * 60);
define('CACHE_TTL_CATALOGOS_IEEH', 7 * 24 * 60 * 60);
define('CACHE_TTL_CATALOGO_API', 7 * 24 * 60 * 60);

?>



 