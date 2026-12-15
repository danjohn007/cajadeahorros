<?php
/**
 * Controlador de Reportes
 * Sistema de Gestión Integral de Caja de Ahorros
 */

require_once CORE_PATH . '/Controller.php';

class ReportesController extends Controller {
    
    public function index() {
        $this->requireAuth();
        
        $isSocioUser = ($_SESSION['user_role'] ?? '') === 'socios';
        $socioId = null;
        if ($isSocioUser) {
            $socioId = $this->getSocioIdForCurrentUser();
            if (!$socioId) {
                $this->setFlash('error', 'No tienes datos vinculados a tu usuario');
                $this->redirect('dashboard');
            }
        }
        
        // Indicadores generales para el dashboard
        $indicadores = $this->getIndicadores($socioId);
        
        $this->view('reportes/index', [
            'pageTitle' => 'Reportes y Tableros',
            'indicadores' => $indicadores,
            'isSocioUser' => $isSocioUser
        ]);
    }
    
    public function socios() {
        $this->requireAuth();
        if (($_SESSION['user_role'] ?? '') === 'socios') {
            $this->setFlash('error', 'No tienes permisos para consultar este reporte');
            $this->redirect('reportes');
        }
        
        $fechaInicio = $_GET['fecha_inicio'] ?? date('Y-01-01');
        $fechaFin = $_GET['fecha_fin'] ?? date('Y-m-d');
        
        // Altas y bajas por mes
        $altasBajas = $this->db->fetchAll(
            "SELECT 
                DATE_FORMAT(fecha_alta, '%Y-%m') as mes,
                COUNT(CASE WHEN estatus = 'activo' THEN 1 END) as altas,
                COUNT(CASE WHEN estatus = 'baja' THEN 1 END) as bajas
             FROM socios
             WHERE fecha_alta BETWEEN :inicio AND :fin
             GROUP BY DATE_FORMAT(fecha_alta, '%Y-%m')
             ORDER BY mes",
            ['inicio' => $fechaInicio, 'fin' => $fechaFin]
        );
        
        // Por unidad de trabajo
        $porUnidad = $this->db->fetchAll(
            "SELECT ut.nombre as unidad, COUNT(s.id) as total,
                    COALESCE(SUM(ca.saldo), 0) as saldo_total
             FROM unidades_trabajo ut
             LEFT JOIN socios s ON ut.id = s.unidad_trabajo_id AND s.estatus = 'activo'
             LEFT JOIN cuentas_ahorro ca ON s.id = ca.socio_id
             GROUP BY ut.id
             ORDER BY total DESC"
        );
        
        // Totales
        $totales = $this->db->fetch(
            "SELECT 
                COUNT(CASE WHEN estatus = 'activo' THEN 1 END) as activos,
                COUNT(CASE WHEN estatus = 'inactivo' THEN 1 END) as inactivos,
                COUNT(CASE WHEN estatus = 'baja' THEN 1 END) as bajas,
                COUNT(*) as total
             FROM socios"
        );
        
        $this->view('reportes/socios', [
            'pageTitle' => 'Reporte de Socios',
            'altasBajas' => $altasBajas,
            'porUnidad' => $porUnidad,
            'totales' => $totales,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin
        ]);
    }
    
