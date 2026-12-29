<?php
/**
 * Controlador de Cartera y Cobranza
 * Sistema de Gestión Integral de Caja de Ahorros
 */

require_once CORE_PATH . '/Controller.php';

class CarteraController extends Controller {
    
    public function __construct($params = []) {
        parent::__construct($params);
        $this->requireAuth();
        
        // El rol 'socios' solo entra a las pantallas que ya filtran sus propios datos
        $accion = $this->params['action'] ?? 'index';
        if (self::esAfiliado() && in_array($accion, ['index', 'vencida', 'mora', 'exportar'])) {
            return;
        }
        $this->requireModulo('cartera');
    }
    
    public function index() {
        $this->requireAuth();
        
        // Users with 'socios' role may only view their own credit portfolio
        $socioId = null;
        if (self::esAfiliado()) {
            $socioId = $this->getSocioIdForCurrentUser();
            if (!$socioId) {
                $this->setFlash('error', 'No tienes créditos vinculados a tu usuario');
                $this->redirect('dashboard');
            }
        }
        
        // Estadísticas de cartera
        $stats = $this->getStats($socioId);
        
        // Cartera general (filtered for socios role)
        $carteraCondition = 'c.estatus IN (\'activo\', \'formalizado\')';
        $carteraParams = [];
        if ($socioId) {
            $carteraCondition .= ' AND c.socio_id = :socio_id';
            $carteraParams['socio_id'] = $socioId;
        }
        $cartera = $this->db->fetchAll(
            "SELECT c.*, tc.nombre as tipo_credito,
                    s.numero_socio, s.nombre, s.apellido_paterno, s.apellido_materno,
                    (SELECT COUNT(*) FROM amortizacion WHERE credito_id = c.id AND 
                        (estatus = 'vencido' OR (estatus IN ('pendiente','parcial') AND fecha_vencimiento < CURDATE()))) as pagos_vencidos
             FROM creditos c
             JOIN socios s ON c.socio_id = s.id
             JOIN tipos_credito tc ON c.tipo_credito_id = tc.id
             WHERE {$carteraCondition}
             ORDER BY pagos_vencidos DESC, c.saldo_actual DESC
             LIMIT 50",
            $carteraParams
        );
        
        $this->view('cartera/index', [
            'pageTitle' => 'Cartera de Créditos',
            'cartera' => $cartera,
            'stats' => $stats
        ]);
    }
    
    public function vencida() {
        $this->requireAuth();
        
        // Users with 'socios' role may only view their own overdue payments
        if (self::esAfiliado()) {
            $this->redirect('cartera');
        }
        
        $rangoFilter = $_GET['rango'] ?? '';
        
        $conditions = "(a.estatus = 'vencido' OR (a.estatus IN ('pendiente','parcial') AND a.fecha_vencimiento < CURDATE()))";
        
        if ($rangoFilter === '1-30') {
            $conditions .= " AND DATEDIFF(CURDATE(), a.fecha_vencimiento) BETWEEN 1 AND 30";
        } elseif ($rangoFilter === '31-60') {
            $conditions .= " AND DATEDIFF(CURDATE(), a.fecha_vencimiento) BETWEEN 31 AND 60";
        } elseif ($rangoFilter === '61-90') {
            $conditions .= " AND DATEDIFF(CURDATE(), a.fecha_vencimiento) BETWEEN 61 AND 90";
        } elseif ($rangoFilter === '90+') {
            $conditions .= " AND DATEDIFF(CURDATE(), a.fecha_vencimiento) > 90";
        }
        
        $vencida = $this->db->fetchAll(
            "SELECT c.id as credito_id, c.numero_credito, c.saldo_actual,
                    s.id as socio_id, s.numero_socio, s.nombre, s.apellido_paterno, 
                    s.telefono, s.celular, s.email,
                    a.numero_pago, a.fecha_vencimiento, a.monto_total,
                    DATEDIFF(CURDATE(), a.fecha_vencimiento) as dias_vencido,
                    tc.nombre as tipo_credito
             FROM amortizacion a
             JOIN creditos c ON a.credito_id = c.id
             JOIN socios s ON c.socio_id = s.id
             JOIN tipos_credito tc ON c.tipo_credito_id = tc.id
             WHERE {$conditions} AND c.estatus IN ('activo', 'formalizado')
             ORDER BY dias_vencido DESC"
        );
        
        // Agrupar por rango
        $porRango = [
            '1-30' => 0,
            '31-60' => 0,
            '61-90' => 0,
            '90+' => 0
        ];
        $montosPorRango = [
            '1-30' => 0,
            '31-60' => 0,
            '61-90' => 0,
            '90+' => 0
        ];
        
        foreach ($vencida as $item) {
            $dias = $item['dias_vencido'];
            if ($dias <= 30) {
                $porRango['1-30']++;
                $montosPorRango['1-30'] += $item['monto_total'];
            } elseif ($dias <= 60) {
                $porRango['31-60']++;
                $montosPorRango['31-60'] += $item['monto_total'];
            } elseif ($dias <= 90) {
                $porRango['61-90']++;
                $montosPorRango['61-90'] += $item['monto_total'];
            } else {
                $porRango['90+']++;
                $montosPorRango['90+'] += $item['monto_total'];
            }
        }
        
        $this->view('cartera/vencida', [
            'pageTitle' => 'Cartera Vencida',
            'vencida' => $vencida,
            'porRango' => $porRango,
            'montosPorRango' => $montosPorRango,
            'rangoFilter' => $rangoFilter
        ]);
    }
    
