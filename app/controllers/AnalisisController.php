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
     * Panel de analítica: muestra los reportes que PySpark publicó en
     * analytics_resultados (ver analytics/README.md). No ejecuta Spark.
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
        
        $this->view('analisis/panel', [
            'pageTitle' => 'Panel de Analítica',
            'resultados' => $resultados,
            'generadoEn' => $generadoEn,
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
                    'fecha_fin' => $_POST['fecha_fin'] ?? '',
                    'tipo_credito' => $_POST['tipo_credito'] ?? 'todos'
                ];
                break;
                
            case 'prediccion_morosidad':
                $parametros = [
                    'dias_anticipacion' => $_POST['dias_anticipacion'] ?? 30,
                    'umbral_probabilidad' => $_POST['umbral_probabilidad'] ?? 0.7
                ];
                break;
                
            case 'segmentacion_socios':
                $parametros = [
                    'criterios' => $_POST['criterios'] ?? [],
                    'num_clusters' => $_POST['num_clusters'] ?? 5
                ];
                break;
                
            case 'analisis_cartera':
                $parametros = [
                    'fecha_corte' => $_POST['fecha_corte'] ?? date('Y-m-d'),
                    'incluir_historico' => $_POST['incluir_historico'] ?? true
                ];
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
        $analisis['parametros'] = json_decode($analisis['parametros'], true);
        $analisis['resultado'] = json_decode($analisis['resultado'], true);
        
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
        
        $resultado = json_decode($analisis['resultado'], true);
        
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
                
                // Si el resultado tiene un formato de tabla
                if (isset($resultado['data']) && is_array($resultado['data']) && count($resultado['data']) > 0) {
                    // Escribir encabezados
                    fputcsv($output, array_keys($resultado['data'][0]));
                    
                    // Escribir datos
                    foreach ($resultado['data'] as $row) {
                        fputcsv($output, $row);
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
        
        // Si no está configurada la API, simular análisis
        if (empty($apiUrl) || $apiUrl === 'http://localhost:5000') {
            return $this->simularAnalisis($tipoAnalisis, $parametros);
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
     * Simular análisis (para demostración sin PySpark)
     */
    private function simularAnalisis($tipoAnalisis, $parametros) {
        sleep(2); // Simular tiempo de procesamiento
        
        $data = [];
        
        switch ($tipoAnalisis) {
            case 'comportamiento_pago':
                $data = [
                    'metricas' => [
                        'tasa_pago_puntual' => 87.5,
                        'tasa_pago_atrasado' => 10.2,
                        'tasa_pago_muy_atrasado' => 2.3,
                        'promedio_dias_atraso' => 4.5
                    ],
                    'tendencias' => [
                        ['mes' => 'Enero', 'puntual' => 85, 'atrasado' => 12, 'muy_atrasado' => 3],
                        ['mes' => 'Febrero', 'puntual' => 87, 'atrasado' => 11, 'muy_atrasado' => 2],
                        ['mes' => 'Marzo', 'puntual' => 89, 'atrasado' => 9, 'muy_atrasado' => 2],
                        ['mes' => 'Abril', 'puntual' => 90, 'atrasado' => 8, 'muy_atrasado' => 2]
                    ]
                ];
                break;
                
            case 'prediccion_morosidad':
                $data = [
                    'socios_en_riesgo' => [
                        ['numero_socio' => 'SOC-0001', 'nombre' => 'Juan García', 'probabilidad' => 0.85, 'monto_en_riesgo' => 25000],
                        ['numero_socio' => 'SOC-0015', 'nombre' => 'María López', 'probabilidad' => 0.78, 'monto_en_riesgo' => 18000],
                        ['numero_socio' => 'SOC-0032', 'nombre' => 'Pedro Martínez', 'probabilidad' => 0.72, 'monto_en_riesgo' => 32000]
                    ],
                    'total_monto_riesgo' => 75000,
                    'factores_riesgo' => [
                        'historial_pagos' => 0.4,
                        'nivel_endeudamiento' => 0.3,
                        'antiguedad' => 0.2,
                        'estabilidad_laboral' => 0.1
                    ]
                ];
                break;
                
            case 'segmentacion_socios':
                $data = [
                    'clusters' => [
                        [
                            'id' => 1,
                            'nombre' => 'Ahorradores Activos',
                            'tamaño' => 245,
                            'caracteristicas' => 'Alto saldo promedio, movimientos frecuentes',
                            'saldo_promedio' => 45000
                        ],
                        [
                            'id' => 2,
                            'nombre' => 'Deudores Responsables',
                            'tamaño' => 189,
                            'caracteristicas' => 'Créditos activos, pagos puntuales',
                            'saldo_promedio' => 28000
                        ],
                        [
                            'id' => 3,
                            'nombre' => 'Socios Nuevos',
                            'tamaño' => 76,
                            'caracteristicas' => 'Menos de 6 meses, bajo saldo',
                            'saldo_promedio' => 12000
                        ]
                    ]
                ];
                break;
                
            case 'analisis_cartera':
                $data = [
                    'resumen' => [
                        'cartera_total' => 1250000,
                        'cartera_vigente' => 1100000,
                        'cartera_vencida' => 150000,
                        'indice_morosidad' => 12.0,
                        'promedio_tasa_interes' => 1.5
                    ],
                    'distribucion_plazos' => [
                        ['plazo' => '6 meses', 'monto' => 250000, 'cantidad' => 45],
                        ['plazo' => '12 meses', 'monto' => 450000, 'cantidad' => 78],
                        ['plazo' => '24 meses', 'monto' => 350000, 'cantidad' => 52],
                        ['plazo' => '36 meses', 'monto' => 200000, 'cantidad' => 28]
                    ]
                ];
                break;
        }
        
        return [
            'success' => true,
            'data' => $data,
            'tiempo_ejecucion' => 2
        ];
    }
}