    public function ahorro() {
        $this->requireAuth();
        
        $isSocioUser = ($_SESSION['user_role'] ?? '') === 'socios';
        $socioId = null;
        if ($isSocioUser) {
            $socioId = $this->getSocioIdForCurrentUser();
            if (!$socioId) {
                $this->setFlash('error', 'No tienes datos vinculados a tu usuario');
                $this->redirect('dashboard');
            }
        }
        
        $fechaInicio = $_GET['fecha_inicio'] ?? date('Y-01-01');
        $fechaFin = $_GET['fecha_fin'] ?? date('Y-m-d');
        
        $movimientosCondition = "DATE(fecha) BETWEEN :inicio AND :fin";
        $movimientosParams = ['inicio' => $fechaInicio, 'fin' => $fechaFin];
        if ($socioId) {
            $movimientosCondition .= " AND cuenta_id IN (SELECT id FROM cuentas_ahorro WHERE socio_id = :socio_id)";
            $movimientosParams['socio_id'] = $socioId;
        }
        
        // Movimientos por mes
        $movimientosMes = $this->db->fetchAll(
            "SELECT 
                DATE_FORMAT(fecha, '%Y-%m') as mes,
                SUM(CASE WHEN tipo = 'aportacion' THEN monto ELSE 0 END) as aportaciones,
                SUM(CASE WHEN tipo = 'retiro' THEN monto ELSE 0 END) as retiros,
                SUM(CASE WHEN tipo = 'interes' THEN monto ELSE 0 END) as intereses
              FROM movimientos_ahorro
             WHERE {$movimientosCondition}
             GROUP BY DATE_FORMAT(fecha, '%Y-%m')
             ORDER BY mes",
            $movimientosParams
        );
        
        $topCondition = "ca.estatus = 'activa'";
        $topParams = [];
        if ($socioId) {
            $topCondition .= " AND ca.socio_id = :socio_id";
            $topParams['socio_id'] = $socioId;
        }
        
        // Top ahorradores
        $topAhorradores = $this->db->fetchAll(
            "SELECT s.numero_socio, CONCAT(s.nombre, ' ', s.apellido_paterno) as nombre,
                    ca.saldo, ca.numero_cuenta
             FROM cuentas_ahorro ca
             JOIN socios s ON ca.socio_id = s.id
             WHERE {$topCondition}
             ORDER BY ca.saldo DESC
             LIMIT 10"
            ,
            $topParams
        );
        
        $totalesCondition = "estatus = 'activa'";
        $totalesParams = [];
        if ($socioId) {
            $totalesCondition .= " AND socio_id = :socio_id";
            $totalesParams['socio_id'] = $socioId;
        }
        
        // Totales
        $totales = $this->db->fetch(
            "SELECT 
                COALESCE(SUM(saldo), 0) as saldo_total,
                COUNT(*) as cuentas_activas,
                AVG(saldo) as promedio
             FROM cuentas_ahorro WHERE {$totalesCondition}",
            $totalesParams
        );
        
        $this->view('reportes/ahorro', [
            'pageTitle' => 'Reporte de Ahorro',
            'movimientosMes' => $movimientosMes,
            'topAhorradores' => $topAhorradores,
            'totales' => $totales,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin,
            'isSocioUser' => $isSocioUser
        ]);
    }
    
    public function creditos() {
        $this->requireAuth();
        
        $isSocioUser = ($_SESSION['user_role'] ?? '') === 'socios';
        $socioId = null;
        if ($isSocioUser) {
            $socioId = $this->getSocioIdForCurrentUser();
            if (!$socioId) {
                $this->setFlash('error', 'No tienes datos vinculados a tu usuario');
                $this->redirect('dashboard');
            }
        }
        
        $fechaInicio = $_GET['fecha_inicio'] ?? date('Y-01-01');
        $fechaFin = $_GET['fecha_fin'] ?? date('Y-m-d');
        
        $creditosMesCondition = "fecha_autorizacion BETWEEN :inicio AND :fin
               AND estatus IN ('activo', 'formalizado', 'liquidado')";
        $creditosMesParams = ['inicio' => $fechaInicio, 'fin' => $fechaFin];
        if ($socioId) {
            $creditosMesCondition .= " AND socio_id = :socio_id";
            $creditosMesParams['socio_id'] = $socioId;
        }
        
        // Créditos otorgados por mes
        $creditosMes = $this->db->fetchAll(
            "SELECT 
                DATE_FORMAT(fecha_autorizacion, '%Y-%m') as mes,
                COUNT(*) as cantidad,
                SUM(monto_autorizado) as monto_total
             FROM creditos
             WHERE {$creditosMesCondition}
             GROUP BY DATE_FORMAT(fecha_autorizacion, '%Y-%m')
             ORDER BY mes",
            $creditosMesParams
        );
        
        $porTipoJoinCondition = "c.estatus IN ('activo', 'formalizado')";
        $porTipoParams = [];
        if ($socioId) {
            $porTipoJoinCondition .= " AND c.socio_id = :socio_id";
            $porTipoParams['socio_id'] = $socioId;
        }
        
        // Por tipo de crédito
        $porTipo = $this->db->fetchAll(
            "SELECT tc.nombre, COUNT(c.id) as cantidad, 
                    COALESCE(SUM(c.monto_autorizado), 0) as monto_otorgado,
                    COALESCE(SUM(c.saldo_actual), 0) as saldo_actual
             FROM tipos_credito tc
             LEFT JOIN creditos c ON tc.id = c.tipo_credito_id AND {$porTipoJoinCondition}
             GROUP BY tc.id
             ORDER BY saldo_actual DESC",
            $porTipoParams
        );
        
        $resumenCondition = "estatus IN ('activo', 'formalizado')";
        $resumenParams = [];
        if ($socioId) {
            $resumenCondition .= " AND socio_id = :socio_id";
            $resumenParams['socio_id'] = $socioId;
        }
        
        // Resumen
        $resumen = $this->db->fetch(
            "SELECT 
                COUNT(*) as total_activos,
                SUM(monto_autorizado) as total_otorgado,
                SUM(saldo_actual) as cartera_total,
                AVG(monto_autorizado) as promedio_monto
             FROM creditos WHERE {$resumenCondition}",
            $resumenParams
        );
        
        $this->view('reportes/creditos', [
            'pageTitle' => 'Reporte de Créditos',
            'creditosMes' => $creditosMes,
            'porTipo' => $porTipo,
            'resumen' => $resumen,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin,
            'isSocioUser' => $isSocioUser
        ]);
    }
    