    public function mora() {
        $this->requireAuth();
        
        // Users with 'socios' role may not access the mora listing
        if (self::esAfiliado()) {
            $this->redirect('cartera');
        }
        
        // Socios en mora con datos de contacto
        $mora = $this->db->fetchAll(
            "SELECT s.id, s.numero_socio, s.nombre, s.apellido_paterno, s.apellido_materno,
                    s.telefono, s.celular, s.email, s.direccion,
                    COUNT(DISTINCT c.id) as creditos_mora,
                    SUM(a.monto_total - COALESCE(a.monto_pagado, 0)) as monto_adeudado,
                    MAX(DATEDIFF(CURDATE(), a.fecha_vencimiento)) as max_dias_vencido
             FROM socios s
             JOIN creditos c ON s.id = c.socio_id
             JOIN amortizacion a ON c.id = a.credito_id
             WHERE c.estatus IN ('activo', 'formalizado')
               AND (a.estatus = 'vencido' OR (a.estatus IN ('pendiente','parcial') AND a.fecha_vencimiento < CURDATE()))
             GROUP BY s.id
             ORDER BY max_dias_vencido DESC, monto_adeudado DESC"
        );
        
        $this->view('cartera/mora', [
            'pageTitle' => 'Socios en Mora',
            'mora' => $mora
        ]);
    }
    
    public function exportar() {
        $this->requireAuth();
        
        // Users with 'socios' role may not export portfolio data
        if (self::esAfiliado()) {
            $this->redirect('cartera');
        }
        
        $tipo = ($_GET['tipo'] ?? '') === 'vencida' ? 'vencida' : 'cartera';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $tipo . '_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        
        // BOM para Excel
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        if ($tipo === 'vencida') {
            fputcsv($output, ['No. Crédito', 'Socio', 'Teléfono', 'Celular', 'Email', 'Pago #', 'Vencimiento', 'Monto', 'Días Vencido']);
            
            $vencida = $this->db->fetchAll(
                "SELECT c.numero_credito, CONCAT(s.nombre, ' ', s.apellido_paterno) as socio,
                        s.telefono, s.celular, s.email,
                        a.numero_pago, a.fecha_vencimiento, a.monto_total - COALESCE(a.monto_pagado, 0) as falta,
                        DATEDIFF(CURDATE(), a.fecha_vencimiento) as dias_vencido
                 FROM amortizacion a
                 JOIN creditos c ON a.credito_id = c.id
                 JOIN socios s ON c.socio_id = s.id
                 WHERE (a.estatus = 'vencido' OR (a.estatus IN ('pendiente','parcial') AND a.fecha_vencimiento < CURDATE()))
                   AND c.estatus IN ('activo', 'formalizado')
                 ORDER BY dias_vencido DESC"
            );
            
            foreach ($vencida as $row) {
                fputcsv($output, array_map('celdaSegura', [
                    $row['numero_credito'],
                    $row['socio'],
                    $row['telefono'],
                    $row['celular'],
                    $row['email'],
                    $row['numero_pago'],
                    $row['fecha_vencimiento'],
                    $row['falta'],
                    $row['dias_vencido']
                ]));
            }
        } else {
            fputcsv($output, ['No. Crédito', 'Socio', 'Tipo', 'Monto Autorizado', 'Saldo Actual', 'Pagos Realizados', 'Estatus']);
            
            $cartera = $this->db->fetchAll(
                "SELECT c.numero_credito, CONCAT(s.nombre, ' ', s.apellido_paterno) as socio,
                        tc.nombre as tipo, c.monto_autorizado, c.saldo_actual, 
                        c.pagos_realizados, c.plazo_meses, c.estatus
                 FROM creditos c
                 JOIN socios s ON c.socio_id = s.id
                 JOIN tipos_credito tc ON c.tipo_credito_id = tc.id
                 WHERE c.estatus IN ('activo', 'formalizado')
                 ORDER BY c.saldo_actual DESC"
            );
            
            foreach ($cartera as $row) {
                fputcsv($output, array_map('celdaSegura', [
                    $row['numero_credito'],
                    $row['socio'],
                    $row['tipo'],
                    $row['monto_autorizado'],
                    $row['saldo_actual'],
                    $row['pagos_realizados'] . '/' . $row['plazo_meses'],
                    ucfirst($row['estatus'])
                ]));
            }
        }
        
        fclose($output);
        exit;
    }
    
