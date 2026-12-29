<?php
/**
 * Controlador de Cobranza
 * Gestión de estrategias de cobranza y seguimiento de pagos
 */

require_once CORE_PATH . '/Controller.php';

class CobranzaController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->requireModulo('cobranza');
    }

    /**
     * Vista principal de cobranza
     */
    public function index() {
        // Obtener cartera vencida
        $carteraVencida = $this->db->fetchAll(
            "SELECT c.*, s.nombre, s.apellido_paterno, s.telefono, s.celular,
                    COUNT(a.id) as pagos_vencidos,
                    SUM(a.monto_total - COALESCE(a.monto_pagado, 0)) as monto_vencido,
                    MAX(DATEDIFF(CURDATE(), a.fecha_vencimiento)) as dias_maximo_mora
             FROM creditos c
             JOIN socios s ON c.socio_id = s.id
             JOIN amortizacion a ON c.id = a.credito_id
             WHERE c.estatus IN ('activo', 'formalizado')
             AND (a.estatus = 'vencido' OR (a.estatus IN ('pendiente','parcial') AND a.fecha_vencimiento < CURDATE()))
             GROUP BY c.id
             ORDER BY dias_maximo_mora DESC
             LIMIT 50"
        );
        
        $this->view('cobranza/index', [
            'pageTitle' => 'Cobranza',
            'carteraVencida' => $carteraVencida
        ]);
    }

    /**
     * Administración de estrategias de cobranza
     */
    public function estrategias() {
        $vencidos = $this->db->fetchAll(
            "SELECT MAX(DATEDIFF(CURDATE(), a.fecha_vencimiento)) as dias,
                    SUM(a.monto_total - COALESCE(a.monto_pagado, 0)) as monto
             FROM creditos c
             JOIN amortizacion a ON c.id = a.credito_id
             WHERE c.estatus IN ('activo', 'formalizado')
             AND a.estatus <> 'pagado' AND a.fecha_vencimiento < CURDATE()
             GROUP BY c.id"
        );

        $tramos = array_fill(0, 4, ['creditos' => 0, 'monto' => 0]);
        foreach ($vencidos as $v) {
            $i = $v['dias'] <= 30 ? 0 : ($v['dias'] <= 60 ? 1 : ($v['dias'] <= 90 ? 2 : 3));
            $tramos[$i]['creditos']++;
            $tramos[$i]['monto'] += $v['monto'];
        }

        $this->view('cobranza/estrategias', [
            'pageTitle' => 'Estrategias de Cobranza',
            'tramos' => $tramos
        ]);
    }

    /**
     * Asignación y monitoreo de agentes de cobranza
     */
    public function agentes() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            try {
                $credito_id = $_POST['credito_id'] ?? null;
                $usuario_id = $_POST['usuario_id'] ?? null;
                
                if (!$credito_id || !$usuario_id) {
                    throw new Exception('Datos incompletos');
                }
                
                $agente = $this->db->fetch("SELECT nombre FROM usuarios WHERE id = ?", [$usuario_id]);
                $credito = $this->db->fetch("SELECT observaciones FROM creditos WHERE id = ?", [$credito_id]);
                if (!$agente || !$credito) {
                    throw new Exception('Agente o crédito no encontrado');
                }
                
                // Se agrega la nota sin borrar las observaciones anteriores
                $this->db->update('creditos', $credito_id, [
                    'observaciones' => trim(($credito['observaciones'] ?? '') . "\nAgente de cobranza: " . $agente['nombre'])
                ]);
                
                $this->registrarBitacora(
                    $_SESSION['user_id'],
                    'asignar_agente_cobranza',
                    "Agente de cobranza asignado a crédito #$credito_id",
                    'creditos',
                    $credito_id
                );
                
                $this->setFlash('success', 'Agente asignado correctamente');
            } catch (Exception $e) {
                $this->setFlash('error', 'No se pudo asignar el agente: ' . $e->getMessage());
            }
            $this->redirect('cobranza/agentes');
        }
        
        // Listar créditos vencidos sin asignar
        $creditosVencidos = $this->db->fetchAll(
            "SELECT c.*, s.nombre, s.apellido_paterno,
                    COUNT(a.id) as pagos_vencidos,
                    MAX(DATEDIFF(CURDATE(), a.fecha_vencimiento)) as dias_mora_max,
                    SUM(a.monto_total - COALESCE(a.monto_pagado, 0)) as monto_vencido
             FROM creditos c
             JOIN socios s ON c.socio_id = s.id
             JOIN amortizacion a ON c.id = a.credito_id
             WHERE c.estatus IN ('activo', 'formalizado')
             AND (a.estatus = 'vencido' OR (a.estatus IN ('pendiente','parcial') AND a.fecha_vencimiento < CURDATE()))
             GROUP BY c.id, s.nombre, s.apellido_paterno"
        );
        
        // Listar agentes de cobranza (usuarios operativos)
        $agentes = $this->db->fetchAll(
            "SELECT id, nombre, email FROM usuarios 
             WHERE rol IN ('administrador', 'operativo') AND activo = 1"
        );
        
        $this->view('cobranza/agentes', [
            'pageTitle' => 'Agentes de Cobranza',
            'creditosVencidos' => $creditosVencidos,
            'agentes' => $agentes
        ]);
    }

    /**
     * Seguimiento de compromisos de pago
     */
    public function compromisos() {
        $compromisos = $this->db->fetchAll(
            "SELECT cp.*, c.numero_credito, s.nombre, s.apellido_paterno, s.telefono
             FROM convenios_pago cp
             JOIN creditos c ON cp.credito_id = c.id
             JOIN socios s ON c.socio_id = s.id
             WHERE cp.estatus = 'activo'
             ORDER BY cp.fecha_primer_pago ASC"
        );
        
        $this->view('cobranza/compromisos', [
            'pageTitle' => 'Compromisos de Pago',
            'compromisos' => $compromisos
        ]);
    }

    /**
     * Generación de convenios de pago
     */
    public function convenios($credito_id = null) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            try {
                $credito_id = $_POST['credito_id'] ?? null;
                $fecha_convenio = $_POST['fecha_convenio'] ?? date('Y-m-d');
                $monto_total = $_POST['monto_total'] ?? 0;
                $numero_cuotas = $_POST['numero_cuotas'] ?? 1;
                $fecha_primer_pago = $_POST['fecha_primer_pago'] ?? null;
                $observaciones = $_POST['observaciones'] ?? '';
                
                if (!$credito_id || !$monto_total || !$numero_cuotas) {
                    throw new Exception('Datos incompletos');
                }
                
                $monto_cuota = $monto_total / $numero_cuotas;
                
                $id = $this->db->insert('convenios_pago', [
                    'credito_id' => $credito_id,
                    'fecha_convenio' => $fecha_convenio,
                    'monto_total' => $monto_total,
                    'numero_cuotas' => $numero_cuotas,
                    'monto_cuota' => $monto_cuota,
                    'fecha_primer_pago' => $fecha_primer_pago,
                    'estatus' => 'activo',
                    'usuario_id' => $_SESSION['user_id'],
                    'observaciones' => $observaciones
                ]);
                
                $this->registrarBitacora(
                    $_SESSION['user_id'],
                    'crear_convenio_pago',
                    "Convenio de pago creado para crédito #$credito_id",
                    'convenios_pago',
                    $id
                );
                
                $this->setFlash('success', 'Convenio de pago creado correctamente');
                $this->redirect('/cobranza/convenios');
            } catch (Exception $e) {
                $this->setFlash('error', 'Error al crear convenio: ' . $e->getMessage());
            }
        }
        
        $credito = null;
        if ($credito_id) {
            $credito = $this->db->fetch(
                "SELECT c.*, s.nombre, s.apellido_paterno,
                        SUM(a.monto_total - COALESCE(a.monto_pagado, 0)) as saldo_vencido
                 FROM creditos c
                 JOIN socios s ON c.socio_id = s.id
                 LEFT JOIN amortizacion a ON c.id = a.credito_id 
                    AND (a.estatus = 'vencido' OR (a.estatus IN ('pendiente','parcial') AND a.fecha_vencimiento < CURDATE()))
                 WHERE c.id = ?
                 GROUP BY c.id",
                [$credito_id]
            );
        }
        
        // Listar créditos vencidos para crear convenios
        $creditosVencidos = $this->db->fetchAll(
            "SELECT c.id, c.numero_credito, s.nombre, s.apellido_paterno,
                    COUNT(a.id) as pagos_vencidos,
                    MAX(DATEDIFF(CURDATE(), a.fecha_vencimiento)) as dias_mora_max,
                    SUM(a.monto_total - COALESCE(a.monto_pagado, 0)) as monto_vencido
             FROM creditos c
             JOIN socios s ON c.socio_id = s.id
             JOIN amortizacion a ON c.id = a.credito_id
             WHERE c.estatus IN ('activo', 'formalizado')
             AND (a.estatus = 'vencido' OR (a.estatus IN ('pendiente','parcial') AND a.fecha_vencimiento < CURDATE()))
             GROUP BY c.id, c.numero_credito, s.nombre, s.apellido_paterno"
        );
        
        $this->view('cobranza/convenios', [
            'pageTitle' => 'Convenios de Pago',
            'credito' => $credito,
            'creditosVencidos' => $creditosVencidos
        ]);
    }

    /**
     * Gestión de liquidaciones
     */
    public function liquidaciones() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            try {
                $credito_id = $_POST['credito_id'] ?? null;
                $tipo = $_POST['tipo'] ?? 'total';
                $fecha_liquidacion = $_POST['fecha_liquidacion'] ?? date('Y-m-d');
                $saldo_capital = $_POST['saldo_capital'] ?? 0;
                $intereses_pendientes = $_POST['intereses_pendientes'] ?? 0;
                $descuento = $_POST['descuento'] ?? 0;
                $observaciones = $_POST['observaciones'] ?? '';
                
                if (!$credito_id) {
                    throw new Exception('Datos incompletos');
                }
                
                $total_liquidado = $saldo_capital + $intereses_pendientes - $descuento;
                
                $id = $this->db->insert('liquidaciones_credito', [
                    'credito_id' => $credito_id,
                    'tipo' => $tipo,
                    'fecha_liquidacion' => $fecha_liquidacion,
                    'saldo_capital' => $saldo_capital,
                    'intereses_pendientes' => $intereses_pendientes,
                    'total_liquidado' => $total_liquidado,
                    'descuento' => $descuento,
                    'usuario_id' => $_SESSION['user_id'],
                    'observaciones' => $observaciones
                ]);
                
                // Si es liquidación total, actualizar estatus del crédito
                if ($tipo === 'total') {
                    $this->db->update('creditos', $credito_id, [
                        'estatus' => 'liquidado',
                        'saldo_actual' => 0
                    ]);
                }
                
                $this->registrarBitacora(
                    $_SESSION['user_id'],
                    'liquidar_credito',
                    "Liquidación de crédito #$credito_id - Tipo: $tipo",
                    'liquidaciones_credito',
                    $id
                );
                
                $this->setFlash('success', 'Liquidación registrada correctamente');
                $this->redirect('/cobranza/liquidaciones');
            } catch (Exception $e) {
                $this->setFlash('error', 'Error al registrar liquidación');
            }
        }
        
        $liquidaciones = $this->db->fetchAll(
            "SELECT l.*, c.numero_credito, s.nombre, s.apellido_paterno
             FROM liquidaciones_credito l
             JOIN creditos c ON l.credito_id = c.id
             JOIN socios s ON c.socio_id = s.id
             ORDER BY l.fecha_liquidacion DESC
             LIMIT 100"
        );
        
        $this->view('cobranza/liquidaciones', [
            'pageTitle' => 'Liquidaciones',
            'liquidaciones' => $liquidaciones
        ]);
    }

    /**
     * Reportes de gestión de cobranza
     */
    public function reportes() {
        $fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-d', strtotime('-30 days'));
        $fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-d');
        
        // Estadísticas de cobranza
        $stats = $this->db->fetch(
            "SELECT 
                COUNT(DISTINCT c.id) as total_creditos_mora,
                SUM(a.monto_total - COALESCE(a.monto_pagado, 0)) as monto_total_vencido,
                AVG(DATEDIFF(CURDATE(), a.fecha_vencimiento)) as promedio_dias_mora
             FROM creditos c
             JOIN amortizacion a ON c.id = a.credito_id
             WHERE c.estatus IN ('activo', 'formalizado')
             AND (a.estatus = 'vencido' OR (a.estatus IN ('pendiente','parcial') AND a.fecha_vencimiento < CURDATE()))"
        );
        
        // Convenios activos
        $conveniosActivos = $this->db->fetch(
            "SELECT COUNT(*) as total, SUM(monto_total) as monto_total
             FROM convenios_pago
             WHERE estatus = 'activo'"
        );
        
        $this->view('cobranza/reportes', [
            'pageTitle' => 'Reportes de Cobranza',
            'stats' => $stats,
            'conveniosActivos' => $conveniosActivos,
            'fecha_inicio' => $fecha_inicio,
            'fecha_fin' => $fecha_fin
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
            $this->redirect('cobranza/liquidaciones');
        }

        $this->view('cobranza/ver_liquidacion', [
            'pageTitle' => 'Detalle de Liquidación',
            'liquidacion' => $liquidacion,
            'volver' => 'cobranza/liquidaciones'
        ]);
    }
    
    /** Cuotas vencidas en CSV para abrir en Excel */
    public function exportar() {
        $filas = $this->db->fetchAll(
            "SELECT c.numero_credito, s.numero_socio, CONCAT(s.nombre, ' ', s.apellido_paterno) as socio,
                    s.telefono, s.celular, s.email, COUNT(a.id) as cuotas,
                    SUM(a.monto_total - COALESCE(a.monto_pagado, 0)) as vencido,
                    MAX(DATEDIFF(CURDATE(), a.fecha_vencimiento)) as dias
             FROM amortizacion a
             JOIN creditos c ON a.credito_id = c.id
             JOIN socios s ON c.socio_id = s.id
             WHERE c.estatus IN ('activo', 'formalizado') AND a.estatus <> 'pagado'
                   AND a.fecha_vencimiento < CURDATE()
             GROUP BY c.id, c.numero_credito, s.numero_socio, s.nombre, s.apellido_paterno, s.telefono, s.celular, s.email
             ORDER BY dias DESC"
        );
        descargarCsv('cobranza_' . date('Y-m-d') . '.csv',
            ['No. Crédito', 'No. Socio', 'Socio', 'Teléfono', 'Celular', 'Email', 'Cuotas vencidas', 'Monto vencido', 'Días de atraso'],
            array_map('array_values', $filas));
    }
    
    public function recordatorios() {
        require_once CORE_PATH . '/recordatorios.php';
        $lote = 30;
        $error = '';
        $socios = [];
        
        try {
            $socios = recordatoriosPendientes($this->db);
        } catch (Exception $e) {
            error_log('Recordatorios: ' . $e->getMessage());
            $error = 'No se pudo consultar. Verifica que ya ejecutaste database/update_v2.17.sql.';
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$error) {
            $this->validateCsrf();
            set_time_limit(0);
            $r = enviarRecordatorios($this->db, array_slice($socios, 0, $lote, true), 'sendStyledEmail');
            $this->logAction('RECORDATORIOS_PAGO', "Enviados {$r['enviados']}, fallidos {$r['fallidos']}", 'creditos', null);
            if ($r['fallidos']) {
                $this->setFlash('error', "Enviados {$r['enviados']}, fallidos {$r['fallidos']}: {$r['error']}");
            } else {
                $this->setFlash('success', "Se enviaron {$r['enviados']} recordatorios");
            }
            $this->redirect('cobranza/recordatorios');
        }
        
        $this->view('cobranza/recordatorios', [
            'pageTitle' => 'Recordatorios de pago',
            'socios' => array_slice($socios, 0, 100, true),
            'total' => count($socios),
            'lote' => $lote,
            'error' => $error,
            'puedeEnviar' => in_array($_SESSION['user_role'], self::PERMISOS['cobranza']['editan'])
        ]);
    }
}
