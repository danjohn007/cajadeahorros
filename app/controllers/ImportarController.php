<?php
/**
 * Controlador de Importaciones
 * Sistema de Gestión Integral de Caja de Ahorros
 */

require_once CORE_PATH . '/Controller.php';

class ImportarController extends Controller {
    
    public function index() {
        $this->requireRole(['administrador', 'operativo', 'socios', 'nomina', 'programador']);
        
        // Obtener últimas importaciones
        $importaciones = $this->db->fetchAll(
            "SELECT i.*, u.nombre as usuario_nombre
             FROM importaciones i
             LEFT JOIN usuarios u ON i.usuario_id = u.id
             ORDER BY i.fecha_inicio DESC
             LIMIT 10"
        );
        
        $this->view('importar/index', [
            'pageTitle' => 'Importaciones',
            'importaciones' => $importaciones
        ]);
    }
    
    public function clientes() {
        $this->requireRole(['administrador', 'operativo', 'socios', 'programador']);
        
        $errors = [];
        $success = '';
        $importacionId = null;
        $previewData = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            
            $action = $_POST['action'] ?? 'preview';
            
            if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
                // Check if we're confirming a preview
                if ($action === 'import' && isset($_SESSION['import_preview_data'])) {
                    $resultado = $this->procesarDatosPreview($_SESSION['import_preview_data']);
                    unset($_SESSION['import_preview_data']);
                    
                    if (isset($resultado['error'])) {
                        $errors[] = $resultado['error'];
                    } else {
                        $importacionId = $resultado['importacion_id'];
                        $success = "Archivo procesado: {$resultado['total']} registros encontrados, {$resultado['exitosos']} importados, {$resultado['errores']} con errores";
                    }
                } else {
                    $errors[] = 'Error al subir el archivo';
                }
            } else {
                $archivo = $_FILES['archivo'];
                $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
                
                if (!in_array($extension, ['xlsx', 'xls', 'csv'])) {
                    $errors[] = 'Formato de archivo no válido. Use Excel (.xlsx, .xls) o CSV';
                } elseif ($archivo['size'] > 5 * 1024 * 1024) {
                    $errors[] = 'El archivo es demasiado grande. Máximo 5MB';
                } else {
                    if ($action === 'preview') {
                        // Preview mode - read all data
                        $previewData = $this->previewArchivo($archivo);
                        if (isset($previewData['error'])) {
                            $errors[] = $previewData['error'];
                            $previewData = null;
                        } else {
                            // Store ALL rows in session for confirmation
                            $_SESSION['import_preview_data'] = [
                                'datos' => $previewData['datos'],
                                'nombre_archivo' => $archivo['name']
                            ];
                            // Limit to 10 rows for display only
                            $previewData['datos'] = array_slice($previewData['datos'], 0, 10);
                        }
                    } else {
                        // Procesar archivo directamente
                        $resultado = $this->procesarArchivo($archivo);
                        
                        if (isset($resultado['error'])) {
                            $errors[] = $resultado['error'];
                        } else {
                            $importacionId = $resultado['importacion_id'];
                            $success = "Archivo procesado: {$resultado['total']} registros encontrados, {$resultado['exitosos']} importados, {$resultado['errores']} con errores";
                        }
                    }
                }
            }
        }
        
        $this->view('importar/clientes', [
            'pageTitle' => 'Importar Socios desde Excel',
            'errors' => $errors,
            'success' => $success,
            'importacionId' => $importacionId,
            'previewData' => $previewData
        ]);
    }
    
    private function previewArchivo($archivo) {
        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        
        try {
            if ($extension === 'csv') {
                $datos = $this->leerCSV($archivo['tmp_name']);
            } else {
                $datos = $this->leerExcel($archivo['tmp_name']);
            }
            
            if (empty($datos)) {
                return ['error' => 'El archivo está vacío o no contiene datos válidos'];
            }
            
            // Return ALL rows; calling code slices for display
            return [
                'datos' => $datos,
                'total' => count($datos),
                'columnas' => array_keys($datos[0])
            ];
            
        } catch (Exception $e) {
            return ['error' => 'Error al leer el archivo: ' . $e->getMessage()];
        }
    }
    
    private function procesarDatosPreview($previewData) {
        // Create import record
        $this->db->insert('importaciones', [
            'nombre_archivo' => $previewData['nombre_archivo'],
            'tipo' => 'socios',
            'estatus' => 'procesando',
            'usuario_id' => $_SESSION['user_id']
        ]);
        $importacionId = $this->db->lastInsertId();
        
        $datos = $previewData['datos'];
        $total = count($datos);
        $exitosos = 0;
        $errores = 0;
        
        foreach ($datos as $fila => $registro) {
            $resultado = $this->procesarRegistro($registro, $importacionId, $fila + 2);
            
            if ($resultado === true) {
                $exitosos++;
            } else {
                $errores++;
            }
        }
        
        // Update import record
        $estatus = ($errores === 0) ? 'completado' : (($exitosos > 0) ? 'parcial' : 'error');
        $this->db->update('importaciones', [
            'total_registros' => $total,
            'registros_exitosos' => $exitosos,
            'registros_error' => $errores,
            'estatus' => $estatus,
            'fecha_fin' => date('Y-m-d H:i:s')
        ], 'id = :id', ['id' => $importacionId]);
        
        $this->logAction('IMPORTAR_CLIENTES', "Importación completada: {$exitosos}/{$total} registros", 'importaciones', $importacionId);
        
        return [
            'importacion_id' => $importacionId,
            'total' => $total,
            'exitosos' => $exitosos,
            'errores' => $errores
        ];
    }
    
    public function historial() {
        $this->requireRole(['administrador', 'operativo', 'socios', 'nomina', 'programador']);
        
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 20;
        
        $total = $this->db->fetch("SELECT COUNT(*) as total FROM importaciones")['total'];
        $totalPages = ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;
        
        $importaciones = $this->db->fetchAll(
            "SELECT i.*, u.nombre as usuario_nombre
             FROM importaciones i
             LEFT JOIN usuarios u ON i.usuario_id = u.id
             ORDER BY i.fecha_inicio DESC
             LIMIT {$perPage} OFFSET {$offset}"
        );
        
        $this->view('importar/historial', [
            'pageTitle' => 'Historial de Importaciones',
            'importaciones' => $importaciones,
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages
        ]);
    }
    
    public function detalle() {
        $this->requireRole(['administrador', 'operativo', 'socios', 'nomina', 'programador']);
        
        $id = (int)($this->params['id'] ?? 0);
        
        $importacion = $this->db->fetch(
            "SELECT i.*, u.nombre as usuario_nombre
             FROM importaciones i
             LEFT JOIN usuarios u ON i.usuario_id = u.id
             WHERE i.id = :id",
            ['id' => $id]
        );
        
        if (!$importacion) {
            $this->setFlash('error', 'Importación no encontrada');
            $this->redirect('importar/historial');
        }
        
        $detalles = $this->db->fetchAll(
            "SELECT * FROM importaciones_detalle WHERE importacion_id = :id ORDER BY fila",
            ['id' => $id]
        );
        
        $this->view('importar/detalle', [
            'pageTitle' => 'Detalle de Importación',
            'importacion' => $importacion,
            'detalles' => $detalles
        ]);
    }
    
    public function plantilla() {
        $this->requireRole(['administrador', 'operativo', 'socios', 'nomina', 'programador']);

        $tipo = strtolower($this->params['tipo'] ?? 'socios');
        $plantillas = [
            'pagos' => [
                'filename' => 'plantilla_importacion_pagos.csv',
                'headers' => ['numero_socio', 'monto', 'fecha_pago', 'metodo_pago', 'referencia', 'observaciones'],
                'data' => [
                    ['SOC-0001', '1200.00', date('Y-m-d'), 'transferencia', 'PAG-2026-001', 'Pago de crédito mensual'],
                    ['SOC-0002', '950.00', date('Y-m-d'), 'efectivo', 'PAG-2026-002', 'Pago en ventanilla'],
                ]
            ],
            'socios' => [
                'filename' => 'plantilla_importacion_socios.csv',
                'headers' => [
                    'enlace', 'ofrec', 'dependencia', 'subdependencia', 'direc', 'dpto', 'ofna',
                    'plaza', 'rfc', 'homonimia', 'nombre', 'fechainicio', 'categoria', 'edoplaza',
                    'municipio', 'znapago', 'curp', 'fechacanc', 'telefono', 'correo',
                    'region', 'usuario', 'pass', 'cambio', 'estado',
                ],
                'data' => [
                    [
                        '', 'ORDINARIO', 'GOBIERNO DEL ESTADO', 'SECRETARíA DE EDUCACIÓN', '', 'EDUCACIÓN', 'PLANTEL 001',
                        '123456', 'GALJ850315ABC', '', 'GARCíA LóPEZ JUAN CARLOS', '2010-03-01', 'DOCENTE', 'Querétaro',
                        'Querétaro', 'ZP-01', 'GALJ850315HQTRRN09', '', '4421234567', 'juan.garcia@email.com',
                        'REGIÓN I', 'GALJ850315ABC', 'Temporal123*', '1', 'ACTIVO',
                    ],
                    [
                        '', 'ORDINARIO', 'GOBIERNO DEL ESTADO', 'SECRETARÍA DE SALUD', '', 'SALUD', 'UNIDAD 002',
                        '654321', 'HERM900520DEF', '', 'HERNáNDEZ RAMíREZ MARíA', '2015-08-15', 'ADMINISTRATIVA', 'Querétaro',
                        'San Juan del Río', 'ZP-02', 'HERM900520MQTRML05', '', '4422345678', 'maria.hernandez@email.com',
                        'REGIÓN II', 'HERM900520DEF', 'Temporal123*', '1', 'ACTIVO',
                    ],
                ]
            ],
            'transacciones' => [
                'filename' => 'plantilla_importacion_transacciones.csv',
                'headers' => ['numero_socio', 'tipo', 'monto', 'fecha', 'concepto', 'referencia'],
                'data' => [
                    ['SOC-0001', 'aportacion', '1500.00', date('Y-m-d'), 'Aportación ordinaria', 'NOM-2026-01'],
                    ['SOC-0002', 'retiro', '500.00', date('Y-m-d'), 'Retiro parcial', 'RET-2026-02'],
                ]
            ],
            'usuarios' => [
                'filename' => 'plantilla_importacion_usuarios.csv',
                'headers' => ['nombre', 'email', 'password', 'rol', 'telefono', 'activo'],
                'data' => [
                    ['Operador Caja', 'operador.caja@cajadeahorros.com', 'Temporal123*', 'operativo', '4423001122', '1'],
                    ['Auditor Interno', 'auditoria@cajadeahorros.com', 'Temporal123*', 'auditoria', '4423003344', '1'],
                ]
            ]
        ];

        if (!isset($plantillas[$tipo])) {
            $this->setFlash('error', 'La plantilla solicitada no existe');
            $this->redirect('importar');
        }

        $plantilla = $plantillas[$tipo];
        
        // Set headers for CSV download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $plantilla['filename']);
        header('Pragma: no-cache');
        header('Expires: 0');
        
        // Create output stream
        $output = fopen('php://output', 'w');
        
        // Add UTF-8 BOM for Excel compatibility
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Write headers
        fputcsv($output, $plantilla['headers']);
        
        // Write sample data
        foreach ($plantilla['data'] as $row) {
            fputcsv($output, $row);
        }
        
        fclose($output);
        exit;
    }
    
    private function procesarArchivo($archivo) {
        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        
        // Crear registro de importación
        $this->db->insert('importaciones', [
            'nombre_archivo' => $archivo['name'],
            'tipo' => 'socios',
            'estatus' => 'procesando',
            'usuario_id' => $_SESSION['user_id']
        ]);
        $importacionId = $this->db->lastInsertId();
        
        try {
            if ($extension === 'csv') {
                $datos = $this->leerCSV($archivo['tmp_name']);
            } else {
                // Para Excel, usamos una librería o procesamiento manual simplificado
                $datos = $this->leerExcel($archivo['tmp_name']);
            }
            
            if (empty($datos)) {
                return ['error' => 'El archivo está vacío o no tiene el formato correcto'];
            }
            
            $total = count($datos);
            $exitosos = 0;
            $errores = 0;
            
            foreach ($datos as $fila => $registro) {
                $resultado = $this->procesarRegistro($registro, $importacionId, $fila + 2); // +2 porque empezamos en fila 2 (fila 1 es encabezado)
                
                if ($resultado === true) {
                    $exitosos++;
                } else {
                    $errores++;
                }
            }
            
            // Actualizar importación
            $estatus = ($errores === 0) ? 'completado' : (($exitosos > 0) ? 'parcial' : 'error');
            $this->db->update('importaciones', [
                'total_registros' => $total,
                'registros_exitosos' => $exitosos,
                'registros_error' => $errores,
                'estatus' => $estatus,
                'fecha_fin' => date('Y-m-d H:i:s')
            ], 'id = :id', ['id' => $importacionId]);
            
            $this->logAction('IMPORTAR_CLIENTES', "Importación completada: {$exitosos}/{$total} registros", 'importaciones', $importacionId);
            
            return [
                'importacion_id' => $importacionId,
                'total' => $total,
                'exitosos' => $exitosos,
                'errores' => $errores
            ];
            
        } catch (Exception $e) {
            $this->db->update('importaciones', ['estatus' => 'error', 'notas' => $e->getMessage()], 'id = :id', ['id' => $importacionId]);
            return ['error' => 'Error al procesar el archivo: ' . $e->getMessage()];
        }
    }
    
    private function leerCSV($rutaArchivo) {
        $datos = [];
        $encabezados = null;
        
        if (($handle = fopen($rutaArchivo, 'r')) !== false) {
            // Detectar delimitador a partir de la primera línea
            $primeraLinea = fgets($handle);
            rewind($handle);
            
            // Eliminar BOM (Byte Order Mark) si existe
            if (substr($primeraLinea, 0, 3) === "\xEF\xBB\xBF") {
                $primeraLinea = substr($primeraLinea, 3);
            }
            
            // Contar separadores para determinar el delimitador correcto
            $commas     = substr_count($primeraLinea, ',');
            $semicolons = substr_count($primeraLinea, ';');
            $tabs       = substr_count($primeraLinea, "\t");
            
            if ($semicolons > $commas && $semicolons >= $tabs) {
                $delimitador = ';';
            } elseif ($tabs > $commas && $tabs >= $semicolons) {
                $delimitador = "\t";
            } else {
                $delimitador = ',';
            }
            
            while (($fila = fgetcsv($handle, 10000, $delimitador)) !== false) {
                if ($encabezados === null) {
                    // Eliminar BOM del primer campo si existe
                    if (!empty($fila[0])) {
                        $fila[0] = ltrim($fila[0], "\xEF\xBB\xBF");
                    }
                    $encabezados = array_map('strtolower', array_map('trim', $fila));
                } else {
                    // Saltar filas completamente vacías
                    if (empty(array_filter($fila, function($v) { return trim($v) !== ''; }))) {
                        continue;
                    }
                    $registro = [];
                    foreach ($encabezados as $i => $campo) {
                        $registro[$campo] = isset($fila[$i]) ? trim($fila[$i]) : '';
                    }
                    $datos[] = $registro;
                }
            }
            fclose($handle);
        }
        
        return $datos;
    }
    
    private function leerExcel($rutaArchivo) {
        if (!class_exists('ZipArchive')) {
            throw new Exception('La extensión ZipArchive no está disponible. Por favor use archivos CSV.');
        }
        
        $zip = new ZipArchive();
        $result = $zip->open($rutaArchivo);
        if ($result !== true) {
            throw new Exception('No se pudo abrir el archivo Excel. Asegúrese de que sea un archivo .xlsx válido (código: ' . $result . ').');
        }
        
        // Leer cadenas compartidas
        $sharedStrings = [];
        $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedStringsXml !== false) {
            $xml = simplexml_load_string($sharedStringsXml, 'SimpleXMLElement', LIBXML_NOERROR | LIBXML_NOWARNING);
            if ($xml !== false) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string)$si->t;
                    } elseif (isset($si->r)) {
                        // Texto enriquecido
                        $text = '';
                        foreach ($si->r as $r) {
                            if (isset($r->t)) {
                                $text .= (string)$r->t;
                            }
                        }
                        $sharedStrings[] = $text;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }
        
        // Leer hoja de cálculo
        $worksheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        
        if ($worksheetXml === false) {
            throw new Exception('No se encontró la hoja de cálculo en el archivo Excel. Verifique que el archivo sea válido.');
        }
        
        $xml = simplexml_load_string($worksheetXml, 'SimpleXMLElement', LIBXML_NOERROR | LIBXML_NOWARNING);
        if ($xml === false) {
            throw new Exception('Error al interpretar el contenido del archivo Excel.');
        }
        
        $rowsData = [];
        foreach ($xml->sheetData->row as $row) {
            $rowNum = (int)$row['r'];
            $colData = [];
            foreach ($row->c as $cell) {
                $cellRef  = (string)$cell['r'];
                $colLetter = preg_replace('/[0-9]/', '', $cellRef);
                $colIdx   = $this->colLetterToIndex($colLetter);
                
                $type  = (string)$cell['t'];
                if ($type === 's') {
                    $value = $sharedStrings[(int)(string)$cell->v] ?? '';
                } elseif ($type === 'inlineStr') {
                    $value = (string)($cell->is->t ?? '');
                } else {
                    $value = (string)($cell->v ?? '');
                }
                
                $colData[$colIdx] = trim($value);
            }
            if (!empty($colData)) {
                $rowsData[$rowNum] = $colData;
            }
        }
        
        if (empty($rowsData)) {
            return [];
        }
        
        ksort($rowsData);
        $rowsData = array_values($rowsData);
        
        // Primera fila como encabezados
        $headerRow = $rowsData[0];
        ksort($headerRow);
        $maxCol = max(array_keys($headerRow));
        
        $headers = [];
        for ($i = 0; $i <= $maxCol; $i++) {
            $headers[$i] = strtolower(trim($headerRow[$i] ?? ''));
        }
        
        // Construir filas de datos
        $datos = [];
        for ($i = 1; $i < count($rowsData); $i++) {
            $registro = [];
            $hasData  = false;
            for ($j = 0; $j <= $maxCol; $j++) {
                $header = $headers[$j];
                $value  = trim($rowsData[$i][$j] ?? '');
                if (!empty($header)) {
                    $registro[$header] = $value;
                    if ($value !== '') {
                        $hasData = true;
                    }
                }
            }
            if ($hasData) {
                $datos[] = $registro;
            }
        }
        
        return $datos;
    }
    
    private function colLetterToIndex(string $colLetter): int {
        $colLetter = strtoupper($colLetter);
        $index = 0;
        $len   = strlen($colLetter);
        for ($i = 0; $i < $len; $i++) {
            $index = $index * 26 + (ord($colLetter[$i]) - 64);
        }
        return $index - 1; // 0-based
    }
    
    private function procesarRegistro($registro, $importacionId, $fila) {
        // ── Mapeo de columnas SNTE ──────────────────────────────────────────
        $rfc         = strtoupper(trim($registro['rfc'] ?? ''));
        $curp        = strtoupper(trim($registro['curp'] ?? ''));
        $nombre      = trim($registro['nombre'] ?? '');

        // Guardar datos originales
        $datosOriginales = json_encode($registro);

        // Validar campo requerido: nombre
        if (empty($nombre)) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId,
                'fila'           => $fila,
                'datos_originales' => $datosOriginales,
                'estatus'        => 'error',
                'mensaje_error'  => 'El campo nombre es requerido',
            ]);
            return false;
        }

        // Verificar duplicados por RFC
        if (!empty($rfc)) {
            $existe = $this->db->fetch("SELECT id FROM socios WHERE rfc = :rfc", ['rfc' => $rfc]);
            if ($existe) {
                $this->db->insert('importaciones_detalle', [
                    'importacion_id' => $importacionId,
                    'fila'           => $fila,
                    'datos_originales' => $datosOriginales,
                    'estatus'        => 'duplicado',
                    'mensaje_error'  => 'Ya existe un socio con este RFC',
                    'entidad_id'     => $existe['id'],
                ]);
                return false;
            }
        }

        // Verificar duplicados por CURP
        if (!empty($curp)) {
            $existe = $this->db->fetch("SELECT id FROM socios WHERE curp = :curp", ['curp' => $curp]);
            if ($existe) {
                $this->db->insert('importaciones_detalle', [
                    'importacion_id' => $importacionId,
                    'fila'           => $fila,
                    'datos_originales' => $datosOriginales,
                    'estatus'        => 'duplicado',
                    'mensaje_error'  => 'Ya existe un socio con esta CURP',
                    'entidad_id'     => $existe['id'],
                ]);
                return false;
            }
        }

        // Normalizar fechas (acepta DD/MM/YYYY, YYYY-MM-DD o vacío)
        $fechainicio = $this->normalizarFecha($registro['fechainicio'] ?? '');
        $fechacanc   = $this->normalizarFecha($registro['fechacanc']   ?? '');

        // Normalizar cambio (flag de cambio de contraseña)
        $cambioVal = trim($registro['cambio'] ?? '1');
        $cambio    = ($cambioVal === '' || $cambioVal === '0') ? 0 : 1;

        // Hash de contraseña si viene en texto plano
        $passRaw  = trim($registro['pass'] ?? '');
        $passHash = '';
        if ($passRaw !== '') {
            $passHash = password_hash($passRaw, PASSWORD_DEFAULT);
        }

        try {
            $this->db->beginTransaction();

            // Generar número de socio de forma atómica
            $ultimoSocio = $this->db->fetch(
                "SELECT MAX(CAST(SUBSTRING(numero_socio, 5) AS UNSIGNED)) as max_num
                 FROM socios
                 WHERE numero_socio LIKE 'SOC-%'
                 FOR UPDATE"
            );
            $nuevoNumero = 'SOC-' . str_pad(($ultimoSocio['max_num'] ?? 0) + 1, 4, '0', STR_PAD_LEFT);

            // Insertar socio con campos SNTE
            $this->db->insert('socios', [
                'numero_socio'   => $nuevoNumero,
                'nombre'         => $nombre,
                'apellido_paterno' => null,
                'apellido_materno' => null,
                'rfc'            => $rfc,
                'curp'           => $curp,
                'telefono'       => trim($registro['telefono'] ?? ''),
                'email'          => trim($registro['correo']   ?? ''),
                'correo'         => trim($registro['correo']   ?? ''),
                'fecha_alta'     => $fechainicio ?: date('Y-m-d'),
                'fecha_baja'     => $fechacanc ?: null,
                'estatus'        => 'activo',
                // Nuevas columnas SNTE
                'enlace'         => trim($registro['enlace']        ?? ''),
                'ofrec'          => trim($registro['ofrec']         ?? ''),
                'dependencia'    => trim($registro['dependencia']   ?? ''),
                'subdependencia' => trim($registro['subdependencia'] ?? ''),
                'direc'          => trim($registro['direc']         ?? ''),
                'dpto'           => trim($registro['dpto']          ?? ''),
                'ofna'           => trim($registro['ofna']          ?? ''),
                'plaza'          => trim($registro['plaza']         ?? ''),
                'homonimia'      => trim($registro['homonimia']     ?? ''),
                'fechainicio'    => $fechainicio ?: null,
                'categoria'      => trim($registro['categoria']     ?? ''),
                'edoplaza'       => trim($registro['edoplaza']      ?? ''),
                'municipio'      => trim($registro['municipio']     ?? ''),
                'znapago'        => trim($registro['znapago']       ?? ''),
                'fechacanc'      => $fechacanc ?: null,
                'region'         => trim($registro['region']        ?? ''),
                'usuario'        => trim($registro['usuario']       ?? '') ?: $rfc,
                'pass'           => $passHash,
                'cambio'         => $cambio,
                'estado'         => strtoupper(trim($registro['estado'] ?? 'ACTIVO')),
            ]);

            $socioId = $this->db->lastInsertId();

            // Crear cuenta de ahorro automáticamente
            $maxCuenta = $this->db->fetch(
                "SELECT MAX(CAST(SUBSTRING(numero_cuenta, 5) AS UNSIGNED)) AS max_num
             FROM cuentas_ahorro WHERE numero_cuenta REGEXP '^AHO-[0-9]+$'");
            $numeroCuenta = 'AHO-' . str_pad(((int)($maxCuenta['max_num'] ?? 0)) + 1, 4, '0', STR_PAD_LEFT);
            $this->db->insert('cuentas_ahorro', [
                'socio_id'      => $socioId,
                'numero_cuenta' => $numeroCuenta,
                'saldo'         => 0,
                'tasa_interes'  => 0.03,
                'fecha_apertura' => date('Y-m-d'),
                'estatus'       => 'activa',
            ]);

            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId,
                'fila'           => $fila,
                'datos_originales' => $datosOriginales,
                'estatus'        => 'exitoso',
                'entidad_id'     => $socioId,
            ]);

            $this->db->commit();
            return true;

        } catch (Exception $e) {
            $this->db->rollBack();
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId,
                'fila'           => $fila,
                'datos_originales' => $datosOriginales,
                'estatus'        => 'error',
                'mensaje_error'  => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Normaliza una cadena de fecha a formato Y-m-d.
     * Acepta YYYY-MM-DD, DD/MM/YYYY y variantes con separadores - / .
     */
    private function normalizarFecha($valor) {
        $valor = trim($valor);
        if ($valor === '' || $valor === '0000-00-00') {
            return null;
        }
        // Intentar con strtotime primero (maneja YYYY-MM-DD directamente)
        if (preg_match('/^\d{4}[-\/\.]\d{2}[-\/\.]\d{2}$/', $valor)) {
            $ts = strtotime(str_replace(['/', '.'], '-', $valor));
            return $ts ? date('Y-m-d', $ts) : null;
        }
        // Formato DD/MM/YYYY o DD-MM-YYYY
        if (preg_match('/^(\d{2})[-\/\.](\d{2})[-\/\.](\d{4})$/', $valor, $m)) {
            $ts = mktime(0, 0, 0, (int)$m[2], (int)$m[1], (int)$m[3]);
            return $ts ? date('Y-m-d', $ts) : null;
        }
        return null;
    }
    
    // =========================================================
    // IMPORTACIÓN DE USUARIOS
    // =========================================================
    
    public function usuarios() {
        $this->requireRole(['administrador', 'programador']);
        
        $errors = [];
        $success = '';
        $importacionId = null;
        $previewData = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            
            $action = $_POST['action'] ?? 'preview';
            
            if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
                if ($action === 'import' && isset($_SESSION['import_usuarios_preview'])) {
                    $resultado = $this->procesarPreviewUsuarios($_SESSION['import_usuarios_preview']);
                    unset($_SESSION['import_usuarios_preview']);
                    if (isset($resultado['error'])) {
                        $errors[] = $resultado['error'];
                    } else {
                        $importacionId = $resultado['importacion_id'];
                        $success = "Archivo procesado: {$resultado['total']} registros encontrados, {$resultado['exitosos']} importados, {$resultado['errores']} con errores";
                    }
                } else {
                    $errors[] = 'Error al subir el archivo';
                }
            } else {
                $archivo = $_FILES['archivo'];
                $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
                
                if (!in_array($extension, ['xlsx', 'xls', 'csv'])) {
                    $errors[] = 'Formato de archivo no válido. Use Excel (.xlsx, .xls) o CSV';
                } elseif ($archivo['size'] > 5 * 1024 * 1024) {
                    $errors[] = 'El archivo es demasiado grande. Máximo 5MB';
                } else {
                    $previewData = $this->previewArchivo($archivo);
                    if (isset($previewData['error'])) {
                        $errors[] = $previewData['error'];
                        $previewData = null;
                    } else {
                        $_SESSION['import_usuarios_preview'] = [
                            'datos' => $previewData['datos'],
                            'nombre_archivo' => $archivo['name']
                        ];
                        $previewData['datos'] = array_slice($previewData['datos'], 0, 10);
                    }
                }
            }
        }
        
        $this->view('importar/usuarios', [
            'pageTitle' => 'Importar Usuarios',
            'errors' => $errors,
            'success' => $success,
            'importacionId' => $importacionId,
            'previewData' => $previewData
        ]);
    }
    
    private function procesarPreviewUsuarios($previewData) {
        $this->db->insert('importaciones', [
            'nombre_archivo' => $previewData['nombre_archivo'],
            'tipo' => 'usuarios',
            'estatus' => 'procesando',
            'usuario_id' => $_SESSION['user_id']
        ]);
        $importacionId = $this->db->lastInsertId();
        
        $datos = $previewData['datos'];
        $total = count($datos);
        $exitosos = 0;
        $errores = 0;
        
        foreach ($datos as $fila => $registro) {
            $resultado = $this->procesarRegistroUsuario($registro, $importacionId, $fila + 2);
            if ($resultado === true) {
                $exitosos++;
            } else {
                $errores++;
            }
        }
        
        $estatus = ($errores === 0) ? 'completado' : (($exitosos > 0) ? 'parcial' : 'error');
        $this->db->update('importaciones', [
            'total_registros' => $total,
            'registros_exitosos' => $exitosos,
            'registros_error' => $errores,
            'estatus' => $estatus,
            'fecha_fin' => date('Y-m-d H:i:s')
        ], 'id = :id', ['id' => $importacionId]);
        
        $this->logAction('IMPORTAR_USUARIOS', "Importación completada: {$exitosos}/{$total} registros", 'importaciones', $importacionId);
        
        return [
            'importacion_id' => $importacionId,
            'total' => $total,
            'exitosos' => $exitosos,
            'errores' => $errores
        ];
    }
    
    private function procesarRegistroUsuario($registro, $importacionId, $fila) {
        $nombre   = trim($registro['nombre'] ?? '');
        $email    = trim($registro['email'] ?? $registro['correo'] ?? '');
        $password = trim($registro['password'] ?? $registro['contrasena'] ?? $registro['contraseña'] ?? '');
        $rol      = strtolower(trim($registro['rol'] ?? 'consulta'));
        $telefono = trim($registro['telefono'] ?? '');
        $activo   = isset($registro['activo']) ? (int)(bool)$registro['activo'] : 1;
        
        $datosOriginales = json_encode($registro);
        
        $rolesValidos = ['administrador','presidencia','tesoreria','contabilidad','socios','ahorro',
                         'creditos','nomina','cobranza','auditoria','operativo','consulta','cliente','programador'];
        
        if (empty($nombre)) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => 'El nombre es requerido'
            ]);
            return false;
        }
        
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => 'El correo electrónico es inválido o está vacío'
            ]);
            return false;
        }
        
        if (empty($password) || strlen($password) < 6) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => 'La contraseña debe tener al menos 6 caracteres'
            ]);
            return false;
        }
        
        if (!in_array($rol, $rolesValidos)) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => "Rol inválido: '{$rol}'"
            ]);
            return false;
        }
        
        // Verificar email único
        $existe = $this->db->fetch("SELECT id FROM usuarios WHERE email = :email", ['email' => $email]);
        if ($existe) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'duplicado',
                'mensaje_error' => 'Ya existe un usuario con este correo',
                'entidad_id' => $existe['id']
            ]);
            return false;
        }
        
        try {
            $userId = $this->db->insert('usuarios', [
                'nombre'   => $nombre,
                'email'    => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'rol'      => $rol,
                'telefono' => $telefono ?: null,
                'activo'   => $activo,
                'requiere_cambio_password' => 1
            ]);
            
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'exitoso',
                'entidad_id' => $userId
            ]);
            return true;
            
        } catch (Exception $e) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => $e->getMessage()
            ]);
            return false;
        }
    }
    
    // =========================================================
    // IMPORTACIÓN DE TRANSACCIONES (MOVIMIENTOS DE AHORRO)
    // =========================================================
    
    public function transacciones() {
        $this->requireRole(['administrador', 'operativo', 'programador']);
        
        $errors = [];
        $success = '';
        $importacionId = null;
        $previewData = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            
            $action = $_POST['action'] ?? 'preview';
            
            if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
                if ($action === 'import' && isset($_SESSION['import_transacciones_preview'])) {
                    $resultado = $this->procesarPreviewTransacciones($_SESSION['import_transacciones_preview']);
                    unset($_SESSION['import_transacciones_preview']);
                    if (isset($resultado['error'])) {
                        $errors[] = $resultado['error'];
                    } else {
                        $importacionId = $resultado['importacion_id'];
                        $success = "Archivo procesado: {$resultado['total']} registros encontrados, {$resultado['exitosos']} importados, {$resultado['errores']} con errores";
                    }
                } else {
                    $errors[] = 'Error al subir el archivo';
                }
            } else {
                $archivo = $_FILES['archivo'];
                $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
                
                if (!in_array($extension, ['xlsx', 'xls', 'csv'])) {
                    $errors[] = 'Formato de archivo no válido. Use Excel (.xlsx, .xls) o CSV';
                } elseif ($archivo['size'] > 5 * 1024 * 1024) {
                    $errors[] = 'El archivo es demasiado grande. Máximo 5MB';
                } else {
                    $previewData = $this->previewArchivo($archivo);
                    if (isset($previewData['error'])) {
                        $errors[] = $previewData['error'];
                        $previewData = null;
                    } else {
                        $_SESSION['import_transacciones_preview'] = [
                            'datos' => $previewData['datos'],
                            'nombre_archivo' => $archivo['name']
                        ];
                        $previewData['datos'] = array_slice($previewData['datos'], 0, 10);
                    }
                }
            }
        }
        
        $this->view('importar/transacciones', [
            'pageTitle' => 'Importar Transacciones',
            'errors' => $errors,
            'success' => $success,
            'importacionId' => $importacionId,
            'previewData' => $previewData
        ]);
    }
    
    private function procesarPreviewTransacciones($previewData) {
        $this->db->insert('importaciones', [
            'nombre_archivo' => $previewData['nombre_archivo'],
            'tipo' => 'transacciones',
            'estatus' => 'procesando',
            'usuario_id' => $_SESSION['user_id']
        ]);
        $importacionId = $this->db->lastInsertId();
        
        $datos = $previewData['datos'];
        $total = count($datos);
        $exitosos = 0;
        $errores = 0;
        
        foreach ($datos as $fila => $registro) {
            $resultado = $this->procesarRegistroTransaccion($registro, $importacionId, $fila + 2);
            if ($resultado === true) {
                $exitosos++;
            } else {
                $errores++;
            }
        }
        
        $estatus = ($errores === 0) ? 'completado' : (($exitosos > 0) ? 'parcial' : 'error');
        $this->db->update('importaciones', [
            'total_registros' => $total,
            'registros_exitosos' => $exitosos,
            'registros_error' => $errores,
            'estatus' => $estatus,
            'fecha_fin' => date('Y-m-d H:i:s')
        ], 'id = :id', ['id' => $importacionId]);
        
        $this->logAction('IMPORTAR_TRANSACCIONES', "Importación completada: {$exitosos}/{$total} registros", 'importaciones', $importacionId);
        
        return [
            'importacion_id' => $importacionId,
            'total' => $total,
            'exitosos' => $exitosos,
            'errores' => $errores
        ];
    }
    
    private function procesarRegistroTransaccion($registro, $importacionId, $fila) {
        $numeroSocio = strtoupper(trim($registro['numero_socio'] ?? $registro['socio'] ?? ''));
        $tipo        = strtolower(trim($registro['tipo'] ?? ''));
        $monto       = trim($registro['monto'] ?? '');
        $fecha       = trim($registro['fecha'] ?? date('Y-m-d'));
        $concepto    = trim($registro['concepto'] ?? '');
        $referencia  = trim($registro['referencia'] ?? '');
        
        $datosOriginales = json_encode($registro);
        $tiposValidos = ['aportacion', 'retiro', 'interes', 'ajuste'];
        
        if (empty($numeroSocio)) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => 'El número de socio es requerido'
            ]);
            return false;
        }
        
        if (!in_array($tipo, $tiposValidos)) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => "Tipo de transacción inválido: '{$tipo}'. Use: " . implode(', ', $tiposValidos)
            ]);
            return false;
        }
        
        if (!is_numeric($monto) || (float)$monto <= 0) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => 'El monto debe ser un número positivo'
            ]);
            return false;
        }
        
        $monto = (float)$monto;
        
        // Buscar socio
        $socio = $this->db->fetch("SELECT id FROM socios WHERE numero_socio = :ns", ['ns' => $numeroSocio]);
        if (!$socio) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => "No se encontró el socio con número: {$numeroSocio}"
            ]);
            return false;
        }
        
        // Buscar cuenta de ahorro
        $cuenta = $this->db->fetch(
            "SELECT id, saldo FROM cuentas_ahorro WHERE socio_id = :sid AND estatus = 'activa' LIMIT 1",
            ['sid' => $socio['id']]
        );
        if (!$cuenta) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => "El socio {$numeroSocio} no tiene una cuenta de ahorro activa"
            ]);
            return false;
        }
        
        // Verificar saldo suficiente en retiros
        if ($tipo === 'retiro' && (float)$cuenta['saldo'] < $monto) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => "Saldo insuficiente para el retiro (saldo actual: {$cuenta['saldo']})"
            ]);
            return false;
        }
        
        try {
            $this->db->beginTransaction();
            
            $saldoAnterior = (float)$cuenta['saldo'];
            $saldoNuevo = in_array($tipo, ['aportacion', 'interes', 'ajuste'])
                ? $saldoAnterior + $monto
                : $saldoAnterior - $monto;
            
            // Parsear fecha
            $fechaTs = strtotime($fecha);
            $fechaFormateada = ($fechaTs !== false) ? date('Y-m-d', $fechaTs) : date('Y-m-d');
            
            $movimientoId = $this->db->insert('movimientos_ahorro', [
                'cuenta_id'      => $cuenta['id'],
                'tipo'           => $tipo,
                'monto'          => $monto,
                'saldo_anterior' => $saldoAnterior,
                'saldo_nuevo'    => $saldoNuevo,
                'concepto'       => $concepto ?: "Importación: {$tipo}",
                'referencia'     => $referencia,
                'origen'         => 'sistema',
                'usuario_id'     => $_SESSION['user_id'],
                'fecha'          => $fechaFormateada . ' 00:00:00'
            ]);
            
            $this->db->update('cuentas_ahorro',
                ['saldo' => $saldoNuevo],
                'id = :id',
                ['id' => $cuenta['id']]
            );
            
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'exitoso',
                'entidad_id' => $movimientoId
            ]);
            
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            $this->db->rollBack();
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => $e->getMessage()
            ]);
            return false;
        }
    }
    
    // =========================================================
    // IMPORTACIÓN DE PAGOS DE CRÉDITO
    // =========================================================
    
    public function pagos() {
        $this->requireRole(['administrador', 'nomina', 'operativo', 'programador']);
        
        $errors = [];
        $success = '';
        $importacionId = null;
        $previewData = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            
            $action = $_POST['action'] ?? 'preview';
            
            if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
                if ($action === 'import' && isset($_SESSION['import_pagos_preview'])) {
                    $resultado = $this->procesarPreviewPagos($_SESSION['import_pagos_preview']);
                    unset($_SESSION['import_pagos_preview']);
                    if (isset($resultado['error'])) {
                        $errors[] = $resultado['error'];
                    } else {
                        $importacionId = $resultado['importacion_id'];
                        $success = "Archivo procesado: {$resultado['total']} registros encontrados, {$resultado['exitosos']} importados, {$resultado['errores']} con errores";
                    }
                } else {
                    $errors[] = 'Error al subir el archivo';
                }
            } else {
                $archivo = $_FILES['archivo'];
                $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
                
                if (!in_array($extension, ['xlsx', 'xls', 'csv'])) {
                    $errors[] = 'Formato de archivo no válido. Use Excel (.xlsx, .xls) o CSV';
                } elseif ($archivo['size'] > 5 * 1024 * 1024) {
                    $errors[] = 'El archivo es demasiado grande. Máximo 5MB';
                } else {
                    $previewData = $this->previewArchivo($archivo);
                    if (isset($previewData['error'])) {
                        $errors[] = $previewData['error'];
                        $previewData = null;
                    } else {
                        $_SESSION['import_pagos_preview'] = [
                            'datos' => $previewData['datos'],
                            'nombre_archivo' => $archivo['name']
                        ];
                        $previewData['datos'] = array_slice($previewData['datos'], 0, 10);
                    }
                }
            }
        }
        
        $this->view('importar/pagos', [
            'pageTitle' => 'Importar Pagos de Crédito',
            'errors' => $errors,
            'success' => $success,
            'importacionId' => $importacionId,
            'previewData' => $previewData
        ]);
    }
    
    private function procesarPreviewPagos($previewData) {
        $this->db->insert('importaciones', [
            'nombre_archivo' => $previewData['nombre_archivo'],
            'tipo' => 'pagos',
            'estatus' => 'procesando',
            'usuario_id' => $_SESSION['user_id']
        ]);
        $importacionId = $this->db->lastInsertId();
        
        $datos = $previewData['datos'];
        $total = count($datos);
        $exitosos = 0;
        $errores = 0;
        
        foreach ($datos as $fila => $registro) {
            $resultado = $this->procesarRegistroPago($registro, $importacionId, $fila + 2);
            if ($resultado === true) {
                $exitosos++;
            } else {
                $errores++;
            }
        }
        
        $estatus = ($errores === 0) ? 'completado' : (($exitosos > 0) ? 'parcial' : 'error');
        $this->db->update('importaciones', [
            'total_registros' => $total,
            'registros_exitosos' => $exitosos,
            'registros_error' => $errores,
            'estatus' => $estatus,
            'fecha_fin' => date('Y-m-d H:i:s')
        ], 'id = :id', ['id' => $importacionId]);
        
        $this->logAction('IMPORTAR_PAGOS', "Importación completada: {$exitosos}/{$total} registros", 'importaciones', $importacionId);
        
        return [
            'importacion_id' => $importacionId,
            'total' => $total,
            'exitosos' => $exitosos,
            'errores' => $errores
        ];
    }
    
    private function procesarRegistroPago($registro, $importacionId, $fila) {
        $numeroSocio = strtoupper(trim($registro['numero_socio'] ?? $registro['socio'] ?? ''));
        $monto       = trim($registro['monto'] ?? '');
        $fechaPago   = trim($registro['fecha_pago'] ?? $registro['fecha'] ?? date('Y-m-d'));
        $metodoPago  = strtolower(trim($registro['metodo_pago'] ?? $registro['origen'] ?? 'ventanilla'));
        $referencia  = trim($registro['referencia'] ?? '');
        $observaciones = trim($registro['observaciones'] ?? '');
        
        $datosOriginales = json_encode($registro);
        $origenesValidos = ['ventanilla', 'nomina', 'transferencia'];
        
        if (empty($numeroSocio)) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => 'El número de socio es requerido'
            ]);
            return false;
        }
        
        if (!is_numeric($monto) || (float)$monto <= 0) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => 'El monto debe ser un número positivo'
            ]);
            return false;
        }
        
        $monto = (float)$monto;
        if (!in_array($metodoPago, $origenesValidos)) {
            $metodoPago = 'ventanilla';
        }
        
        // Buscar socio
        $socio = $this->db->fetch("SELECT id FROM socios WHERE numero_socio = :ns", ['ns' => $numeroSocio]);
        if (!$socio) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => "No se encontró el socio con número: {$numeroSocio}"
            ]);
            return false;
        }
        
        // Buscar crédito activo del socio
        $credito = $this->db->fetch(
            "SELECT id, saldo_actual, pagos_realizados FROM creditos
             WHERE socio_id = :sid AND estatus IN ('activo','formalizado')
             ORDER BY fecha_formalizacion DESC LIMIT 1",
            ['sid' => $socio['id']]
        );
        if (!$credito) {
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => "El socio {$numeroSocio} no tiene un crédito activo"
            ]);
            return false;
        }
        
        try {
            $this->db->beginTransaction();
            
            $fechaTs = strtotime($fechaPago);
            $fechaFormateada = ($fechaTs !== false) ? date('Y-m-d', $fechaTs) : date('Y-m-d');
            
            $tieneCuotas = $this->db->fetch(
                "SELECT id FROM amortizacion WHERE credito_id = :cid LIMIT 1", ['cid' => $credito['id']]
            );
            
            if ($tieneCuotas) {
                $pendiente = saldoCuotas($this->db, $credito['id']);
                if ($monto > $pendiente) {
                    throw new Exception('El monto supera lo que falta por pagar (' . number_format($pendiente, 2) . ')');
                }
                $resultado = aplicarPagoCredito($this->db, $credito['id'], $monto, [
                    'origen' => $metodoPago, 'referencia' => $referencia, 'fecha' => $fechaFormateada,
                    'usuario_id' => $_SESSION['user_id'], 'observaciones' => $observaciones
                ]);
                $pagoId = $resultado['pagos'][0] ?? null;
            } else {
                // Crédito sin tabla de amortización: solo se descuenta del saldo
                $pagoId = $this->db->insert('pagos_credito', [
                    'credito_id' => $credito['id'], 'monto' => $monto,
                    'fecha_pago' => $fechaFormateada . ' 00:00:00', 'origen' => $metodoPago,
                    'referencia' => $referencia, 'usuario_id' => $_SESSION['user_id'],
                    'observaciones' => $observaciones
                ]);
                $nuevoSaldo = max(0, (float)$credito['saldo_actual'] - $monto);
                $updateData = ['saldo_actual' => $nuevoSaldo, 'pagos_realizados' => (int)$credito['pagos_realizados'] + 1];
                if ($nuevoSaldo <= 0) {
                    $updateData['estatus'] = 'liquidado';
                    $updateData['fecha_ultimo_pago'] = $fechaFormateada;
                }
                $this->db->update('creditos', $updateData, 'id = :id', ['id' => $credito['id']]);
            }
            
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'exitoso',
                'entidad_id' => $pagoId
            ]);
            
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            $this->db->rollBack();
            $this->db->insert('importaciones_detalle', [
                'importacion_id' => $importacionId, 'fila' => $fila,
                'datos_originales' => $datosOriginales, 'estatus' => 'error',
                'mensaje_error' => $e->getMessage()
            ]);
            return false;
        }
    }
}