    private function getStats($socioId = null) {
        $creditoParams = [];
        $creditoCondition = "estatus IN ('activo', 'formalizado')";
        if ($socioId) {
            $creditoCondition .= ' AND socio_id = :socio_id';
            $creditoParams['socio_id'] = $socioId;
        }
        
        $amortParams = [];
        $amortCondition = "c.estatus IN ('activo', 'formalizado')";
        if ($socioId) {
            $amortCondition .= ' AND c.socio_id = :socio_id';
            $amortParams['socio_id'] = $socioId;
        }
        
        $carteraTotal = $this->db->fetch(
            "SELECT COALESCE(SUM(saldo_actual), 0) as total FROM creditos WHERE {$creditoCondition}",
            $creditoParams
        )['total'];
        
        $carteraVencida = $this->db->fetch(
            "SELECT COALESCE(SUM(a.monto_total - COALESCE(a.monto_pagado, 0)), 0) as total 
             FROM amortizacion a
             JOIN creditos c ON a.credito_id = c.id
             WHERE (a.estatus = 'vencido' OR (a.estatus IN ('pendiente','parcial') AND a.fecha_vencimiento < CURDATE()))
               AND {$amortCondition}",
            $amortParams
        )['total'];
        
        $creditosActivos = $this->db->fetch(
            "SELECT COUNT(*) as total FROM creditos WHERE {$creditoCondition}",
            $creditoParams
        )['total'];
        
        $moraSocioCondition = "c.estatus IN ('activo', 'formalizado') AND (a.estatus = 'vencido' OR (a.estatus IN ('pendiente','parcial') AND a.fecha_vencimiento < CURDATE()))";
        $moraSocioParams = [];
        if ($socioId) {
            $moraSocioCondition .= ' AND s.id = :socio_id';
            $moraSocioParams['socio_id'] = $socioId;
        }
        $sociosMora = $this->db->fetch(
            "SELECT COUNT(DISTINCT s.id) as total
             FROM socios s
             JOIN creditos c ON s.id = c.socio_id
             JOIN amortizacion a ON c.id = a.credito_id
             WHERE {$moraSocioCondition}",
            $moraSocioParams
        )['total'];
        
        return [
            'carteraTotal' => $carteraTotal,
            'carteraVencida' => $carteraVencida,
            'creditosActivos' => $creditosActivos,
            'sociosMora' => $sociosMora,
            'porcentajeVencida' => $carteraTotal > 0 ? round(($carteraVencida / $carteraTotal) * 100, 2) : 0
        ];
    }
    
