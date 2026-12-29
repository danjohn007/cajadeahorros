<?php
/**
 * Controlador del Portal del Cliente
 * Sistema de Gestión Integral de Caja de Ahorros
 */

require_once CORE_PATH . '/Controller.php';

class ClienteController extends Controller {
    
    private $socioId = null;
    
    public function __construct($params = []) {
        parent::__construct($params);
        $this->requireClienteAuth();
    }
    
    private function requireClienteAuth() {
        $this->requireAuth();
        
        // Verificar que el usuario sea cliente
        if ($_SESSION['user_role'] !== 'cliente') {
            $this->redirect('dashboard');
        }
        
        // Obtener socio vinculado
        $vinculo = $this->db->fetch(
            "SELECT socio_id FROM usuarios_socios WHERE usuario_id = :user_id",
            ['user_id' => $_SESSION['user_id']]
        );
        
        if ($vinculo) {
            $this->socioId = $vinculo['socio_id'];
        }
    }
    
    public function index() {
        if (!$this->socioId) {
            // Verificar si hay solicitud de vinculación pendiente
            $solicitudPendiente = $this->db->fetch(
                "SELECT * FROM solicitudes_vinculacion WHERE usuario_id = :user_id AND estatus IN ('pendiente', 'en_revision') ORDER BY created_at DESC LIMIT 1",
                ['user_id' => $_SESSION['user_id']]
            );
            
            $this->view('cliente/sin_vinculo', [
                'pageTitle' => 'Portal del Cliente',
                'solicitudPendiente' => $solicitudPendiente
            ]);
            return;
        }
        
        // Obtener información del socio
        $socio = $this->db->fetch(
            "SELECT s.*, ut.nombre as unidad_trabajo
             FROM socios s
             LEFT JOIN unidades_trabajo ut ON s.unidad_trabajo_id = ut.id
             WHERE s.id = :id",
            ['id' => $this->socioId]
        );
        
        // Obtener cuenta de ahorro
        $cuentaAhorro = $this->db->fetch(
            "SELECT * FROM cuentas_ahorro WHERE socio_id = :socio_id AND estatus = 'activa'",
            ['socio_id' => $this->socioId]
        );
        
        // Obtener créditos activos
        $creditos = $this->db->fetchAll(
            "SELECT c.*, tc.nombre as tipo_credito
             FROM creditos c
             JOIN tipos_credito tc ON c.tipo_credito_id = tc.id
             WHERE c.socio_id = :socio_id AND c.estatus IN ('activo', 'formalizado')
             ORDER BY c.fecha_formalizacion DESC",
            ['socio_id' => $this->socioId]
        );
        
        // Calcular deuda total
        $deudaTotal = 0;
        foreach ($creditos as $credito) {
            $deudaTotal += $credito['saldo_actual'] ?? 0;
        }
        
        // Obtener pagos vencidos
        $pagosVencidos = $this->db->fetchAll(
            "SELECT a.*, c.numero_credito
             FROM amortizacion a
             JOIN creditos c ON a.credito_id = c.id
             WHERE c.socio_id = :socio_id 
             AND (a.estatus = 'vencido' OR (a.estatus IN ('pendiente','parcial') AND a.fecha_vencimiento < CURDATE()))
             ORDER BY a.fecha_vencimiento ASC",
            ['socio_id' => $this->socioId]
        );
        
        $this->view('cliente/index', [
            'pageTitle' => 'Mi Portal',
            'socio' => $socio,
            'cuentaAhorro' => $cuentaAhorro,
            'creditos' => $creditos,
            'deudaTotal' => $deudaTotal,
            'pagosVencidos' => $pagosVencidos
        ]);
    }
    
    public function cuenta() {
        if (!$this->socioId) {
            $this->redirect('cliente');
        }
        
        // Obtener cuenta de ahorro
        $cuentaAhorro = $this->db->fetch(
            "SELECT * FROM cuentas_ahorro WHERE socio_id = :socio_id AND estatus = 'activa'",
            ['socio_id' => $this->socioId]
        );
        
        if (!$cuentaAhorro) {
            $this->setFlash('warning', 'No tienes cuenta de ahorro activa');
            $this->redirect('cliente');
        }
        
        // Obtener últimos movimientos
        $movimientos = $this->db->fetchAll(
            "SELECT * FROM movimientos_ahorro 
             WHERE cuenta_id = :cuenta_id 
             ORDER BY fecha DESC 
             LIMIT 50",
            ['cuenta_id' => $cuentaAhorro['id']]
        );
        
        $this->view('cliente/cuenta', [
            'pageTitle' => 'Mi Cuenta de Ahorro',
            'cuentaAhorro' => $cuentaAhorro,
            'movimientos' => $movimientos
        ]);
    }
    