    public function cartera() {
        $this->requireAuth();
        
        $isSocioUser = ($_SESSION['user_role'] ?? '') === 'socios';
        $socioId = null;
        if ($isSocioUser) {
            $socioId = $this->getSocioIdForCurrentUser();
            if (!$socioId) {
                $this->setFlash('error', 'No tienes datos vinculados a tu usuario');
                $this->redirect('dashboard');
            }
        }
        
        $analisisCondition = "estatus IN ('activo', 'formalizado')";
        $analisisParams = [];
        if ($socioId) {
            $analisisCondition .= " AND socio_id = :socio_id";
            $analisisParams['socio_id'] = $socioId;
        }
        
        // Análisis de cartera
        $analisis = $this->db->fetch(
            "SELECT 
                COALESCE(SUM(saldo_actual), 0) as cartera_total,
                COUNT(*) as creditos_activos,
                AVG(saldo_actual) as promedio_saldo
             FROM creditos WHERE {$analisisCondition}",
            $analisisParams
        );
        
        $antiguedadCondition = "c.estatus IN ('activo', 'formalizado') AND a.estatus != 'pagado'";
        $antiguedadParams = [];
        if ($socioId) {
            $antiguedadCondition .= " AND c.socio_id = :socio_id";
            $antiguedadParams['socio_id'] = $socioId;
        }
        
        // Cartera por antigüedad
        $porAntiguedad = $this->db->fetchAll(
            "SELECT 
                CASE 
                    WHEN DATEDIFF(CURDATE(), a.fecha_vencimiento) <= 0 THEN 'Al corriente'
                    WHEN DATEDIFF(CURDATE(), a.fecha_vencimiento) BETWEEN 1 AND 30 THEN '1-30 días'
                    WHEN DATEDIFF(CURDATE(), a.fecha_vencimiento) BETWEEN 31 AND 60 THEN '31-60 días'
                    WHEN DATEDIFF(CURDATE(), a.fecha_vencimiento) BETWEEN 61 AND 90 THEN '61-90 días'
                    ELSE 'Más de 90 días'
                 END as rango,
                 COUNT(*) as pagos,
                 SUM(a.monto_total) as monto
             FROM amortizacion a
             JOIN creditos c ON a.credito_id = c.id
             WHERE {$antiguedadCondition}
             GROUP BY rango
             ORDER BY FIELD(rango, 'Al corriente', '1-30 días', '31-60 días', '61-90 días', 'Más de 90 días')",
            $antiguedadParams
        );
        
        $this->view('reportes/cartera', [
            'pageTitle' => 'Reporte de Cartera',
            'analisis' => $analisis,
            'porAntiguedad' => $porAntiguedad,
            'isSocioUser' => $isSocioUser
        ]);
    }
    
    public function nomina() {
        $this->requireAuth();
        if (($_SESSION['user_role'] ?? '') === 'socios') {
            $this->setFlash('error', 'No tienes permisos para consultar este reporte');
            $this->redirect('reportes');
        }
        
        // Historial de procesamiento de nóminas
        $historial = $this->db->fetchAll(
            "SELECT an.*, u.nombre as usuario_nombre,
                    (SELECT SUM(monto_descuento) FROM registros_nomina WHERE archivo_id = an.id AND estatus = 'aplicado') as monto_aplicado
             FROM archivos_nomina an
             LEFT JOIN usuarios u ON an.usuario_id = u.id
             ORDER BY an.fecha_carga DESC
             LIMIT 20"
        );
        
        // Resumen
        $resumen = $this->db->fetch(
            "SELECT 
                COUNT(DISTINCT an.id) as archivos_procesados,
                COALESCE(SUM(rn.monto_descuento), 0) as monto_total_aplicado,
                COUNT(DISTINCT rn.socio_id) as socios_beneficiados
             FROM archivos_nomina an
             JOIN registros_nomina rn ON an.id = rn.archivo_id
             WHERE an.estatus = 'aplicado' AND rn.estatus = 'aplicado'"
        );
        
        $this->view('reportes/nomina', [
            'pageTitle' => 'Reporte de Nómina',
            'historial' => $historial,
            'resumen' => $resumen
        ]);
    }
    
