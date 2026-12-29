<?php
/**
 * Controlador del Dashboard
 * Sistema de Gestión Integral de Caja de Ahorros
 */

require_once CORE_PATH . '/Controller.php';

class DashboardController extends Controller {
    
    public function index() {
        $this->requireAuth();
        
        // Users with 'socios' role see a scoped dashboard showing only their own data
        $isSocioUser = self::esAfiliado();
        $socioId = null;
        if ($isSocioUser) {
            $socioId = $this->getSocioIdForCurrentUser();

            // Redirect pending socios to profile completion
            if ($socioId) {
                $socio = $this->db->fetch(
                    "SELECT estatus FROM socios WHERE id = :id",
                    ['id' => $socioId]
                );
                if ($socio && $socio['estatus'] === 'pendiente') {
                    $this->redirect('socios/completar-perfil');
                }
            }
        }
        
        // Obtener estadísticas generales
        $stats = $this->getStats($socioId);
        
        // Obtener últimos movimientos
        $ultimosMovimientos = $this->getUltimosMovimientos($socioId);
        
        // Obtener créditos pendientes de revisión
        $creditosPendientes = $this->getCreditosPendientes($socioId);
        
        // Obtener socios recientes (not shown for socios role)
        $sociosRecientes = (!$socioId) ? $this->getSociosRecientes() : [];
        
        // Datos para gráficas
        $datosGraficas = $this->getDatosGraficas($socioId);
        
        $this->view('dashboard/index', [
            'pageTitle' => 'Dashboard',
            'stats' => $stats,
            'ultimosMovimientos' => $ultimosMovimientos,
            'creditosPendientes' => $creditosPendientes,
            'sociosRecientes' => $sociosRecientes,
            'datosGraficas' => $datosGraficas,
            'isSocioUser' => $isSocioUser
        ]);
    }
    
    private function getStats($socioId = null) {
        // Total de socios activos (or 1 for their own account)
        if ($socioId) {
            // The user represents a single socio – they can only see themselves
            $totalSocios = 1;
        } else {
            $totalSocios = $this->db->fetch(
                "SELECT COUNT(*) as total FROM socios WHERE estatus = 'activo'"
            )['total'];
        }
        
        // Saldo total de ahorro (filtered by socio when applicable)
        if ($socioId) {
            $saldoAhorro = $this->db->fetch(
                "SELECT COALESCE(SUM(saldo), 0) as total FROM cuentas_ahorro WHERE estatus = 'activa' AND socio_id = :socio_id",
                ['socio_id' => $socioId]
            )['total'];
        } else {
            $saldoAhorro = $this->db->fetch(
                "SELECT COALESCE(SUM(saldo), 0) as total FROM cuentas_ahorro WHERE estatus = 'activa'"
            )['total'];
        }
        
        // Cartera total de créditos (filtered by socio when applicable)
        $creditoParams = [];
        $creditoCondition = "estatus IN ('activo', 'formalizado')";
        if ($socioId) {
            $creditoCondition .= ' AND socio_id = :socio_id';
            $creditoParams['socio_id'] = $socioId;
        }
        $carteraCreditos = $this->db->fetch(
            "SELECT COALESCE(SUM(saldo_actual), 0) as total FROM creditos WHERE {$creditoCondition}",
            $creditoParams
        )['total'];
        
        // Cartera vencida (filtered by socio when applicable)
        $amortParams = [];
        $amortCondition = '';
        if ($socioId) {
            $amortCondition = 'AND c.socio_id = :socio_id';
            $amortParams['socio_id'] = $socioId;
        }
        $carteraVencida = $this->db->fetch(
            "SELECT COALESCE(SUM(a.monto_total - COALESCE(a.monto_pagado, 0)), 0) as total 
             FROM amortizacion a
             JOIN creditos c ON a.credito_id = c.id
             WHERE (a.estatus = 'vencido' OR (a.estatus IN ('pendiente','parcial') AND a.fecha_vencimiento < CURDATE()))
             {$amortCondition}",
            $amortParams
        )['total'];
        
        // Créditos activos
        $creditosActivos = $this->db->fetch(
            "SELECT COUNT(*) as total FROM creditos WHERE {$creditoCondition}",
            $creditoParams
        )['total'];
        
        // Solicitudes pendientes (not shown for socios role)
        $solicitudesPendientes = 0;
        if (!$socioId) {
            $solicitudesPendientes = $this->db->fetch(
                "SELECT COUNT(*) as total FROM creditos WHERE estatus IN ('solicitud', 'en_revision')"
            )['total'];
        }
        
        return [
            'totalSocios' => $totalSocios,
            'saldoAhorro' => $saldoAhorro,
            'carteraCreditos' => $carteraCreditos,
            'carteraVencida' => $carteraVencida,
            'creditosActivos' => $creditosActivos,
            'solicitudesPendientes' => $solicitudesPendientes,
            'porcentajeVencida' => $carteraCreditos > 0 ? round(($carteraVencida / $carteraCreditos) * 100, 2) : 0
        ];
    }
    