    public function creditos() {
        if (!$this->socioId) {
            $this->redirect('cliente');
        }
        
        // Obtener todos los créditos
        $creditos = $this->db->fetchAll(
            "SELECT c.*, tc.nombre as tipo_credito
             FROM creditos c
             JOIN tipos_credito tc ON c.tipo_credito_id = tc.id
             WHERE c.socio_id = :socio_id
             ORDER BY c.fecha_solicitud DESC",
            ['socio_id' => $this->socioId]
        );
        
        $this->view('cliente/creditos', [
            'pageTitle' => 'Mis Créditos',
            'creditos' => $creditos
        ]);
    }
    
    public function credito() {
        if (!$this->socioId) {
            $this->redirect('cliente');
        }
        
        $creditoId = $this->params['id'] ?? 0;
        
        // Verificar que el crédito pertenezca al socio
        $credito = $this->db->fetch(
            "SELECT c.*, tc.nombre as tipo_credito
             FROM creditos c
             JOIN tipos_credito tc ON c.tipo_credito_id = tc.id
             WHERE c.id = :id AND c.socio_id = :socio_id",
            ['id' => $creditoId, 'socio_id' => $this->socioId]
        );
        
        if (!$credito) {
            $this->setFlash('error', 'Crédito no encontrado');
            $this->redirect('cliente/creditos');
        }
        
        // Obtener tabla de amortización
        $amortizacion = $this->db->fetchAll(
            "SELECT * FROM amortizacion WHERE credito_id = :credito_id ORDER BY numero_pago",
            ['credito_id' => $creditoId]
        );
        
        // Obtener pagos realizados
        $pagos = $this->db->fetchAll(
            "SELECT * FROM pagos_credito WHERE credito_id = :credito_id ORDER BY fecha_pago DESC",
            ['credito_id' => $creditoId]
        );
        
        $this->view('cliente/credito_detalle', [
            'pageTitle' => 'Detalle de Crédito',
            'credito' => $credito,
            'amortizacion' => $amortizacion,
            'pagos' => $pagos
        ]);
    }
    
    public function amortizacion() {
        if (!$this->socioId) {
            $this->redirect('cliente');
        }
        
        $creditoId = $this->params['id'] ?? 0;
        
        // Verificar que el crédito pertenezca al socio
        $credito = $this->db->fetch(
            "SELECT c.*, tc.nombre as tipo_credito
             FROM creditos c
             JOIN tipos_credito tc ON c.tipo_credito_id = tc.id
             WHERE c.id = :id AND c.socio_id = :socio_id",
            ['id' => $creditoId, 'socio_id' => $this->socioId]
        );
        
        if (!$credito) {
            $this->setFlash('error', 'Crédito no encontrado');
            $this->redirect('cliente/creditos');
        }
        
        // Obtener tabla de amortización completa
        $amortizacion = $this->db->fetchAll(
            "SELECT * FROM amortizacion WHERE credito_id = :credito_id ORDER BY numero_pago",
            ['credito_id' => $creditoId]
        );
        
        // Calcular totales
        $totalPagado = 0;
        $totalPendiente = 0;
        $totalVencido = 0;
        
        foreach ($amortizacion as $pago) {
            if ($pago['estatus'] === 'pagado') {
                $totalPagado += $pago['monto_total'];
            } elseif ($pago['estatus'] === 'vencido' || ($pago['estatus'] === 'pendiente' && $pago['fecha_vencimiento'] < date('Y-m-d'))) {
                $totalVencido += $pago['monto_total'];
            } else {
                $totalPendiente += $pago['monto_total'];
            }
        }
        
        $this->view('cliente/amortizacion', [
            'pageTitle' => 'Tabla de Amortización',
            'credito' => $credito,
            'amortizacion' => $amortizacion,
            'totalPagado' => $totalPagado,
            'totalPendiente' => $totalPendiente,
            'totalVencido' => $totalVencido
        ]);
    }
    