    public function exportar() {
        $this->requireAuth();
        
        $tipo = $this->params['tipo'] ?? 'socios';
        $isSocioUser = ($_SESSION['user_role'] ?? '') === 'socios';
        $socioId = null;
        
        if ($isSocioUser) {
            $socioId = $this->getSocioIdForCurrentUser();
            if (!$socioId) {
                $this->setFlash('error', 'No tienes datos vinculados a tu usuario');
                $this->redirect('dashboard');
            }
            
            if (!in_array($tipo, ['socios', 'ahorro'], true)) {
                $this->setFlash('error', 'No tienes permisos para exportar este reporte');
                $this->redirect('reportes');
            }
        }
        
        // Validate role access before sending headers
        if ($tipo === 'transacciones') {
            $this->requireRole(['administrador', 'tesoreria', 'contabilidad', 'auditoria', 'programador']);
        } elseif ($tipo === 'pagos') {
            $this->requireRole(['administrador', 'tesoreria', 'contabilidad', 'creditos', 'cobranza', 'auditoria', 'programador']);
        } elseif ($tipo === 'usuarios') {
            $this->requireRole(['administrador', 'programador']);
        }
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=reporte_' . $tipo . '_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        switch ($tipo) {
            case 'socios':
                fputcsv($output, ['No. Socio', 'Nombre', 'RFC', 'CURP', 'Unidad', 'Estatus', 'Fecha Alta']);
                $sociosCondition = '';
                $sociosParams = [];
                if ($socioId) {
                    $sociosCondition = ' WHERE s.id = :socio_id';
                    $sociosParams['socio_id'] = $socioId;
                }
                $data = $this->db->fetchAll(
                    "SELECT s.numero_socio, CONCAT(s.nombre, ' ', s.apellido_paterno, ' ', COALESCE(s.apellido_materno, '')) as nombre,
                            s.rfc, s.curp, ut.nombre as unidad, s.estatus, s.fecha_alta
                      FROM socios s
                      LEFT JOIN unidades_trabajo ut ON s.unidad_trabajo_id = ut.id
                      {$sociosCondition}
                      ORDER BY s.apellido_paterno, s.nombre"
                    ,
                    $sociosParams
                );
                foreach ($data as $row) {
                    fputcsv($output, array_values($row));
                }
                break;
                
            case 'ahorro':
                fputcsv($output, ['No. Cuenta', 'Socio', 'Saldo', 'Última Aportación']);
                $ahorroCondition = "WHERE ca.estatus = 'activa'";
                $ahorroParams = [];
                if ($socioId) {
                    $ahorroCondition .= " AND ca.socio_id = :socio_id";
                    $ahorroParams['socio_id'] = $socioId;
                }
                $data = $this->db->fetchAll(
                    "SELECT ca.numero_cuenta, 
                            CONCAT(s.nombre, ' ', s.apellido_paterno) as nombre,
                            ca.saldo,
                            (SELECT MAX(fecha) FROM movimientos_ahorro WHERE cuenta_id = ca.id) as ultimo_mov
                     FROM cuentas_ahorro ca
                     JOIN socios s ON ca.socio_id = s.id
                     {$ahorroCondition}
                     ORDER BY ca.saldo DESC"
                    ,
                    $ahorroParams
                );
                foreach ($data as $row) {
                    fputcsv($output, array_values($row));
                }
                break;
                
            case 'transacciones':
                fputcsv($output, ['ID', 'No. Cuenta', 'Socio', 'Tipo', 'Monto', 'Saldo Anterior', 'Saldo Nuevo', 'Concepto', 'Origen', 'Fecha']);
                $data = $this->db->fetchAll(
                    "SELECT ma.id, ca.numero_cuenta,
                            CONCAT(s.nombre, ' ', s.apellido_paterno) as socio,
                            ma.tipo, ma.monto, ma.saldo_anterior, ma.saldo_nuevo,
                            ma.concepto, ma.origen, ma.fecha
                     FROM movimientos_ahorro ma
                     JOIN cuentas_ahorro ca ON ma.cuenta_id = ca.id
                     JOIN socios s ON ca.socio_id = s.id
                     ORDER BY ma.fecha DESC"
                );
                foreach ($data as $row) {
                    fputcsv($output, array_values($row));
                }
                break;
                
            case 'pagos':
                fputcsv($output, ['ID', 'No. Crédito', 'Socio', 'Monto', 'Capital', 'Interés', 'Mora', 'Origen', 'Referencia', 'Fecha Pago']);
                $data = $this->db->fetchAll(
                    "SELECT pc.id, c.numero_credito,
                            CONCAT(s.nombre, ' ', s.apellido_paterno) as socio,
                            pc.monto, pc.monto_capital, pc.monto_interes, pc.monto_mora,
                            pc.origen, pc.referencia, pc.fecha_pago
                     FROM pagos_credito pc
                     JOIN creditos c ON pc.credito_id = c.id
                     JOIN socios s ON c.socio_id = s.id
                     ORDER BY pc.fecha_pago DESC"
                );
                foreach ($data as $row) {
                    fputcsv($output, array_values($row));
                }
                break;
                
            case 'usuarios':
                fputcsv($output, ['ID', 'Nombre', 'Email', 'Rol', 'Activo', 'Último Acceso', 'Fecha Creación']);
                $data = $this->db->fetchAll(
                    "SELECT id, nombre, email, rol, activo, ultimo_acceso, created_at
                     FROM usuarios
                     ORDER BY nombre"
                );
                foreach ($data as $row) {
                    fputcsv($output, array_values($row));
                }
                break;
        }
        
        fclose($output);
        exit;
    }
    
