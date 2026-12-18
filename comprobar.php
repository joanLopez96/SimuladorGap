<?php
    require_once __DIR__ . "/db/inegi_config.php";
    require_once __DIR__ . "/db/cache_helpers.php";
    require_once __DIR__ . "/db/municipios_inegi.php";

    function cacheIndicadorVigente($indicador, $areaCode, $todosLosAmbitos = false) {
        $indicadores = array_values(array_filter(array_map('trim', explode(',', (string) $indicador))));
        if (empty($indicadores)) {
            return false;
        }
        $cacheIndicator = count($indicadores) > 1
            ? implode('_', $indicadores) . '_sum'
            : $indicadores[0];
        $cacheSuffix = $todosLosAmbitos ? '_all' : '';
        $cacheFile = __DIR__ . '/cache/inegi_' . $cacheIndicator . '_' . $areaCode . $cacheSuffix . '.json';
        if (!is_file($cacheFile)) {
            return false;
        }
        $cached = json_decode((string) file_get_contents($cacheFile), true);
        if (!is_array($cached) || !array_key_exists('valor', $cached) || $cached['valor'] === null) {
            $ttl = CACHE_TTL_INDICADORES_SIN_DATO;
        } else {
            $ttl = CACHE_TTL_INDICADORES;
        }
        return time() - filemtime($cacheFile) < $ttl;
    }

    function verificarPreCargaCompleta() {
        $catalogoMunicipios = obtenerMunicipiosInegiHidalgo();
        if (count($catalogoMunicipios) !== 84) {
            return false;
        }
        $catalogos = [
            __DIR__ . '/cache/municipios_inegi_hidalgo.json' => CACHE_TTL_CATALOGO_MUNICIPIOS,
            __DIR__ . '/cache/ieeh_distritos.json' => CACHE_TTL_CATALOGOS_IEEH,
            __DIR__ . '/cache/ieeh_municipios.json' => CACHE_TTL_CATALOGOS_IEEH
        ];
        foreach ($catalogos as $archivo => $ttl) {
            if (!is_file($archivo) || time() - filemtime($archivo) >= $ttl) {
                return false;
            }
        }
        $indicadores = [
            INEGI_INDICADOR_POBLACION,
            INEGI_INDICADOR_POBLACION_hombres,
            INEGI_INDICADOR_POBLACION_mujeres,
            INEGI_INDICADOR_INDIGENA,
            INEGI_INDICADOR_POBLACION_ADULTA,
            INEGI_INDICADOR_POBLACION_JOVEN
        ];
        if (!cacheIndicadorVigente(INEGI_INDICADOR_POBLACION, INEGI_ESTADO)) {
            return false;
        }
        foreach ($catalogoMunicipios as $municipio) {
            foreach ($indicadores as $indicador) {
                if (!cacheIndicadorVigente($indicador, $municipio['clave'])) {
                    return false;
                }
            }
        }
        return true;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST'
        && ($_POST['consulta'] ?? '') === 'estado_precarga_cache') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['todo_vigente' => verificarPreCargaCompleta()], JSON_UNESCAPED_UNICODE);
        exit;
    }

    obtenerCatalogoDistritosIeeh();
    obtenerCatalogoMunicipiosIeeh();

    if ($_SERVER['REQUEST_METHOD'] === 'POST'
        && ($_POST['consulta'] ?? '') === 'precargar_cache_municipal') {
        header('Content-Type: application/json; charset=utf-8');
        $inicio = filter_var($_POST['inicio'] ?? 0, FILTER_VALIDATE_INT);
        if ($inicio === false || $inicio < 0 || $inicio > 84) {
            http_response_code(400);
            echo json_encode(['error' => 'El inicio de precarga no es válido.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $catalogoMunicipios = obtenerMunicipiosInegiHidalgo();
        if (count($catalogoMunicipios) !== 84) {
            http_response_code(502);
            echo json_encode(['error' => 'No fue posible obtener el catálogo municipal para precargar el caché.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Solo es error real cuando no hay ningún dato (ni de INEGI ni de caché anterior).
        // 'obsoleto' (se usa el caché previo) y 'no_guardado' (sin permiso de escritura) se reportan como advertencia.
        $advertencias = [];
        $estadoCache = null;
        obtenerIndicadorInegi(INEGI_INDICADOR_POBLACION, INEGI_ESTADO, false, $estadoCache);
        if ($estadoCache === 'error') {
            http_response_code(502);
            echo json_encode(['error' => 'No fue posible obtener la población estatal de INEGI y no hay caché disponible.'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        if (in_array($estadoCache, ['obsoleto', 'no_guardado'], true)) {
            $advertencias[] = INEGI_ESTADO . ': ' . $estadoCache;
        }

        $tamanoLote = 3;
        $municipiosLote = array_slice($catalogoMunicipios, $inicio, $tamanoLote);
        $indicadores = [
            INEGI_INDICADOR_POBLACION,
            INEGI_INDICADOR_POBLACION_hombres,
            INEGI_INDICADOR_POBLACION_mujeres,
            INEGI_INDICADOR_INDIGENA,
            INEGI_INDICADOR_POBLACION_ADULTA,
            INEGI_INDICADOR_POBLACION_JOVEN
        ];
        foreach ($municipiosLote as $municipio) {
            foreach ($indicadores as $indicador) {
                $estadoCache = null;
                obtenerIndicadorInegi($indicador, $municipio['clave'], false, $estadoCache);
                if (in_array($estadoCache, ['obsoleto', 'error', 'no_guardado', 'sin_dato'], true)) {
                    $advertencias[] = $municipio['clave'] . ':' . $indicador . ':' . $estadoCache;
                }
            }
        }

        $siguiente = $inicio + count($municipiosLote);
        $respuesta = [
            'completo' => $siguiente >= count($catalogoMunicipios),
            'siguiente' => $siguiente
        ];
        if (!empty($advertencias)) {
            error_log('Precarga INEGI con advertencias: ' . implode(', ', $advertencias));
            $respuesta['advertencias'] = $advertencias;
        }
        echo json_encode($respuesta, JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['consulta']) && $_POST['consulta'] === 'municipios_indigenas') {
        header('Content-Type: application/json; charset=utf-8');
        $catalogoMunicipios = obtenerMunicipiosInegiHidalgo();
        if (count($catalogoMunicipios) !== 84) {
            http_response_code(502);
            echo json_encode(['error' => 'No fue posible obtener el catálogo municipal de INEGI.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $municipios = [];
        $clasificacionesIndigenas = obtenerClasificacionesIndigenasMunicipales();
        foreach ($catalogoMunicipios as $municipio) {
            $claveGeoestadistica = $municipio['clave'];
            $nombreMunicipio = $municipio['nombre'];
            $categoriaIndigena = $clasificacionesIndigenas[normalizarNombreMunicipio($nombreMunicipio)] ?? null;
            $poblacionTotal = obtenerIndicadorInegi(INEGI_INDICADOR_POBLACION, $claveGeoestadistica);
            $poblacionIndigena = obtenerIndicadorInegi(INEGI_INDICADOR_INDIGENA, $claveGeoestadistica);
            // Adulto mayor: consulta y agrega la población del indicador INEGI al resultado municipal.
            $poblacionAdultaMayor = obtenerIndicadorInegi(INEGI_INDICADOR_POBLACION_ADULTA, $claveGeoestadistica);
            $cabildo = determinarEstructuraCabildo($poblacionTotal);
            $requisitoDiversidad = calcularRequisitoDiversidadSexualMunicipal($poblacionTotal);
            $requisitoIndigena = calcularRequisitoIndigenaMunicipal($nombreMunicipio);

            $municipios[] = [
                'id' => $claveGeoestadistica,
                'clave_geoestadistica' => $claveGeoestadistica,
                'nombre' => $nombreMunicipio,
                'categoria_indigena_oficial' => $categoriaIndigena,
                'tipo' => determinarTipoMunicipio($categoriaIndigena),
                'poblacion_total' => $poblacionTotal,
                'poblacion_indigena' => $categoriaIndigena === 'Sin representación indígena' ? null : $poblacionIndigena,
                'poblacion_adulta_mayor' => $poblacionAdultaMayor,
                'requisitos_municipales' => construirReglasPostulacion(
                    $requisitoIndigena,
                    $requisitoDiversidad,
                    $poblacionTotal,
                    $nombreMunicipio
                )['ayuntamientos']
            ];
        }

        echo json_encode([
            'criterio' => 'Cuotas indígenas tomadas del catálogo municipal registrado.',
            'municipios' => $municipios
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST'
        && in_array(($_POST['consulta'] ?? ''), ['porcentajes_distritales', 'bloques_competitividad'], true)) {
        require_once __DIR__ . "/db/conn.php";
        header('Content-Type: application/json; charset=utf-8');
        $fuentes = [
            'competitividad' => [
                'tabla' => 'competitividad',
                'partidos' => [
                    'PAN' => 'pan',
                    'PRI' => 'pri',
                    'PVEM' => 'pvem',
                    'PT' => 'pt',
                    'MC' => 'mc',
                    'MORENA' => 'morena',
                    'PANALH' => 'panalh',
                    'PRDH' => 'prdh'
                ]
            ],
            'rentabilidad' => [
                'tabla' => 'rentabilidad',
                'partidos' => [
                    'PAN' => 'pan',
                    'PRI' => 'pri',
                    'PVEM' => 'pvem',
                    'PT' => 'pt',
                    'MC' => 'mc',
                    'MORENA' => 'morena',
                    'PANALH' => 'panalh',
                    'PRDH' => 'prdh'
                ]
            ]
        ];
        $tipo = strtolower(trim((string) ($_POST['tipo'] ?? '')));
        $partido = strtoupper(trim((string) ($_POST['partido'] ?? '')));
        if (($_POST['consulta'] ?? '') !== 'bloques_competitividad'
            && (!isset($fuentes[$tipo]) || !isset($fuentes[$tipo]['partidos'][$partido]))) {
            http_response_code(400);
            echo json_encode(['error' => 'Selecciona una tabla y un partido válidos.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['consulta'] ?? '') === 'bloques_competitividad') {
            header('Content-Type: application/json; charset=utf-8');
            $ambito = strtolower(trim((string) ($_POST['ambito'] ?? 'distrito')));
            $indicador = strtolower(trim((string) ($_POST['indicador'] ?? 'competitividad')));
            $partido = strtoupper(trim((string) ($_POST['partido'] ?? 'MORENA')));
            $partidos = [
                'PAN' => 'pan',
                'PRI' => 'pri',
                'PVEM' => 'pvem',
                'PT' => 'pt',
                'MC' => 'mc',
                'MORENA' => 'morena',
                'PANALH' => 'panalh',
                'PRDH' => 'prdh'
            ];
            $tablas = [
                'municipio' => [
                    'competitividad' => 'competitividad_municipio',
                    'rentabilidad' => 'rentabilidad_municipio'
                ],
                'distrito' => [
                    'competitividad' => 'competitividad',
                    'rentabilidad' => 'rentabilidad'
                ]
            ];
            if (!isset($tablas[$ambito][$indicador], $partidos[$partido])) {
                http_response_code(400);
                echo json_encode(['error' => 'Selecciona un ámbito, indicador y partido válidos.'], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $catalogo = $ambito === 'municipio'
                ? obtenerCatalogoMunicipiosIeeh()
                : obtenerCatalogoDistritosIeeh();
            if ($catalogo === null) {
                http_response_code(502);
                echo json_encode(['error' => 'No fue posible obtener el catálogo geográfico del IEEH.'], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $tabla = $tablas[$ambito][$indicador];
            $columna = $partidos[$partido];
            $resultado = mysqli_query(
                $db_connection,
                "SELECT id, `$columna` AS porcentaje FROM `$tabla` ORDER BY id"
            );
            if (!$resultado) {
                error_log('No fue posible consultar los indicadores de ' . $ambito . ': ' . mysqli_error($db_connection));
                http_response_code(500);
                echo json_encode(['error' => 'No fue posible consultar los indicadores seleccionados.'], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $registros = [];
            while ($fila = mysqli_fetch_assoc($resultado)) {
                $id = filter_var($fila['id'] ?? null, FILTER_VALIDATE_INT);
                if ($id === false || !isset($catalogo[$id])) {
                    http_response_code(500);
                    echo json_encode(['error' => 'Los registros no tienen una correspondencia válida con el catálogo del IEEH.'], JSON_UNESCAPED_UNICODE);
                    exit;
                }
                $porcentaje = $fila['porcentaje'] === null ? null : (float) $fila['porcentaje'];
                if ($ambito === 'municipio' && $porcentaje === 0.0) {
                    $porcentaje = null;
                }
                $registros[] = [
                    'id' => $id,
                    'clave' => $catalogo[$id]['clave'],
                    'nombre' => $catalogo[$id]['nombre'],
                    'porcentaje' => $porcentaje
                ];
            }

            $esperados = $ambito === 'municipio' ? 84 : 18;
            if (count($registros) !== $esperados) {
                http_response_code(500);
                echo json_encode(['error' => 'No se encontraron los ' . $esperados . ' registros esperados.'], JSON_UNESCAPED_UNICODE);
                exit;
            }

            echo json_encode([
                'ambito' => $ambito,
                'indicador' => $indicador,
                'partido' => $partido,
                'registros' => $registros
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $resultadoDistrital = obtenerPorcentajesDistritales(
            $db_connection,
            $fuentes[$tipo]['tabla'],
            $fuentes[$tipo]['partidos'][$partido]
        );
        if (isset($resultadoDistrital['error'])) {
            http_response_code($resultadoDistrital['status']);
            echo json_encode(['error' => $resultadoDistrital['error']], JSON_UNESCAPED_UNICODE);
            exit;
        }

        echo json_encode([
            'tipo' => $tipo,
            'partido' => $partido,
            'distritos' => $resultadoDistrital['distritos']
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Arma la ficha de un municipio (planilla, acciones afirmativas y población).
     * Devuelve el arreglo de la ficha o ['codigo' => int, 'error' => string] si falla.
     */
    function construirFichaMunicipal($claveGeoestadistica) {
        if (!preg_match('/^13\d{3}$/', $claveGeoestadistica)) {
            return ['codigo' => 400, 'error' => 'La clave geoestadística del municipio no es válida.'];
        }

        $catalogoMunicipios = obtenerMunicipiosInegiHidalgo();
        if (count($catalogoMunicipios) !== 84) {
            return ['codigo' => 502, 'error' => 'No fue posible obtener el catálogo municipal de INEGI.'];
        }

        $municipioSeleccionado = null;
        foreach ($catalogoMunicipios as $municipioCatalogo) {
            if ($municipioCatalogo['clave'] === $claveGeoestadistica) {
                $municipioSeleccionado = $municipioCatalogo;
                break;
            }
        }
        if ($municipioSeleccionado === null) {
            return ['codigo' => 404, 'error' => 'El municipio no pertenece al catálogo de Hidalgo de INEGI.'];
        }

        $nombreMunicipio = $municipioSeleccionado['nombre'];
        $poblacion_estado = obtenerIndicadorInegi(INEGI_INDICADOR_POBLACION, INEGI_ESTADO);
        $poblacion_municipio = obtenerIndicadorInegi(INEGI_INDICADOR_POBLACION, $claveGeoestadistica);
        $poblacion_indigena = obtenerIndicadorInegi(INEGI_INDICADOR_INDIGENA, $claveGeoestadistica);
        $poblacion_adulta_mayor = obtenerIndicadorInegi(INEGI_INDICADOR_POBLACION_ADULTA, $claveGeoestadistica);
        $poblacion_hombres = obtenerIndicadorInegi(INEGI_INDICADOR_POBLACION_hombres, $claveGeoestadistica);
        $poblacion_mujeres = obtenerIndicadorInegi(INEGI_INDICADOR_POBLACION_mujeres, $claveGeoestadistica);

        $cabildo = determinarEstructuraCabildo($poblacion_municipio);
        $acciones_afirmativas = determinarAccionesAfirmativas($poblacion_municipio);
        $totalPlanilla = calcularTotalPlanilla($cabildo);
        $categoriaIndigena = obtenerClasificacionesIndigenasMunicipales()[
            normalizarNombreMunicipio($nombreMunicipio)
        ] ?? null;
        $requisitoIndigena = calcularRequisitoIndigenaMunicipal($nombreMunicipio);
        $requisitoDiversidad = calcularRequisitoDiversidadSexualMunicipal($poblacion_municipio);
        $row = [
            'idmunicipio' => $claveGeoestadistica,
            'clave_geoestadistica' => $claveGeoestadistica,
            'nombre' => $nombreMunicipio,
            'poblacion' => $poblacion_municipio,
            'poblacion_estado' => $poblacion_estado,
            'poblacion_municipio' => $poblacion_municipio,
            'poblacion_indigena' => $categoriaIndigena === 'Sin representación indígena' ? null : $poblacion_indigena,
            'poblacion_adulta_mayor' => $poblacion_adulta_mayor,
            'poblacion_hombres' => $poblacion_hombres,
            'poblacion_mujeres' => $poblacion_mujeres,
            'categoria_indigena_oficial' => $categoriaIndigena,
            'tipo' => determinarTipoMunicipio($categoriaIndigena)
        ];

        $row['presidente'] = $cabildo['presidente'] ?? null;
        $row['sindicos'] = $cabildo['sindicos'] ?? null;
        $row['regidores'] = isset($cabildo['regidoresMR'], $cabildo['regidoresRP'])
            ? $cabildo['regidoresMR'] + $cabildo['regidoresRP']
            : null;
        $row['totalPlanilla'] = $totalPlanilla;
        $row['cabildo'] = $cabildo;
        $row['personas_discapacidad'] = $acciones_afirmativas['personas_discapacidad'] ?? null;
        $row['personas_jovenes'] = 1;
        $row['diversidad_sexual'] = $requisitoDiversidad['obligatoria'] === true
            ? 'Disponible_Estatal'
            : ($requisitoDiversidad['obligatoria'] === false ? 'Sin_Obligacion' : 'Pendiente');
        $row['diversidad_sexual_ambito'] = 'municipal';
        $row['adscripcion_indigena'] = $requisitoIndigena['estado'];
        $row['reglas_postulacion'] = construirReglasPostulacion(
            $requisitoIndigena,
            $requisitoDiversidad,
            $poblacion_municipio,
            $nombreMunicipio
        );

        return $row;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['municipio'])) {
        $resultadoFicha = construirFichaMunicipal(trim((string) $_POST['municipio']));
        if (isset($resultadoFicha['error'])) {
            http_response_code($resultadoFicha['codigo']);
            echo json_encode(['error' => $resultadoFicha['error']], JSON_UNESCAPED_UNICODE);
            exit;
        }

        echo json_encode($resultadoFicha, JSON_UNESCAPED_UNICODE);

        exit;
    }

    function obtenerPorcentajesDistritales($db_connection, $tabla, $columna) {
        $catalogoDistritos = obtenerCatalogoDistritosIeeh();
        if ($catalogoDistritos === null) {
            return ['status' => 502, 'error' => 'No fue posible obtener el catálogo de distritos del IEEH.'];
        }

        $consulta = "SELECT id, `$columna` AS porcentaje FROM `$tabla` ORDER BY id";
        $resultado = mysqli_query($db_connection, $consulta);
        if (!$resultado) {
            error_log('No fue posible consultar la tabla de porcentajes distritales: ' . mysqli_error($db_connection));
            return ['status' => 500, 'error' => 'No fue posible consultar los porcentajes distritales.'];
        }

        $porcentajes = [];
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $id = filter_var($fila['id'] ?? null, FILTER_VALIDATE_INT);
            if ($id === false || $id < 1 || $id > 18 || array_key_exists($id, $porcentajes)) {
                return ['status' => 500, 'error' => 'Los registros de porcentajes no tienen una correspondencia válida con los distritos.'];
            }
            if ($fila['porcentaje'] !== null && !is_numeric($fila['porcentaje'])) {
                return ['status' => 500, 'error' => 'Se encontró un porcentaje distrital inválido.'];
            }
            $porcentajes[$id] = $fila['porcentaje'];
        }

        if (count($porcentajes) !== 18 || count($catalogoDistritos) !== 18) {
            return ['status' => 500, 'error' => 'No se encontraron los 18 registros y distritos esperados.'];
        }

        $distritos = [];
        for ($id = 1; $id <= 18; $id++) {
            if (!array_key_exists($id, $porcentajes) || !isset($catalogoDistritos[$id])) {
                return ['status' => 500, 'error' => 'Falta la correspondencia de un distrito; no se mostrarán datos incompletos.'];
            }
            $distritos[] = [
                'id' => $id,
                'clave' => $catalogoDistritos[$id]['clave'],
                'nombre' => $catalogoDistritos[$id]['nombre'],
                'porcentaje' => $porcentajes[$id]
            ];
        }

        return ['distritos' => $distritos];
    }

    function consultarCatalogoIeehPaginado($urlBase, $nombreCatalogo) {
        if (!function_exists('curl_init')) {
            error_log('La extensión cURL es necesaria para consultar el catálogo de ' . $nombreCatalogo . ' del IEEH.');
            return null;
        }

        $resultados = [];
        $urlActual = $urlBase;
        $visitadas = [];
        $maxPaginas = 20;

        while ($urlActual !== null && $urlActual !== '' && $maxPaginas > 0) {
            $llave = (string) $urlActual;
            if (isset($visitadas[$llave])) {
                break;
            }
            $visitadas[$llave] = true;
            $maxPaginas--;

            $curl = curl_init($urlActual);
            if ($curl === false) {
                error_log('No fue posible inicializar la consulta al catálogo de ' . $nombreCatalogo . ' del IEEH.');
                return null;
            }

            curl_setopt_array($curl, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => ['X-API-Key: ' . Ieeh_API_TOKEN, 'Accept: application/json'],
                CURLOPT_CONNECTTIMEOUT => 8,
                CURLOPT_TIMEOUT => 15,
                CURLOPT_FOLLOWLOCATION => false
            ]);
            if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA')) {
                curl_setopt($curl, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
            }

            $respuesta = curl_exec($curl);
            $estadoHttp = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $errorCurl = curl_error($curl);
            curl_close($curl);

            if ($respuesta === false || $estadoHttp < 200 || $estadoHttp >= 300) {
                error_log('Falló la consulta al catálogo de ' . $nombreCatalogo . ' del IEEH. HTTP ' . $estadoHttp . '; ' . $errorCurl);
                return null;
            }

            $datos = json_decode($respuesta, true);
            if (!is_array($datos)) {
                error_log('La respuesta del catálogo de ' . $nombreCatalogo . ' del IEEH no tiene el formato esperado.');
                return null;
            }

            $pagina = $datos['results'] ?? null;
            if (!is_array($pagina)) {
                error_log('La respuesta del catálogo de ' . $nombreCatalogo . ' del IEEH no incluye una propiedad results válida.');
                return null;
            }

            foreach ($pagina as $registro) {
                $resultados[] = $registro;
            }

            $siguiente = $datos['next'] ?? null;
            if (empty($siguiente)) {
                break;
            }

            if (is_string($siguiente)) {
                if (strpos($siguiente, 'http://') === 0 || strpos($siguiente, 'https://') === 0) {
                    $urlActual = $siguiente;
                } elseif (strpos($siguiente, '?') === 0) {
                    $urlActual = rtrim($urlBase, '/') . $siguiente;
                } elseif (strpos($siguiente, '/') === 0) {
                    $componentes = parse_url($urlBase);
                    $esquema = $componentes['scheme'] ?? 'https';
                    $host = $componentes['host'] ?? '';
                    $urlActual = $esquema . '://' . $host . $siguiente;
                } else {
                    $urlActual = rtrim($urlBase, '/') . '/' . ltrim($siguiente, '/');
                }
            } else {
                $urlActual = null;
            }
        }

        return $resultados;
    }

    function obtenerCatalogoDistritosIeeh($forzar = false) {
        $cacheFile = __DIR__ . '/cache/ieeh_distritos.json';
        $catalogoCache = null;
        if (is_file($cacheFile)) {
            $cache = json_decode((string) file_get_contents($cacheFile), true);
            $catalogoCache = validarCatalogoDistritosIeeh($cache['results'] ?? null);
            if (!$forzar && $catalogoCache !== null && time() - filemtime($cacheFile) < CACHE_TTL_CATALOGOS_IEEH) {
                return $catalogoCache;
            }
        }

        $resultados = consultarCatalogoIeehPaginado(IEEH_API_BASE_URL, 'distritos');
        if ($resultados === null) {
            return $catalogoCache;
        }

        $catalogo = validarCatalogoDistritosIeeh($resultados);
        if ($catalogo === null || count($resultados) !== 18) {
            if ($catalogoCache !== null) {
                return $catalogoCache;
            }
            error_log('La respuesta del catálogo de distritos del IEEH no contiene los 18 registros esperados.');
            return null;
        }

        $payload = ['count' => count($resultados), 'next' => null, 'results' => $resultados];
        $directorio = dirname($cacheFile);
        if (!is_dir($directorio) && !mkdir($directorio, 0755, true) && !is_dir($directorio)) {
            error_log('No fue posible crear el directorio de caché para el catálogo de distritos del IEEH.');
        } elseif (!guardarCacheJson($cacheFile, $payload)) {
            error_log('No fue posible guardar el caché del catálogo de distritos del IEEH.');
        }

        return $catalogo;
    }

    function obtenerCatalogoMunicipiosIeeh($forzar = false) {
        $cacheFile = __DIR__ . '/cache/ieeh_municipios.json';
        $catalogoCache = null;
        if (is_file($cacheFile)) {
            $cache = json_decode((string) file_get_contents($cacheFile), true);
            $catalogoCache = validarCatalogoMunicipiosIeeh($cache['results'] ?? null);
            if (!$forzar && $catalogoCache !== null && time() - filemtime($cacheFile) < CACHE_TTL_CATALOGOS_IEEH) {
                return $catalogoCache;
            }
        }

        $resultados = consultarCatalogoIeehPaginado(rtrim(IEEH_API_MUNICIPIOS_URL, '/') . '/?limit=100', 'municipios');
        if ($resultados === null) {
            return $catalogoCache;
        }

        $catalogo = validarCatalogoMunicipiosIeeh($resultados);
        if ($catalogo === null || count($resultados) !== 84) {
            if ($catalogoCache !== null) {
                return $catalogoCache;
            }
            error_log('La respuesta del catálogo de municipios del IEEH no contiene los 84 registros esperados.');
            return null;
        }

        $payload = ['count' => count($resultados), 'next' => null, 'results' => $resultados];
        $directorio = dirname($cacheFile);
        if (!is_dir($directorio) && !mkdir($directorio, 0755, true) && !is_dir($directorio)) {
            error_log('No fue posible crear el directorio de caché para el catálogo de municipios del IEEH.');
        } elseif (!guardarCacheJson($cacheFile, $payload)) {
            error_log('No fue posible guardar el caché del catálogo de municipios del IEEH.');
        }

        return $catalogo;
    }

    function validarCatalogoMunicipiosIeeh($resultados) {
        if (!is_array($resultados) || count($resultados) !== 84) {
            return null;
        }

        $municipios = [];
        foreach ($resultados as $municipio) {
            if (!is_array($municipio)) {
                return null;
            }
            $clave = trim((string) ($municipio['clave'] ?? ''));
            $nombre = trim((string) ($municipio['nombre'] ?? ''));
            if (!preg_match('/^\d{3}$/D', $clave) || $nombre === '') {
                return null;
            }
            $id = (int) $clave;
            if ($id < 1 || $id > 84 || isset($municipios[$id])) {
                return null;
            }
            $municipios[$id] = [
                'clave' => $clave,
                'nombre' => $nombre
            ];
        }

        return count($municipios) === 84 ? $municipios : null;
    }

    function validarCatalogoDistritosIeeh($resultados) {
        if (!is_array($resultados) || count($resultados) !== 18) {
            return null;
        }

        $distritos = [];
        foreach ($resultados as $distrito) {
            if (!is_array($distrito)) {
                return null;
            }
            $clave = trim((string) ($distrito['clave'] ?? ''));
            $nombre = trim((string) ($distrito['nombre'] ?? ''));
            if (!preg_match('/^(0?[1-9]|1[0-8])$/D', $clave) || $nombre === '') {
                return null;
            }

            $id = (int) $clave;
            if (isset($distritos[$id])) {
                return null;
            }
            $distritos[$id] = [
                'clave' => str_pad((string) $id, 2, '0', STR_PAD_LEFT),
                'nombre' => $nombre
            ];
        }

        if (count($distritos) !== 18) {
            return null;
        }
        for ($id = 1; $id <= 18; $id++) {
            if (!isset($distritos[$id])) {
                return null;
            }
        }

        return $distritos;
    }

    // =====================================================================
    // REGLAS DE POSTULACIÓN GAP 
    // 1. Clasificación municipal y cuotas indígenas.
    // 2. Requisitos municipales de diversidad sexual y de género.
    // 3. Catálogo de ayuntamientos, diputaciones y reglas generales.
    // 4. Cálculo de fórmulas afirmativas y estructura de planilla.
    // Este bloque no corresponde a Bloques de Competitividad.
    // =====================================================================

    function obtenerClasificacionesIndigenasMunicipales() {
        static $clasificaciones = null;
        if ($clasificaciones !== null) {
            return $clasificaciones;
        }

        $catalogoMunicipios = obtenerMunicipiosInegiHidalgo();
        if (count($catalogoMunicipios) !== 84) {
            error_log('No fue posible crear las clasificaciones indígenas sin un catálogo INEGI válido de 84 municipios.');
            $clasificaciones = [];
            return $clasificaciones;
        }

        $municipiosIndigenas = [
            'Acaxochitlán',
            'Alfajayucan',
            'Atlapexco',
            'Calnali',
            'Cardonal',
            'Chilcuautla',
            'Huautla',
            'Huazalingo',
            'Huehuetla',
            'Huejutla de Reyes',
            'Ixmiquilpan',
            'Jaltocán',
            'Lolotla',
            'Nicolás Flores',
            'San Bartolo Tutotepec',
            'San Felipe Orizatlán',
            'San Salvador',
            'Santiago de Anaya',
            'Tasquillo',
            'Tecozautla',
            'Tenango de Doria',
            'Tepehuacán de Guerrero',
            'Tianguistengo',
            'Tlanchinol',
            'Xochiatipan',
            'Yahualica',
            'Zimapán'
        ];
        $municipiosConRepresentacion = [
            'Emiliano Zapata',
            'Chapulhuacán',
            'Tepeapulco',
            'Agua Blanca de Iturbide',
            'El Arenal',
            'Zacualtipán de Ángeles',
            'Xochicoatlán',
            'Pacula',
            'Singuilucan',
            'Atotonilco el Grande',
            'Huichapan',
            'Tula de Allende',
            'Pachuca de Soto',
            'Tulancingo de Bravo',
            'Tepeji del Río de Ocampo',
            'Metepec',
            'Progreso de Obregón',
            'Tepetitlán',
            'Juárez Hidalgo',
            'Mixquiahuala de Juárez',
            'Metztitlán',
            'Molango de Escamilla',
            'Huasca de Ocampo'
        ];

        $clasificaciones = [];
        foreach ($catalogoMunicipios as $municipio) {
            $nombreNormalizado = normalizarNombreMunicipio($municipio['nombre']);
            $clasificaciones[$nombreNormalizado] = 'Sin representación indígena';
        }

        foreach ($municipiosIndigenas as $nombre) {
            $nombreNormalizado = normalizarNombreMunicipio($nombre);
            if (!array_key_exists($nombreNormalizado, $clasificaciones)) {
                error_log('El municipio indígena configurado no coincide con el catálogo INEGI: ' . $nombre);
                continue;
            }
            $clasificaciones[$nombreNormalizado] = 'Municipio indígena';
        }

        foreach ($municipiosConRepresentacion as $nombre) {
            $nombreNormalizado = normalizarNombreMunicipio($nombre);
            if (!array_key_exists($nombreNormalizado, $clasificaciones)) {
                error_log('El municipio con representación configurado no coincide con el catálogo INEGI: ' . $nombre);
                continue;
            }
            $clasificaciones[$nombreNormalizado] = 'Con representación indígena';
        }

        return $clasificaciones;
    }

    function determinarTipoMunicipio($categoria_indigena_oficial) {
        return in_array($categoria_indigena_oficial, [
            'Municipio indígena',
            'Con representación indígena',
            'Sin representación indígena'
        ], true)
            ? $categoria_indigena_oficial
            : 'Sin información';
    }

    function calcularRequisitoIndigenaMunicipal($nombre_municipio) {
        static $cuotas = null;
        if ($cuotas === null) {
            $cuotas = require __DIR__ . '/db/cuotas_indigenas_municipales.php';
        }

        $claveMunicipio = normalizarNombreMunicipio($nombre_municipio);
        if (!array_key_exists($claveMunicipio, $cuotas)
            || !is_int($cuotas[$claveMunicipio])
            || $cuotas[$claveMunicipio] < 0) {
            error_log('No se encontró una cuota indígena municipal válida para: ' . $nombre_municipio);
            return [
                'porcentaje_poblacion' => null,
                'cuota_porcentual' => null,
                'formulas_minimas' => null,
                'estimacion_proporcional' => null,
                'presidencia_indigena_obligatoria' => null,
                'comunidad_indigena_reconocida' => null,
                'regla' => 'Pendiente por falta de una cuota indígena municipal registrada.',
                'documentos' => null,
                'estado' => 'Pendiente'
            ];
        }

        $minimo = $cuotas[$claveMunicipio];
        return [
            'porcentaje_poblacion' => null,
            'cuota_porcentual' => null,
            'formulas_minimas' => $minimo,
            'estimacion_proporcional' => null,
            'presidencia_indigena_obligatoria' => null,
            'comunidad_indigena_reconocida' => null,
            'regla' => $minimo > 0 ? 'Cuota indígena municipal registrada: ' . $minimo . ' fórmula(s) mínima(s).' : '',
            'documentos' => $minimo > 0 ? [
                'autoadscripcion_indigena' => 'Obligatoria',
                'pertenencia_indigena_calificada' => 'Obligatoria',
                'preferente' => 'Acta de Asamblea General Comunitaria'
            ] : null,
            'estado' => $minimo > 0 ? 'Disponible' : 'Sin_Obligacion'
        ];
    }

    function calcularRepresentacionIndigena($poblacion_total, $poblacion_indigena, $comunidad_reconocida = null) {
        $porcentaje = calcularPorcentajeIndicador($poblacion_total, $poblacion_indigena);
        return $porcentaje === null ? 'Pendiente' : 'Disponible';
    }

    // 2. Requisito municipal de diversidad sexual y de género.
    function calcularRequisitoDiversidadSexualMunicipal($poblacion_municipio) {
        if ($poblacion_municipio === null || (int) $poblacion_municipio <= 0) {
            return [
                'obligatoria' => null,
                'formulas_completas_minimas' => null,
                'candidaturas_individuales_minimas' => null,
                'estado' => 'Pendiente por falta de datos de población'
            ];
        }
        $obligatoria = (int) $poblacion_municipio > 50000;
        return [
            'obligatoria' => $obligatoria,
            'formulas_completas_minimas' => $obligatoria ? 1 : 0,
            'candidaturas_individuales_minimas' => $obligatoria ? 2 : 0,
            'acreditacion' => [
                'manifestacion_bajo_protesta' => true,
                'declaracion_de_identificacion_por_si_misma' => true
            ],
            'estado' => $obligatoria ? 'Obligatoria' : 'Sin_Obligacion'
        ];
    }

    // 3. Catálogo de reglas organizado por ámbito y grupo de atención prioritaria.
    function construirReglasPostulacion($requisito_indigena, $requisito_diversidad, $poblacion_municipio, $nombre_municipio = null) {
        $formulasDiscapacidad = determinarAccionesAfirmativas($poblacion_municipio);
        $permiteCompartirGap = in_array(
            normalizarNombreMunicipio($nombre_municipio ?? ''),
            ['HUEJUTLADEREYES', 'IXMIQUILPAN'],
            true
        );
        return [
            'ayuntamientos' => [
                'indigena' => $requisito_indigena,
                'discapacidad' => [
                    'formulas_completas_minimas' => $formulasDiscapacidad['personas_discapacidad'] ?? null,
                    'candidaturas_individuales_minimas' => isset($formulasDiscapacidad['personas_discapacidad'])
                        ? $formulasDiscapacidad['personas_discapacidad'] * 2
                        : null,
                    'regla' => $poblacion_municipio === null
                        ? 'Pendiente por falta de datos de población.'
                        : ((int) $poblacion_municipio > 50000
                            ? 'Dos fórmulas completas por municipio con más de 50,000 habitantes.'
                            : 'Una fórmula completa por municipio con hasta 50,000 habitantes.'),
                    // AI 134/2026: se invalidó el catálogo documental del art. 4, párrafo cuarto,
                    // y recobró vigencia el texto de 2023 (CIF + opinión de un Comité).
                    'acreditacion' => [
                        'criterio' => 'Conforme a la Clasificación Internacional del Funcionamiento, de la Discapacidad y de la Salud (CIF) y la legislación de la materia, bajo el modelo social de discapacidad.',
                        'opinion' => 'Comité integrado por la Comisión Estatal de Derechos Humanos y miembros de la sociedad civil organizada, que emite opinión sobre cada postulación.',
                        'catalogo_cerrado_de_documentos' => false
                    ],
                    'fundamento' => 'Art. 4, párrafo cuarto, del Código Electoral de Hidalgo (texto del 30/03/2023, reviviscencia por la AI 134/2026).'
                ],
                'joven' => [
                    'formulas_completas_minimas' => 1,
                    'cargos_permitidos' => ['Presidencia Municipal', 'Sindicatura', 'Primera Regiduría', 'Segunda Regiduría'],
                    'posicion_maxima' => 4,
                    'titular_y_suplente_menores_de' => 30
                ],
                'diversidad_sexual_y_de_genero' => $requisito_diversidad
            ],
            'diputaciones' => [
                'indigena' => [
                    'distritos_obligatorios' => ['Zimapán', 'Zacualtipán', 'Tlanchinol', 'Huejutla', 'Ixmiquilpan', 'Metepec'],
                    'formulas_completas_minimas_por_partido' => 6,
                    'candidaturas_individuales_minimas_por_partido' => 12,
                    'formulas_completas_minimas_por_distrito' => 1,
                    'candidaturas_individuales_minimas_por_distrito' => 2,
                    'por_partido' => true,
                    'acreditacion' => ['autoadscripcion indígena', 'pertenencia indígena calificada'],
                    'documento_preferente' => 'Acta de Asamblea General Comunitaria'
                ],
                'discapacidad' => [
                    'formulas_minimas_por_partido' => 1,
                    'candidaturas_individuales_minimas_por_partido' => 2,
                    'modalidades' => ['mayoría relativa', 'representación proporcional'],
                    'garantia_ieeh_en_rp' => 1
                ],
                'joven' => [
                    'formulas_minimas_por_partido' => 1,
                    'candidaturas_individuales_minimas_por_partido' => 2,
                    'modalidades' => ['mayoría relativa', 'representación proporcional'],
                    'edad_menor_de' => 30,
                    'verificar_edad_de_propietaria_y_suplente' => true
                ],
                'diversidad_sexual_y_de_genero' => [
                    'formulas_minimas_por_partido' => 1,
                    'candidaturas_individuales_minimas_por_partido' => 2,
                    'garantia_ieeh_en_rp' => 1,
                    'acreditacion' => ['manifestación bajo protesta de decir verdad', 'declaración de identificación por sí misma']
                ],
                'migrante' => [
                    'formulas_minimas_por_partido' => 1,
                    'candidaturas_individuales_minimas_por_partido' => 2,
                    'requisitos' => [
                        'ser_hidalguense' => true,
                        'residencia_en_el_extranjero_durante_los_tres_anos_previos' => true,
                        'credencial_para_votar_vigente' => true,
                        'declaracion_firmada' => true,
                        'proselitismo_fisico_en_el_extranjero' => false
                    ],
                    'campana_virtual_permitida' => true
                ],
                'adulto_mayor' => [
                    // Requisito de postulación; la consulta del indicador INEGI está en el bloque inicial.
                    'formulas_minimas_por_partido' => 1,
                    'candidaturas_individuales_minimas_por_partido' => 2,
                    'edad_minima_el_dia_de_la_eleccion' => [
                        'propietaria' => 60,
                        'suplente' => 60
                    ],
                    'ubicaciones' => ['mayoría relativa', 'cualquier posición de Lista A de representación proporcional']
                ]
            ],
            'generales' => [
                'no_contabilizar_una_candidatura_en_mas_de_un_gap' => !$permiteCompartirGap,
                'sustitucion_conserva_mismo_gap' => true,
                'formula_completa_verifica_propietaria_y_suplente' => true,
                'paridad' => [
                    'dimensiones' => ['horizontal', 'vertical', 'sustantiva'],
                    'alternancia' => 'El género de cada posición debe alternar respecto de la posición anterior, conforme al acuerdo aplicable.',
                    'integracion_de_formula' => 'El género de la persona propietaria y de la suplente debe coincidir, conforme al acuerdo aplicable.'
                ],
                'publicar_criterios_de_postulacion' => true
            ],
            'validacion_de_candidaturas' => 'Pendiente: este endpoint calcula requisitos, pero no recibe ni valida expedientes de candidaturas.'
        ];
    }
    /** Valida el porcentaje de población indígena que entrega el indicador INEGI. */
    function calcularPorcentajeIndicador($poblacion_total, $indicador) {
        if (
            !is_numeric($poblacion_total) ||
            !is_numeric($indicador)
        ) {
            return null;
        }

        $poblacion_total = (float) $poblacion_total;
        $indicador = (float) $indicador;
        if ($poblacion_total <= 0 || $indicador < 0 || $indicador > 100) {
            return null;
        }

        return $indicador;
    }
    // 4. Cálculo de fórmulas afirmativas y estructura de la planilla municipal.

    /**
     * Define la cantidad base de fórmulas afirmativas según la población municipal.
     * Discapacidad: una fórmula hasta 50,000 habitantes y dos por encima de ese umbral.
     * Jóvenes: una fórmula. Diversidad sexual queda disponible; indígena se calcula aparte.
     */
    function determinarAccionesAfirmativas($poblacion) {
        if ($poblacion === null || (int) $poblacion <= 0) {
            return null;
        }
        $poblacion = (int) $poblacion;
        return [
            'personas_discapacidad' => $poblacion > 50000 ? 2 : 1
        ];
    }

    /** Devuelve el total de cargos calculado al construir la estructura del cabildo. */
    function calcularTotalPlanilla($cabildo) {
        if ($cabildo === null) {
            return null;
        }
        
        // Retorna el total del cabildo que ya incluye presidente + síndicos + regidores
        return $cabildo['total'];
    }

    function calcularTotalRegidurias($cabildo) {
        if ($cabildo === null || !isset($cabildo['regidoresMR'], $cabildo['regidoresRP'])) {
            return null;
        }

        return (int) $cabildo['regidoresMR'] + (int) $cabildo['regidoresRP'];
    }

    function calcularTotalPlanillaMayoritaria($cabildo) {
        if ($cabildo === null || !isset($cabildo['presidente'], $cabildo['sindicos'], $cabildo['regidoresMR'])) {
            return null;
        }

        return (int) $cabildo['presidente'] + (int) $cabildo['sindicos'] + (int) $cabildo['regidoresMR'];
    }

    /**
     * Define la integración del cabildo por población municipal:
     * hasta 50,000: 1 síndico, 5 regidores MR y 4 RP; >50,000: 1 síndico,
     * 8 regidores MR y 7 RP. La SCJN (AI 134/2026) invalidó la fracción I
     * del art. 16 (menos de 20,000: 4 MR y 3 RP) y la porción "20,000 y" de
     * la fracción II, por lo que esos municipios se integran como la fracción II.
     * En todos los rangos se agrega una presidencia.
     */
    function determinarEstructuraCabildo($poblacion) {
        if ($poblacion === null) {
            return null;
        }

        $poblacion = (int) $poblacion;

        if ($poblacion <= 50000) {
            return [
                'presidente' => 1,
                'sindicos' => 1,
                'regidoresMR' => 5,
                'regidoresRP' => 4,
                'total' => 1 + 1 + 5 + 4
            ];
        } else {
            return [
                'presidente' => 1,
                'sindicos' => 1,
                'regidoresMR' => 8,
                'regidoresRP' => 7,
                'total' => 1 + 1 + 8 + 7
            ];
        }
    }

    /**
     * Obtiene el valor más reciente de un indicador, usando el caché vigente
     * y conservando el último valor disponible si INEGI no responde.
     */
    function obtenerIndicadorInegi($indicador, $areaCode, $todosLosAmbitos = false, &$estadoCache = null, $forzar = false) {
        $estadoCache = 'error';
        $indicadores = array_values(array_filter(array_map('trim', explode(',', (string) $indicador))));
        if (empty($indicadores)) {
            return null;
        }

        $cacheDir = __DIR__ . '/cache';
        if (!is_dir($cacheDir)) {
            if (!mkdir($cacheDir, 0755, true) && !is_dir($cacheDir)) {
                error_log('No fue posible crear el directorio de caché de INEGI.');
            }
        }
        $cacheSuffix = $todosLosAmbitos ? '_all' : '';
        $cacheIndicator = count($indicadores) > 1
            ? implode('_', $indicadores) . '_sum'
            : $indicadores[0];
        $cacheFile = $cacheDir . '/inegi_' . $cacheIndicator . '_' . $areaCode . $cacheSuffix . '.json';

        $valorCacheAnterior = null;
        $hayCacheAnterior = false;
        if (is_file($cacheFile)) {
            $contenidoCache = file_get_contents($cacheFile);
            $cached = $contenidoCache === false ? null : json_decode($contenidoCache, true);
            if (is_array($cached) && array_key_exists('valor', $cached)) {
                $ttlCache = $cached['valor'] === null
                    ? CACHE_TTL_INDICADORES_SIN_DATO
                    : CACHE_TTL_INDICADORES;
                if (!$forzar && time() - filemtime($cacheFile) < $ttlCache) {
                    $estadoCache = 'vigente';
                    return $cached['valor'];
                }
                if ($cached['valor'] !== null) {
                    $valorCacheAnterior = $cached['valor'];
                    $hayCacheAnterior = true;
                }
            }
        }

        if (INEGI_API_TOKEN === 'TU_TOKEN_AQUI' || empty(INEGI_API_TOKEN)) {
            error_log('No está configurado el token de la API de Indicadores de INEGI.');
            if ($hayCacheAnterior) {
                $estadoCache = 'obsoleto';
                return $valorCacheAnterior;
            }
            return null;
        }

        $url = sprintf(
            'https://www.inegi.org.mx/app/api/indicadores/desarrolladores/jsonxml/INDICATOR/%s/es/%s/%s/BISE/2.0/%s?type=json',
            $indicador,
            $areaCode,
            $todosLosAmbitos ? 'true' : 'false',
            INEGI_API_TOKEN
        );

        $context = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
        $response = @file_get_contents($url, false, $context);

        if ($response === false) {
            error_log('No fue posible consultar el indicador de INEGI ' . $indicador . ' para el área ' . $areaCode . '.');
            if ($hayCacheAnterior) {
                $estadoCache = 'obsoleto';
                return $valorCacheAnterior;
            }
            return null;
        }

        $data = json_decode($response, true);
        if (!is_array($data) || !isset($data['Series']) || !is_array($data['Series'])) {
            error_log('La respuesta de INEGI no contiene series válidas para el indicador ' . $indicador . '.');
            if ($hayCacheAnterior) {
                $estadoCache = 'obsoleto';
                return $valorCacheAnterior;
            }
            return null;
        }

        $series = $data['Series'];
        $periodo = null;

        if (count($indicadores) === 1) {
            $valor = $series[0]['OBSERVATIONS'][0]['OBS_VALUE'] ?? null;
        } else {
            $observacionesPorIndicador = array_fill_keys($indicadores, []);
            foreach ($series as $serie) {
                $codigo = trim((string) ($serie['INDICADOR'] ?? ''));
                if (!array_key_exists($codigo, $observacionesPorIndicador)) {
                    continue;
                }

                foreach ($serie['OBSERVATIONS'] ?? [] as $observacion) {
                    $periodoObservacion = trim((string) ($observacion['TIME_PERIOD'] ?? ''));
                    $valorObservacion = $observacion['OBS_VALUE'] ?? null;
                    if ($periodoObservacion === '' || !is_numeric($valorObservacion)) {
                        continue;
                    }

                    $observacionesPorIndicador[$codigo][$periodoObservacion] = (float) $valorObservacion;
                }
            }

            $periodosComunes = null;
            foreach ($indicadores as $codigo) {
                $periodos = array_keys($observacionesPorIndicador[$codigo]);
                $periodosComunes = $periodosComunes === null
                    ? $periodos
                    : array_values(array_intersect($periodosComunes, $periodos));
            }

            if (!empty($periodosComunes)) {
                rsort($periodosComunes, SORT_NATURAL);
                $periodo = $periodosComunes[0];
                $valor = 0;
                foreach ($indicadores as $codigo) {
                    $valor += $observacionesPorIndicador[$codigo][$periodo];
                }
            } else {
                $valor = null;
            }
        }

        if ($valor === null && $hayCacheAnterior) {
            $estadoCache = 'obsoleto';
            return $valorCacheAnterior;
        }

        $cacheData = ['valor' => $valor];
        if ($periodo !== null) {
            $cacheData['periodo'] = $periodo;
        }
        if (!guardarCacheJson($cacheFile, $cacheData)) {
            error_log('No fue posible guardar el indicador de INEGI en caché para el área ' . $areaCode . '.');
            $estadoCache = 'no_guardado';
            return $valor;
        }

        $estadoCache = $valor === null ? 'sin_dato' : 'actualizado';
        return $valor;
    }
?>