    public function pagar() {
        if (!$this->socioId) {
            $this->redirect('cliente');
        }
        
        // Obtener créditos activos con saldo
        $creditos = $this->db->fetchAll(
            "SELECT c.*, tc.nombre as tipo_credito,
                    (SELECT SUM(monto_total - COALESCE(monto_pagado, 0)) FROM amortizacion 
                     WHERE credito_id = c.id 
                     AND (estatus = 'vencido' OR (estatus IN ('pendiente','parcial') AND fecha_vencimiento <= CURDATE()))) as monto_vencido
             FROM creditos c
             JOIN tipos_credito tc ON c.tipo_credito_id = tc.id
             WHERE c.socio_id = :socio_id AND c.estatus IN ('activo', 'formalizado') AND c.saldo_actual > 0
             ORDER BY c.numero_credito",
            ['socio_id' => $this->socioId]
        );
        
        // Calcular deuda total
        $deudaTotal = 0;
        foreach ($creditos as $credito) {
            $deudaTotal += $credito['saldo_actual'];
        }
        
        // Obtener pagos vencidos por crédito
        $pagosVencidosPorCredito = [];
        foreach ($creditos as $credito) {
            $pagosVencidosPorCredito[$credito['id']] = $this->db->fetchAll(
                "SELECT * FROM amortizacion 
                 WHERE credito_id = :credito_id 
                 AND (estatus = 'vencido' OR (estatus IN ('pendiente','parcial') AND fecha_vencimiento <= CURDATE()))
                 ORDER BY numero_pago",
                ['credito_id' => $credito['id']]
            );
        }
        
        // Verificar configuración PayPal
        $paypalEnabled = getConfig('paypal_enabled', '0') === '1';
        $paypalClientId = getConfig('paypal_client_id', '');
        
        $this->view('cliente/pagar', [
            'pageTitle' => 'Realizar Pago',
            'creditos' => $creditos,
            'deudaTotal' => $deudaTotal,
            'pagosVencidosPorCredito' => $pagosVencidosPorCredito,
            'paypalEnabled' => PAGOS_EN_LINEA && $paypalEnabled && !empty($paypalClientId)
        ]);
    }
    
    /**
     * Procesar pago PayPal desde el portal del cliente
     */
    public function procesarPago() {
        if (!PAGOS_EN_LINEA) {
            $this->json(['success' => false, 'message' => 'Los pagos en línea no están disponibles por el momento'], 503);
            return;
        }
        
        if (!$this->socioId) {
            $this->json(['success' => false, 'message' => 'No autorizado'], 401);
            return;
        }
        
        // Only accept POST AJAX requests
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Método no permitido'], 405);
            return;
        }
        