    private function getIndicadores($socioId = null) {
        $sociosCondition = "estatus = 'activo'";
        $sociosParams = [];
        $ahorroCondition = "estatus = 'activa'";
        $ahorroParams = [];
        $aportacionesCondition = "tipo = 'aportacion'";
        $aportacionesParams = [];
        $creditosCondition = "estatus IN ('activo', 'formalizado')";
        $creditosParams = [];
        $carteraVencidaCondition = "(a.estatus = 'vencido' OR (a.estatus = 'pendiente' AND a.fecha_vencimiento < CURDATE())) AND c.estatus IN ('activo', 'formalizado')";
        $carteraVencidaParams = [];
        
        if ($socioId) {
            $sociosCondition .= " AND id = :socio_id";
            $sociosParams['socio_id'] = $socioId;
            
            $ahorroCondition .= " AND socio_id = :socio_id";
            $ahorroParams['socio_id'] = $socioId;
            
            $aportacionesCondition .= " AND cuenta_id IN (SELECT id FROM cuentas_ahorro WHERE socio_id = :socio_id)";
            $aportacionesParams['socio_id'] = $socioId;
            
            $creditosCondition .= " AND socio_id = :socio_id";
            $creditosParams['socio_id'] = $socioId;
            
            $carteraVencidaCondition .= " AND c.socio_id = :socio_id";
            $carteraVencidaParams['socio_id'] = $socioId;
        }
        
        return [
            'socios' => [
                'total' => $this->db->fetch("SELECT COUNT(*) as t FROM socios WHERE {$sociosCondition}", $sociosParams)['t'],
                'nuevos_mes' => $this->db->fetch("SELECT COUNT(*) as t FROM socios WHERE {$sociosCondition} AND MONTH(fecha_alta) = MONTH(CURDATE())", $sociosParams)['t']
            ],
            'ahorro' => [
                'saldo_total' => $this->db->fetch("SELECT COALESCE(SUM(saldo), 0) as t FROM cuentas_ahorro WHERE {$ahorroCondition}", $ahorroParams)['t'],
                'aportaciones_mes' => $this->db->fetch("SELECT COALESCE(SUM(monto), 0) as t FROM movimientos_ahorro WHERE {$aportacionesCondition} AND MONTH(fecha) = MONTH(CURDATE())", $aportacionesParams)['t'],
                'aportaciones_total' => $this->db->fetch("SELECT COALESCE(SUM(monto), 0) as t FROM movimientos_ahorro WHERE {$aportacionesCondition}", $aportacionesParams)['t']
            ],
            'creditos' => [
                'cartera_total' => $this->db->fetch("SELECT COALESCE(SUM(saldo_actual), 0) as t FROM creditos WHERE {$creditosCondition}", $creditosParams)['t'],
                'creditos_activos' => $this->db->fetch("SELECT COUNT(*) as t FROM creditos WHERE {$creditosCondition}", $creditosParams)['t']
            ],
            'cartera_vencida' => [
                'monto' => $this->db->fetch("SELECT COALESCE(SUM(a.monto_total), 0) as t FROM amortizacion a JOIN creditos c ON a.credito_id = c.id WHERE {$carteraVencidaCondition}", $carteraVencidaParams)['t'],
                'socios_mora' => $this->db->fetch("SELECT COUNT(DISTINCT c.socio_id) as t FROM amortizacion a JOIN creditos c ON a.credito_id = c.id WHERE {$carteraVencidaCondition}", $carteraVencidaParams)['t']
            ]
        ];
    }
}