    /**
     * Aplicación de pagos y abonos
     */
    public function aplicarPago() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            try {
                $credito_id = $_POST['credito_id'] ?? null;
                $monto = $_POST['monto'] ?? 0;
                $fecha_pago = $_POST['fecha_pago'] ?? date('Y-m-d');
                $tipo_pago = $_POST['tipo_pago'] ?? 'efectivo';
                
                if (!$credito_id || $monto <= 0) {
                    throw new Exception('Datos incompletos o inválidos');
                }
                
                if ($monto > saldoCuotas($this->db, $credito_id)) {
                    throw new Exception('El monto supera lo que falta por pagar');
                }
                
                $this->db->beginTransaction();
                try {
                    aplicarPagoCredito($this->db, $credito_id, $monto, [
                        'origen' => $tipo_pago, 'fecha' => $fecha_pago, 'usuario_id' => $_SESSION['user_id']
                    ]);
                    $this->db->commit();
                } catch (Exception $e) {
                    $this->db->rollBack();
                    throw $e;
                }
                
                $this->logAction(
                    'aplicar_pago',
                    "Pago aplicado al crédito #$credito_id por $" . number_format($monto, 2),
                    'creditos',
                    $credito_id
                );
                
                $this->jsonResponse(['success' => true, 'message' => 'Pago aplicado correctamente']);
            } catch (Exception $e) {
                $this->jsonResponse(['success' => false, 'message' => $e->getMessage()], 400);
            }
        }
    }
    
    /**
     * Control de carteras vigentes
     */
    public function vigente() {
        $this->requireAuth();
        
        $vigente = $this->db->fetchAll(
            "SELECT c.*, tc.nombre as tipo_credito,
                    s.numero_socio, s.nombre, s.apellido_paterno, s.apellido_materno,
                    (SELECT COUNT(*) FROM amortizacion WHERE credito_id = c.id AND estatus = 'pagado') as pagos_realizados,
                    (SELECT COUNT(*) FROM amortizacion WHERE credito_id = c.id) as total_pagos
             FROM creditos c
             JOIN socios s ON c.socio_id = s.id
             JOIN tipos_credito tc ON c.tipo_credito_id = tc.id
             WHERE c.estatus IN ('activo', 'formalizado')
             AND c.tipo_cartera = 'vigente'
             ORDER BY c.fecha_formalizacion DESC
             LIMIT 100"
        );
        
        $this->view('cartera/vigente', [
            'pageTitle' => 'Cartera Vigente',
            'vigente' => $vigente
        ]);
    }
    
    /**
     * Generación de estados de cuenta y recibos
     */
    public function estadosCuenta($credito_id = null) {
        if ($credito_id) {
            $credito = $this->db->fetch(
                "SELECT c.*, s.nombre, s.apellido_paterno, s.apellido_materno
                 FROM creditos c
                 JOIN socios s ON c.socio_id = s.id
                 WHERE c.id = ?",
                [$credito_id]
            );
            
            if (!$credito) {
                $this->redirect('/cartera');
                return;
            }
            
            $amortizaciones = $this->db->fetchAll(
                "SELECT * FROM amortizacion WHERE credito_id = ? ORDER BY numero_pago",
                [$credito_id]
            );
            
            $this->view('cartera/estados_cuenta', [
                'pageTitle' => 'Estado de Cuenta',
                'credito' => $credito,
                'amortizaciones' => $amortizaciones
            ]);
        } else {
            $this->redirect('/cartera');
        }
    }
    
    /**
     * Gestión de cartera vencida
     */
    public function gestionVencida() {
        $carteraVencida = $this->db->fetchAll(
            "SELECT c.*, s.nombre, s.apellido_paterno, s.telefono, s.celular,
                    COUNT(a.id) as pagos_vencidos,
                    SUM(a.monto_total - COALESCE(a.monto_pagado, 0)) as monto_vencido,
                    MAX(DATEDIFF(CURDATE(), a.fecha_vencimiento)) as dias_mora_max
             FROM creditos c
             JOIN socios s ON c.socio_id = s.id
             JOIN amortizacion a ON c.id = a.credito_id
             WHERE c.estatus IN ('activo', 'formalizado')
             AND (a.estatus = 'vencido' OR (a.estatus IN ('pendiente','parcial') AND a.fecha_vencimiento < CURDATE()))
             GROUP BY c.id
             ORDER BY dias_mora_max DESC"
        );
        
        $this->view('cartera/gestion_vencida', [
            'pageTitle' => 'Gestión de Cartera Vencida',
            'carteraVencida' => $carteraVencida
        ]);
    }
    
    /**
     * Gestión de prepagos y liquidaciones anticipadas
     */
    public function prepagos() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            try {
                $credito_id = $_POST['credito_id'] ?? null;
                $monto_prepago = $_POST['monto_prepago'] ?? 0;
                $tipo = $_POST['tipo'] ?? 'parcial';
                
                if (!$credito_id || $monto_prepago <= 0) {
                    throw new Exception('Datos incompletos');
                }
                
                // Registrar liquidación
                $this->db->insert('liquidaciones_credito', [
                    'credito_id' => $credito_id,
                    'tipo' => $tipo,
                    'fecha_liquidacion' => date('Y-m-d'),
                    'saldo_capital' => $monto_prepago,
                    'total_liquidado' => $monto_prepago,
                    'usuario_id' => $_SESSION['user_id']
                ]);
                
                if ($tipo === 'total') {
                    $this->db->update('creditos', [
                        'estatus' => 'liquidado',
                        'saldo_actual' => 0
                    ], 'id = :id', ['id' => $credito_id]);
                }
                
                $this->setFlash('success', 'Prepago registrado correctamente');
                $this->redirect('/cartera/prepagos');
            } catch (Exception $e) {
                $this->setFlash('error', 'Error al registrar prepago');
            }
        }
        
        $prepagos = $this->db->fetchAll(
            "SELECT l.*, c.numero_credito, s.nombre, s.apellido_paterno
             FROM liquidaciones_credito l
             JOIN creditos c ON l.credito_id = c.id
             JOIN socios s ON c.socio_id = s.id
             ORDER BY l.fecha_liquidacion DESC
             LIMIT 100"
        );
        
        $this->view('cartera/prepagos', [
            'pageTitle' => 'Prepagos y Liquidaciones Anticipadas',
            'prepagos' => $prepagos
        ]);
    }
    
    /**
     * Procesamiento de traspasos de cartera
     */
    public function traspasos() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            try {
                $credito_id = $_POST['credito_id'] ?? null;
                $tipo_traspaso = $_POST['tipo_traspaso'] ?? '';
                $motivo = $_POST['motivo'] ?? '';
                
                if (!$credito_id || !$tipo_traspaso) {
                    throw new Exception('Datos incompletos');
                }
                
                $credito = $this->db->fetch("SELECT * FROM creditos WHERE id = ?", [$credito_id]);
                
                // Registrar traspaso
                $this->db->insert('traspasos_cartera', [
                    'credito_id' => $credito_id,
                    'tipo_traspaso' => $tipo_traspaso,
                    'fecha_traspaso' => date('Y-m-d'),
                    'dias_mora' => $credito['dias_mora'] ?? 0,
                    'saldo_vencido' => $credito['saldo_actual'],
                    'motivo' => $motivo,
                    'usuario_id' => $_SESSION['user_id']
                ]);
                
                // Actualizar tipo de cartera
                $nuevo_tipo = ($tipo_traspaso === 'vigente_a_vencida') ? 'vencida' : 'vigente';
                $this->db->update('creditos', [
                    'tipo_cartera' => $nuevo_tipo
                ], 'id = :id', ['id' => $credito_id]);
                
                $this->logAction(
                    'traspaso_cartera',
                    "Traspaso de cartera: $tipo_traspaso para crédito #$credito_id",
                    'traspasos_cartera',
                    $credito_id
                );
                
                $this->setFlash('success', 'Traspaso registrado correctamente');
                $this->redirect('/cartera/traspasos');
            } catch (Exception $e) {
                $this->setFlash('error', 'Error al registrar traspaso');
            }
        }
        
        $traspasos = $this->db->fetchAll(
            "SELECT t.*, c.numero_credito, s.nombre, s.apellido_paterno
             FROM traspasos_cartera t
             JOIN creditos c ON t.credito_id = c.id
             JOIN socios s ON c.socio_id = s.id
             ORDER BY t.fecha_traspaso DESC
             LIMIT 100"
        );
        
        $this->view('cartera/traspasos', [
            'pageTitle' => 'Traspasos de Cartera',
            'traspasos' => $traspasos
        ]);
    }

    /**
     * Detalle imprimible de una liquidación
     */
    public function verLiquidacion($id = null) {
        $liquidacion = $this->db->fetch(
            "SELECT l.*, c.numero_credito, s.numero_socio, s.nombre, s.apellido_paterno, s.apellido_materno,
                    u.nombre as usuario_nombre
             FROM liquidaciones_credito l
             JOIN creditos c ON l.credito_id = c.id
             JOIN socios s ON c.socio_id = s.id
             LEFT JOIN usuarios u ON l.usuario_id = u.id
             WHERE l.id = ?",
            [$id]
        );

        if (!$liquidacion) {
            $this->setFlash('error', 'Liquidación no encontrada');
            $this->redirect('cartera/prepagos');
        }

        $this->view('cobranza/ver_liquidacion', [
            'pageTitle' => 'Detalle de Liquidación',
            'liquidacion' => $liquidacion,
            'volver' => 'cartera/prepagos'
        ]);
    }
}