        // Get and validate JSON input
        $rawInput = file_get_contents('php://input');
        $data = json_decode($rawInput, true);
        
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
            $this->json(['success' => false, 'message' => 'Datos JSON inválidos']);
            return;
        }
        
        // Validate CSRF token
        $csrfToken = $data['csrf_token'] ?? '';
        if (empty($csrfToken) || !$this->verifyCsrfToken($csrfToken)) {
            $this->json(['success' => false, 'message' => 'Token de seguridad inválido'], 403);
            return;
        }
        
        $numeroCredito = $this->sanitize($data['credito'] ?? '');
        $monto = (float)($data['monto'] ?? 0);
        $tipo = $this->sanitize($data['tipo'] ?? '');
        $paypalOrderId = $this->sanitize($data['paypal_order_id'] ?? '');
        $payerEmail = filter_var($data['payer_email'] ?? '', FILTER_SANITIZE_EMAIL);
        $transactionId = $this->sanitize($data['transaction_id'] ?? '');
        
        // Validate required fields
        if (empty($numeroCredito) || $monto <= 0 || empty($paypalOrderId) || empty($transactionId)) {
            $this->json(['success' => false, 'message' => 'Datos incompletos']);
            return;
        }
        
        // Validate tipo
        if (!in_array($tipo, ['vencido', 'total'])) {
            $this->json(['success' => false, 'message' => 'Tipo de pago inválido']);
            return;
        }
        
        // Verify the credit belongs to the current socio
        $credito = $this->db->fetch(
            "SELECT * FROM creditos WHERE numero_credito = :numero AND socio_id = :socio_id AND estatus = 'activo'",
            ['numero' => $numeroCredito, 'socio_id' => $this->socioId]
        );
        
        if (!$credito) {
            $this->json(['success' => false, 'message' => 'Crédito no encontrado']);
            return;
        }
        
        try {
            $this->db->beginTransaction();
            
            // Si solo paga lo vencido, las cuotas vencidas van primero (ya son las más antiguas)
            $resultado = aplicarPagoCredito($this->db, $credito['id'], $monto, [
                'origen' => 'paypal', 'referencia' => $transactionId
            ]);
            
            // Register PayPal payment record with all fields
            $this->db->insert('pagos_online', [
                'credito_id' => $credito['id'],
                'monto' => $monto,
                'paypal_order_id' => $paypalOrderId,
                'paypal_transaction_id' => $transactionId,
                'payer_email' => $payerEmail,
                'estatus' => 'completado',
                'fecha_pago' => date('Y-m-d H:i:s'),
                'datos_respuesta' => json_encode([
                    'tipo' => $tipo,
                    'aplicado' => $resultado['aplicado'],
                    'sin_aplicar' => $resultado['sobrante']
                ])
            ]);
            
            $this->db->commit();
            
            $this->logAction('PAGO_PAYPAL_CLIENTE', 
                "Pago PayPal de \${$monto} para crédito {$numeroCredito}. Transacción: {$transactionId}",
                'creditos',
                $credito['id']
            );
            
            $this->json(['success' => true, 'message' => 'Pago procesado exitosamente']);
            
        } catch (Exception $e) {
            $this->db->rollBack();
            $this->json(['success' => false, 'message' => 'Error al procesar el pago: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Verify CSRF token for AJAX requests
     */
    private function verifyCsrfToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Solicitar vinculación de cuenta con socio
     */
    public function solicitarVinculacion() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('cliente');
        }
        
        $this->validateCsrf();
        
        // Verificar que no esté ya vinculado
        if ($this->socioId) {
            $this->setFlash('error', 'Tu cuenta ya está vinculada a un socio');
            $this->redirect('cliente');
        }
        
        // Verificar que no tenga solicitud pendiente
        $solicitudExistente = $this->db->fetch(
            "SELECT id FROM solicitudes_vinculacion WHERE usuario_id = :user_id AND estatus IN ('pendiente', 'en_revision')",
            ['user_id' => $_SESSION['user_id']]
        );
        
        if ($solicitudExistente) {
            $this->setFlash('warning', 'Ya tienes una solicitud de vinculación pendiente');
            $this->redirect('cliente');
        }
        
        $telefono = $this->sanitize($_POST['telefono'] ?? '');
        $celular = $this->sanitize($_POST['celular'] ?? '');
        $mensaje = $this->sanitize($_POST['mensaje'] ?? '');
        
        if (empty($celular)) {
            $this->setFlash('error', 'El celular/WhatsApp es requerido');
            $this->redirect('cliente');
        }
        
        // Crear solicitud de vinculación
        $solicitudId = $this->db->insert('solicitudes_vinculacion', [
            'usuario_id' => $_SESSION['user_id'],
            'nombre' => $_SESSION['user_nombre'],
            'email' => $_SESSION['user_email'],
            'telefono' => $telefono,
            'celular' => $celular,
            'whatsapp' => $celular,
            'mensaje' => $mensaje,
            'estatus' => 'pendiente'
        ]);
        
        // Crear notificaciones para administradores
        $admins = $this->db->fetchAll(
            "SELECT id FROM usuarios WHERE rol IN ('administrador', 'operativo') AND activo = 1"
        );
        
        foreach ($admins as $admin) {
            $this->db->insert('notificaciones', [
                'usuario_id' => $admin['id'],
                'tipo' => 'vinculacion',
                'titulo' => 'Nueva solicitud de vinculación',
                'mensaje' => "El usuario {$_SESSION['user_nombre']} ({$_SESSION['user_email']}) ha solicitado vincular su cuenta.",
                'url' => 'crm/customerjourney'
            ]);
        }
        
        $this->logAction('SOLICITUD_VINCULACION', 
            "El usuario solicitó vincular su cuenta. Celular: {$celular}", 
            'solicitudes_vinculacion', 
            $solicitudId
        );
        
        $this->setFlash('success', 'Tu solicitud de vinculación ha sido enviada. Te notificaremos cuando sea procesada.');
        $this->redirect('cliente');
    }
    
    /**
     * Estado de Cuenta del cliente
     */
    public function estadoCuenta() {
        if (!$this->socioId) {
            $this->setFlash('warning', 'Tu cuenta no está vinculada a un socio');
            $this->redirect('cliente');
        }
        
        // Get month and year from query params or use current
        $mes = isset($_GET['mes']) ? (int)$_GET['mes'] : (int)date('m');
        $anio = isset($_GET['anio']) ? (int)$_GET['anio'] : (int)date('Y');
        
        // Validate ranges
        if ($mes < 1 || $mes > 12) $mes = (int)date('m');
        if ($anio < 2000 || $anio > (int)date('Y') + 1) $anio = (int)date('Y');
        
        $socio = $this->db->fetch(
            "SELECT s.*, ut.nombre as unidad_trabajo, u.nombre as asesor_nombre
             FROM socios s
             LEFT JOIN unidades_trabajo ut ON s.unidad_trabajo_id = ut.id
             LEFT JOIN usuarios u ON s.created_by = u.id
             WHERE s.id = :id",
            ['id' => $this->socioId]
        );
        
        if (!$socio) {
            $this->setFlash('error', 'Socio no encontrado');
            $this->redirect('cliente');
        }
        
        // Get savings account
        $cuentaAhorro = $this->db->fetch(
            "SELECT * FROM cuentas_ahorro WHERE socio_id = :id",
            ['id' => $this->socioId]
        );
        
        // Get movements for the selected month
        $movimientosAhorro = [];
        if ($cuentaAhorro) {
            $movimientosAhorro = $this->db->fetchAll(
                "SELECT * FROM movimientos_ahorro 
                 WHERE cuenta_id = :cuenta_id 
                 AND MONTH(fecha) = :mes AND YEAR(fecha) = :anio
                 ORDER BY fecha ASC",
                ['cuenta_id' => $cuentaAhorro['id'], 'mes' => $mes, 'anio' => $anio]
            );
        }
        
        // Get credits
        $creditos = $this->db->fetchAll(
            "SELECT c.*, tc.nombre as tipo_credito
             FROM creditos c
             JOIN tipos_credito tc ON c.tipo_credito_id = tc.id
             WHERE c.socio_id = :id AND c.estatus IN ('activo', 'formalizado')
             ORDER BY c.created_at DESC",
            ['id' => $this->socioId]
        );
        
        // Get credit payments for the month
        $pagosCredito = [];
        foreach ($creditos as $credito) {
            $pagos = $this->db->fetchAll(
                "SELECT pc.*, a.numero_pago 
                 FROM pagos_credito pc
                 LEFT JOIN amortizacion a ON pc.amortizacion_id = a.id
                 WHERE pc.credito_id = :credito_id
                 AND MONTH(pc.fecha_pago) = :mes AND YEAR(pc.fecha_pago) = :anio
                 ORDER BY pc.fecha_pago ASC",
                ['credito_id' => $credito['id'], 'mes' => $mes, 'anio' => $anio]
            );
            if (!empty($pagos)) {
                $pagosCredito[$credito['id']] = $pagos;
            }
        }
        
        // Get amortization pending for credits
        $amortizacionPendiente = [];
        foreach ($creditos as $credito) {
            $pendientes = $this->db->fetchAll(
                "SELECT * FROM amortizacion 
                 WHERE credito_id = :credito_id 
                 AND estatus IN ('pendiente', 'vencido', 'parcial')
                 ORDER BY numero_pago LIMIT 3",
                ['credito_id' => $credito['id']]
            );
            if (!empty($pendientes)) {
                $amortizacionPendiente[$credito['id']] = $pendientes;
            }
        }
        
        $this->view('cliente/estado_cuenta', [
            'pageTitle' => 'Mi Estado de Cuenta',
            'socio' => $socio,
            'cuentaAhorro' => $cuentaAhorro,
            'movimientosAhorro' => $movimientosAhorro,
            'creditos' => $creditos,
            'pagosCredito' => $pagosCredito,
            'amortizacionPendiente' => $amortizacionPendiente,
            'mes' => $mes,
            'anio' => $anio
        ]);
    }
    
    /** Recibo en PDF de un pago propio */
    public function recibo() {
        require_once CORE_PATH . '/documentos.php';
        
        $recibo = datosRecibo($this->db, $this->params['id'] ?? 0);
        if (!$recibo || !$this->socioId || (int)$recibo['pago']['socio_id'] !== (int)$this->socioId) {
            $this->setFlash('error', 'Pago no encontrado');
            $this->redirect('cliente');
        }
        
        descargarPdf(pdfRecibo($recibo, getConfig('nombre_sitio', APP_NAME), getConfig('color_primario', '#1e40af')),
            'recibo-' . $recibo['folio'] . '.pdf');
    }
    
    public function estadoCuentaPdf() {
        require_once CORE_PATH . '/documentos.php';
        
        $socio = $this->socioId ? $this->db->fetch("SELECT * FROM socios WHERE id = :id", ['id' => $this->socioId]) : null;
        if (!$socio) {
            $this->setFlash('warning', 'Tu cuenta no está vinculada a un socio');
            $this->redirect('cliente');
        }
        $mes = max(1, min(12, (int)($_GET['mes'] ?? date('m'))));
        $anio = max(2000, min((int)date('Y') + 1, (int)($_GET['anio'] ?? date('Y'))));
        
        descargarPdf(pdfEstadoCuenta($this->db, $socio, $mes, $anio, getConfig('nombre_sitio', APP_NAME), getConfig('color_primario', '#1e40af')),
            "estado-cuenta-{$socio['numero_socio']}-{$anio}-{$mes}.pdf");
    }
}