    private function getUltimosMovimientos($socioId = null) {
        $params = [];
        $condition = '1=1';
        if ($socioId) {
            $condition .= ' AND s.id = :socio_id';
            $params['socio_id'] = $socioId;
        }
        return $this->db->fetchAll(
            "SELECT ma.*, ca.numero_cuenta, 
                    CONCAT(s.nombre, ' ', s.apellido_paterno) as nombre_socio,
                    u.nombre as usuario_nombre
             FROM movimientos_ahorro ma
             JOIN cuentas_ahorro ca ON ma.cuenta_id = ca.id
             JOIN socios s ON ca.socio_id = s.id
             LEFT JOIN usuarios u ON ma.usuario_id = u.id
             WHERE {$condition}
             ORDER BY ma.fecha DESC
             LIMIT 10",
            $params
        );
    }
    
    private function getCreditosPendientes($socioId = null) {
        // Socios role users do not see pending credit requests
        if ($socioId) return [];
        
        return $this->db->fetchAll(
            "SELECT c.*, tc.nombre as tipo_credito,
                    CONCAT(s.nombre, ' ', s.apellido_paterno) as nombre_socio
             FROM creditos c
             JOIN socios s ON c.socio_id = s.id
             JOIN tipos_credito tc ON c.tipo_credito_id = tc.id
             WHERE c.estatus IN ('solicitud', 'en_revision')
             ORDER BY c.fecha_solicitud DESC
             LIMIT 5"
        );
    }
    
    private function getSociosRecientes() {
        return $this->db->fetchAll(
            "SELECT s.*, ut.nombre as unidad_trabajo
             FROM socios s
             LEFT JOIN unidades_trabajo ut ON s.unidad_trabajo_id = ut.id
             ORDER BY s.created_at DESC
             LIMIT 5"
        );
    }
    
    private function getDatosGraficas($socioId = null) {
        // Build conditions for credit/amortization queries
        $creditoParams = [];
        $creditoCondition = "c.estatus IN ('activo', 'formalizado')";
        if ($socioId) {
            $creditoCondition .= ' AND c.socio_id = :socio_id';
            $creditoParams['socio_id'] = $socioId;
        }
        
        // Movimientos de ahorro por mes (últimos 6 meses)
        $movParams = [];
        $movCondition = "fecha >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)";
        if ($socioId) {
            $movCondition .= ' AND cuenta_id IN (SELECT id FROM cuentas_ahorro WHERE socio_id = :socio_id)';
            $movParams['socio_id'] = $socioId;
        }
        $movimientosMes = $this->db->fetchAll(
            "SELECT 
                DATE_FORMAT(fecha, '%Y-%m') as mes,
                SUM(CASE WHEN tipo = 'aportacion' THEN monto ELSE 0 END) as aportaciones,
                SUM(CASE WHEN tipo = 'retiro' THEN monto ELSE 0 END) as retiros
             FROM movimientos_ahorro
             WHERE {$movCondition}
             GROUP BY DATE_FORMAT(fecha, '%Y-%m')
             ORDER BY mes",
            $movParams
        );
        
        // Distribución de créditos por tipo
        $creditosPorTipo = $this->db->fetchAll(
            "SELECT tc.nombre, COUNT(*) as cantidad, SUM(c.saldo_actual) as monto
             FROM creditos c
             JOIN tipos_credito tc ON c.tipo_credito_id = tc.id
             WHERE {$creditoCondition}
             GROUP BY tc.id, tc.nombre",
            $creditoParams
        );
        
        // Estado de cartera
        $estadoCartera = $this->db->fetchAll(
            "SELECT 
                CASE 
                    WHEN a.estatus = 'pagado' THEN 'Al corriente'
                    WHEN a.estatus = 'vencido' OR (a.estatus IN ('pendiente','parcial') AND a.fecha_vencimiento < CURDATE()) THEN 'Vencido'
                    ELSE 'Pendiente'
                END as estado,
                COUNT(*) as cantidad
             FROM amortizacion a
             JOIN creditos c ON a.credito_id = c.id
             WHERE {$creditoCondition}
             GROUP BY estado",
            $creditoParams
        );
        
        return [
            'movimientosMes' => $movimientosMes,
            'creditosPorTipo' => $creditosPorTipo,
            'estadoCartera' => $estadoCartera
        ];
    }
}
