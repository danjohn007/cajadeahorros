<?php
/**
 * Controlador de Análisis de Datos
 * Sistema de Gestión Integral de Caja de Ahorros
 * Módulo de análisis avanzado con integración PySpark
 */

require_once CORE_PATH . '/Controller.php';

class AnalisisController extends Controller {
    
    public function index() {
        $this->requireAuth();
        $this->requireRole(['administrador', 'programador']);
        
        // Obtener configuración de PySpark
        $pysparkApiUrl = getConfig('pyspark_api_url', 'http://localhost:5000');
        $pysparkEnabled = getConfig('modulo_analisis_habilitado', '1') == '1';
        
        // Obtener análisis recientes
        $analisisRecientes = $this->db->fetchAll(
            "SELECT ae.*, u.nombre as usuario_nombre
             FROM analisis_ejecutados ae
             JOIN usuarios u ON ae.usuario_id = u.id
             ORDER BY ae.fecha_inicio DESC
             LIMIT 10"
        );
        
        // Obtener estadísticas para análisis
        $stats = [
            'total_socios' => $this->db->fetch("SELECT COUNT(*) as t FROM socios WHERE estatus = 'activo'")['t'],
            'total_creditos' => $this->db->fetch("SELECT COUNT(*) as t FROM creditos WHERE estatus IN ('activo', 'formalizado')")['t'],
            'total_movimientos' => $this->db->fetch("SELECT COUNT(*) as t FROM movimientos_ahorro")['t'],
            'total_analisis' => $this->db->fetch("SELECT COUNT(*) as t FROM analisis_ejecutados")['t']
        ];
        
        $this->view('analisis/index', [
            'pageTitle' => 'Módulo de Análisis de Datos',
            'pysparkApiUrl' => $pysparkApiUrl,
            'pysparkEnabled' => $pysparkEnabled,
            'analisisRecientes' => $analisisRecientes,
            'stats' => $stats
        ]);
    }
    
    /**
     * Panel de analítica: muestra los reportes que analytics/ejecutar.php publicó en
     * analytics_resultados (ver analytics/README.md). No calcula nada al abrirse.
     */
    public function panel() {
        $this->requireAuth();
        $this->requireRole(['administrador', 'programador']);
        
        $resultados = [];
        $generadoEn = null;
        $error = null;
        
        try {
            $filas = $this->db->fetchAll("SELECT clave, datos, generado_en FROM analytics_resultados");
            foreach ($filas as $fila) {
                $datos = json_decode($fila['datos'], true);
                $resultados[$fila['clave']] = is_array($datos) ? $datos : [];
                if ($generadoEn === null || $fila['generado_en'] > $generadoEn) {
                    $generadoEn = $fila['generado_en'];
                }
            }
        } catch (Exception $e) {
            $error = 'No se pudo leer analytics_resultados. ¿Aplicaste database/update_v2.15.sql?';
        }

        $nombres = [];
        try {
            $numeros = array_merge(
                array_column($resultados['mora_top_riesgo'] ?? [], 'numero_socio'),
                array_column($resultados['modelo_prediccion_morosidad']['socios_en_riesgo'] ?? [], 'numero_socio')
            );
            $nombres = $this->nombresSocios($numeros);
        } catch (Exception $e) {
            // Sin nombres se muestra solo el número de socio
        }
        
        $this->view('analisis/panel', [
            'pageTitle' => 'Panel de Analítica',
            'resultados' => $resultados,
            'generadoEn' => $generadoEn,
            'nombres' => $nombres,
            'error' => $error
        ]);
    }
    
    public function ejecutar() {
        $this->requireAuth();
        $this->requireRole(['administrador', 'programador']);
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('analisis');
        }
        
        $this->validateCsrf();
        
        $tipoAnalisis = $_POST['tipo_analisis'] ?? '';
        $parametros = [];
        
        // Construir parámetros según el tipo de análisis
        switch ($tipoAnalisis) {
            case 'comportamiento_pago':
                $parametros = [
                    'fecha_inicio' => $_POST['fecha_inicio'] ?? '',
                    'fecha_fin' => $_POST['fecha_fin'] ?? ''
                ];
                break;
                
            case 'prediccion_morosidad':
                $parametros = [
                    'umbral_riesgo' => $_POST['umbral_riesgo'] ?? 0.5
                ];
                break;
                
            case 'segmentacion_socios':
            case 'analisis_cartera':
                // Sin parámetros: se calculan sobre toda la base
                $parametros = [];
                break;
        }
        
        // Registrar análisis en la base de datos
        $analisisId = $this->db->insert('analisis_ejecutados', [
            'usuario_id' => $_SESSION['user_id'],
            'tipo_analisis' => $tipoAnalisis,
            'parametros' => json_encode($parametros),
            'estatus' => 'iniciado',
            'fecha_inicio' => date('Y-m-d H:i:s')
        ]);
        
        // Ejecutar análisis con PySpark API
        $resultado = $this->ejecutarAnalisisPySpark($tipoAnalisis, $parametros);
        
        if ($resultado['success']) {
            // Actualizar análisis con resultado
            $this->db->update('analisis_ejecutados', [
                'resultado' => json_encode($resultado['data']),
                'tiempo_ejecucion' => $resultado['tiempo_ejecucion'],
                'estatus' => 'completado',
                'fecha_fin' => date('Y-m-d H:i:s')
            ], 'id = :id', ['id' => $analisisId]);
            
            $this->logAction('analisis_ejecutado', "Análisis de tipo '{$tipoAnalisis}' ejecutado exitosamente", 'analisis_ejecutados', $analisisId);
            $this->setFlash('success', 'Análisis ejecutado exitosamente');
            $this->redirect('analisis/resultado/' . $analisisId);
        } else {
            // Actualizar análisis con error
            $this->db->update('analisis_ejecutados', [
                'estatus' => 'error',
                'mensaje_error' => $resultado['error'],
                'fecha_fin' => date('Y-m-d H:i:s')
            ], 'id = :id', ['id' => $analisisId]);
            
            $this->logAction('analisis_error', "Error en análisis de tipo '{$tipoAnalisis}': " . $resultado['error'], 'analisis_ejecutados', $analisisId);
            $this->setFlash('error', 'Error al ejecutar análisis: ' . $resultado['error']);
            $this->redirect('analisis');
        }
    }
    
    public function resultado() {
        $this->requireAuth();
        $this->requireRole(['administrador', 'programador']);
        
        $analisisId = $this->params['id'] ?? 0;
        
        $analisis = $this->db->fetch(
            "SELECT ae.*, u.nombre as usuario_nombre, u.email as usuario_email
             FROM analisis_ejecutados ae
             JOIN usuarios u ON ae.usuario_id = u.id
             WHERE ae.id = :id",
            ['id' => $analisisId]
        );
        
        if (!$analisis) {
            $this->setFlash('error', 'Análisis no encontrado');
            $this->redirect('analisis');
        }
        
        // Decodificar JSON
        $analisis['parametros'] = json_decode($analisis['parametros'] ?? 'null', true);
        $analisis['resultado'] = json_decode($analisis['resultado'] ?? 'null', true);

        // El análisis guarda solo el número de socio; el nombre se consulta al mostrarlo
        if ($analisis['tipo_analisis'] === 'prediccion_morosidad' && !empty($analisis['resultado']['socios_en_riesgo'])) {
            $nombres = $this->nombresSocios(array_column($analisis['resultado']['socios_en_riesgo'], 'numero_socio'));
            foreach ($analisis['resultado']['socios_en_riesgo'] as &$socio) {
                $socio['nombre'] = $nombres[$socio['numero_socio']] ?? $socio['numero_socio'];
            }
            unset($socio);
        }
        
        $this->view('analisis/resultado', [
            'pageTitle' => 'Resultado de Análisis',
            'analisis' => $analisis
        ]);
    }
    
    public function exportar() {
        $this->requireAuth();
        $this->requireRole(['administrador', 'programador']);
        
        $analisisId = $this->params['id'] ?? 0;
        $formato = $_GET['formato'] ?? 'json';
        
        $analisis = $this->db->fetch(
            "SELECT * FROM analisis_ejecutados WHERE id = :id",
            ['id' => $analisisId]
        );
        
        if (!$analisis) {
            $this->setFlash('error', 'Análisis no encontrado');
            $this->redirect('analisis');
        }
        
        $resultado = json_decode($analisis['resultado'] ?? 'null', true);
        
        switch ($formato) {
            case 'json':
                header('Content-Type: application/json');
                header('Content-Disposition: attachment; filename="analisis_' . $analisisId . '.json"');
                echo json_encode($resultado, JSON_PRETTY_PRINT);
                break;
                
            case 'csv':
                header('Content-Type: text/csv');
                header('Content-Disposition: attachment; filename="analisis_' . $analisisId . '.csv"');
                
                $output = fopen('php://output', 'w');
                
                fwrite($output, "\xEF\xBB\xBF"); // BOM para que Excel lea bien los acentos

                // Primera lista de filas que tenga el resultado
                $filas = null;
                foreach (['socios_en_riesgo', 'tendencias', 'clusters', 'distribucion_plazos', 'data'] as $clave) {
                    if (!empty($resultado[$clave]) && is_array($resultado[$clave])) {
                        $filas = $resultado[$clave];
                        break;
                    }
                }

                if ($filas) {
                    fputcsv($output, array_keys($filas[0]));
                    foreach ($filas as $fila) {
                        fputcsv($output, $fila);
                    }
                } else {
                    // Resumen clave-valor (métricas o resumen de cartera)
                    fputcsv($output, ['indicador', 'valor']);
                    foreach (($resultado['resumen'] ?? $resultado['metricas'] ?? []) as $clave => $valor) {
                        fputcsv($output, [$clave, $valor]);
                    }
                }
                fclose($output);
                break;
                
            default:
                $this->setFlash('error', 'Formato de exportación no válido');
                $this->redirect('analisis/resultado/' . $analisisId);
        }
        
        exit;
    }
    
    public function historial() {
        $this->requireAuth();
        $this->requireRole(['administrador', 'programador']);
        
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 20;
        $tipoFiltro = $_GET['tipo'] ?? '';
        $estatusFiltro = $_GET['estatus'] ?? '';
        
        $conditions = '1=1';
        $params = [];
        
        if ($tipoFiltro) {
            $conditions .= ' AND ae.tipo_analisis = :tipo';
            $params['tipo'] = $tipoFiltro;
        }
        
        if ($estatusFiltro) {
            $conditions .= ' AND ae.estatus = :estatus';
            $params['estatus'] = $estatusFiltro;
        }
        
        $total = $this->db->fetch(
            "SELECT COUNT(*) as total FROM analisis_ejecutados ae WHERE {$conditions}",
            $params
        )['total'];
        
        $totalPages = ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;
        
        // Add pagination parameters
        $params['limit'] = $perPage;
        $params['offset'] = $offset;
        
        $analisis = $this->db->fetchAll(
            "SELECT ae.*, u.nombre as usuario_nombre
             FROM analisis_ejecutados ae
             JOIN usuarios u ON ae.usuario_id = u.id
             WHERE {$conditions}
             ORDER BY ae.fecha_inicio DESC
             LIMIT :limit OFFSET :offset",
            $params
        );
        
        $this->view('analisis/historial', [
            'pageTitle' => 'Historial de Análisis',
            'analisis' => $analisis,
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
            'tipoFiltro' => $tipoFiltro,
            'estatusFiltro' => $estatusFiltro
        ]);
    }
    
    public function configuracion() {
        $this->requireAuth();
        $this->requireRole(['administrador', 'programador']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            
            $configs = [
                'pyspark_api_url' => $_POST['pyspark_api_url'] ?? '',
                'pyspark_api_token' => $_POST['pyspark_api_token'] ?? '',
                'modulo_analisis_habilitado' => isset($_POST['modulo_analisis_habilitado']) ? '1' : '0'
            ];
            
            foreach ($configs as $key => $value) {
                $existing = $this->db->fetch(
                    "SELECT id FROM configuraciones WHERE clave = :clave",
                    ['clave' => $key]
                );
                
                if ($existing) {
                    $this->db->update('configuraciones', ['valor' => $value], 'id = :id', ['id' => $existing['id']]);
                } else {
                    $this->db->insert('configuraciones', ['clave' => $key, 'valor' => $value]);
                }
            }
            
            clearConfigCache();
            
            $this->logAction('configuracion_actualizada', 'Configuración del módulo de análisis actualizada');
            $this->setFlash('success', 'Configuración guardada exitosamente');
            $this->redirect('analisis/configuracion');
        }
        
        $this->view('analisis/configuracion', [
            'pageTitle' => 'Configuración de Análisis',
            'pyspark_api_url' => getConfig('pyspark_api_url', 'http://localhost:5000'),
            'pyspark_api_token' => getConfig('pyspark_api_token', ''),
            'modulo_analisis_habilitado' => getConfig('modulo_analisis_habilitado', '1') == '1'
        ]);
    }
    
    /**
     * Ejecutar análisis usando API de PySpark
     */
    private function ejecutarAnalisisPySpark($tipoAnalisis, $parametros) {
        $apiUrl = getConfig('pyspark_api_url', 'http://localhost:5000');
        $apiToken = getConfig('pyspark_api_token', '');
        
        // Sin API remota configurada: usar los resultados que analytics/ejecutar.php publicó en analytics_resultados
        if (empty($apiUrl) || $apiUrl === 'http://localhost:5000') {
            return $this->leerResultadoPublicado($tipoAnalisis, $parametros);
        }
        
        $startTime = microtime(true);
        
        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $apiUrl . '/analizar');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
                'tipo' => $tipoAnalisis,
                'parametros' => $parametros
            ]));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $apiToken
            ]);
            curl_setopt($ch, CURLOPT_TIMEOUT, 120); // 2 minutos timeout
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            
            if (curl_errno($ch)) {
                $error = curl_error($ch);
                curl_close($ch);
                return [
                    'success' => false,
                    'error' => 'Error de conexión con API PySpark: ' . $error
                ];
            }
            
            curl_close($ch);
            
            $endTime = microtime(true);
            $tiempoEjecucion = round($endTime - $startTime, 2);
            
            if ($httpCode !== 200) {
                return [
                    'success' => false,
                    'error' => 'Error HTTP ' . $httpCode . ' al conectar con API PySpark'
                ];
            }
            
            $data = json_decode($response, true);
            
            if (!$data) {
                return [
                    'success' => false,
                    'error' => 'Respuesta inválida de la API PySpark'
                ];
            }
            
            return [
                'success' => true,
                'data' => $data,
                'tiempo_ejecucion' => $tiempoEjecucion
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => 'Excepción: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Lee el resultado que analytics/ejecutar.php dejó en analytics_resultados (clave modelo_<tipo>)
     * y aplica los filtros que se pueden resolver sin volver a calcular.
     */
    private function leerResultadoPublicado($tipoAnalisis, $parametros) {
        $inicio = microtime(true);
        $validos = ['comportamiento_pago', 'prediccion_morosidad', 'segmentacion_socios', 'analisis_cartera'];
        if (!in_array($tipoAnalisis, $validos, true)) {
            return ['success' => false, 'error' => 'Tipo de análisis no válido'];
        }

        try {
            $fila = $this->db->fetch(
                "SELECT datos, generado_en FROM analytics_resultados WHERE clave = :clave",
                ['clave' => 'modelo_' . $tipoAnalisis]
            );
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'No se pudo leer analytics_resultados. ¿Aplicaste database/update_v2.15.sql?'];
        }

        if (!$fila) {
            return ['success' => false, 'error' => 'Todavía no hay resultados para este análisis. Ejecuta "php analytics/ejecutar.php" o espera al cron programado.'];
        }

        $data = json_decode($fila['datos'], true);
        if (!is_array($data)) {
            return ['success' => false, 'error' => 'El resultado publicado está dañado. Vuelve a ejecutar analytics/ejecutar.php.'];
        }

        $data = $this->aplicarParametros($tipoAnalisis, $data, $parametros);
        $data['generado_en'] = $fila['generado_en'];

        return ['success' => true, 'data' => $data, 'tiempo_ejecucion' => round(microtime(true) - $inicio, 2)];
    }

    private function aplicarParametros($tipoAnalisis, array $data, array $parametros) {
        if ($tipoAnalisis === 'prediccion_morosidad') {
            $umbral = max(0, min(1, (float)($parametros['umbral_riesgo'] ?? 0.5)));
            $data['socios_en_riesgo'] = array_values(array_filter(
                $data['socios_en_riesgo'] ?? [],
                fn($s) => ($s['indice_riesgo'] ?? 0) >= $umbral
            ));
            $data['total_monto_riesgo'] = array_sum(array_column($data['socios_en_riesgo'], 'monto_en_riesgo'));
            $data['umbral_riesgo'] = $umbral;
        }

        if ($tipoAnalisis === 'comportamiento_pago') {
            $desde = !empty($parametros['fecha_inicio']) ? substr($parametros['fecha_inicio'], 0, 7) : null;
            $hasta = !empty($parametros['fecha_fin']) ? substr($parametros['fecha_fin'], 0, 7) : null;
            if ($desde || $hasta) {
                $meses = array_values(array_filter($data['tendencias'] ?? [], function ($t) use ($desde, $hasta) {
                    return (!$desde || $t['mes'] >= $desde) && (!$hasta || $t['mes'] <= $hasta);
                }));
                $total = array_sum(array_column($meses, 'cuotas'));
                $pct = fn($campo) => $total > 0 ? round(array_sum(array_column($meses, $campo)) / $total * 100, 1) : 0.0;
                $data['tendencias'] = $meses;
                $data['metricas'] = [
                    'tasa_pago_puntual' => $pct('puntual_n'),
                    'tasa_pago_atrasado' => $pct('atrasado_n'),
                    'tasa_pago_muy_atrasado' => $pct('muy_atrasado_n'),
                    // No se puede recalcular por periodo: solo existe el promedio global
                    'promedio_dias_atraso' => null,
                ];
                $data['periodo'] = ['desde' => $desde, 'hasta' => $hasta];
            }
        }

        return $data;
    }

    /**
     * Nombre completo de los socios a partir de su número (para mostrar junto a los resultados,
     * sin sacar datos personales del análisis).
     */
    private function nombresSocios(array $numeros) {
        $numeros = array_values(array_unique(array_filter($numeros)));
        if (!$numeros) {
            return [];
        }
        $marcas = implode(',', array_fill(0, count($numeros), '?'));
        $filas = $this->db->fetchAll(
            "SELECT numero_socio, nombre, apellido_paterno, apellido_materno FROM socios WHERE numero_socio IN ($marcas)",
            $numeros
        );
        $mapa = [];
        foreach ($filas as $f) {
            $mapa[$f['numero_socio']] = trim(implode(' ', array_filter([$f['nombre'], $f['apellido_paterno'], $f['apellido_materno']])));
        }
        return $mapa;
    }
}
