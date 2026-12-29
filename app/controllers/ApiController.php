<?php
/**
 * Controlador de API
 * Sistema de Gestión Integral de Caja de Ahorros
 */

require_once CORE_PATH . '/Controller.php';

class ApiController extends Controller {
    
    public function buscarSocios() {
        $this->requireInterno();
        
        $q = $_GET['q'] ?? '';
        
        if (strlen($q) < 2) {
            $this->json(['results' => []]);
            return;
        }
        
        $results = $this->db->fetchAll(
            "SELECT id, numero_socio, nombre, apellido_paterno, apellido_materno, rfc, curp
             FROM socios
             WHERE estatus = 'activo' AND (
                nombre LIKE :q1 OR 
                apellido_paterno LIKE :q2 OR 
                apellido_materno LIKE :q3 OR
                rfc LIKE :q4 OR 
                curp LIKE :q5 OR
                numero_socio LIKE :q6
             )
             LIMIT 10",
            array_fill_keys(['q1', 'q2', 'q3', 'q4', 'q5', 'q6'], "%{$q}%")
        );
        
        $this->json(['results' => $results]);
    }
    
    public function socio() {
        $this->requireInterno();
        
        $socioId = $this->params['id'] ?? 0;
        
        if (!$socioId) {
            $this->json(['error' => 'ID de socio requerido'], 400);
        }
        
        $socio = $this->db->fetch(
            "SELECT id, numero_socio, nombre, apellido_paterno, apellido_materno, rfc, curp
             FROM socios
             WHERE id = :id AND estatus = 'activo'",
            ['id' => $socioId]
        );
        
        if (!$socio) {
            $this->json(['error' => 'Socio no encontrado'], 404);
        }
        
        $this->json($socio);
    }
    
    public function socioCuenta() {
        $this->requireInterno();
        
        $socioId = $this->params['id'] ?? 0;
        
        if (!$socioId) {
            $this->json(['error' => 'ID de socio requerido'], 400);
        }
        
        $cuenta = $this->db->fetch(
            "SELECT ca.*, s.numero_socio
             FROM cuentas_ahorro ca
             JOIN socios s ON ca.socio_id = s.id
             WHERE ca.socio_id = :id AND ca.estatus = 'activa'",
            ['id' => $socioId]
        );
        
        if (!$cuenta) {
            // Si no tiene cuenta, devolver datos básicos
            $socio = $this->db->fetch(
                "SELECT numero_socio FROM socios WHERE id = :id",
                ['id' => $socioId]
            );
            $this->json([
                'saldo' => 0,
                'numero_cuenta' => $socio['numero_socio'] ?? 'N/A',
                'estatus' => 'sin_cuenta'
            ]);
        }
        
        $this->json([
            'saldo' => $cuenta['saldo'],
            'numero_cuenta' => $cuenta['numero_cuenta'],
            'estatus' => $cuenta['estatus']
        ]);
    }
    
    public function dashboardStats() {
        $this->requireInterno();
        
        $stats = [
            'socios' => $this->db->fetch("SELECT COUNT(*) as t FROM socios WHERE estatus = 'activo'")['t'],
            'saldoAhorro' => $this->db->fetch("SELECT COALESCE(SUM(saldo), 0) as t FROM cuentas_ahorro WHERE estatus = 'activa'")['t'],
            'carteraCreditos' => $this->db->fetch("SELECT COALESCE(SUM(saldo_actual), 0) as t FROM creditos WHERE estatus IN ('activo', 'formalizado')")['t'],
            'carteraVencida' => $this->db->fetch("SELECT COALESCE(SUM(monto_total - COALESCE(monto_pagado, 0)), 0) as t FROM amortizacion WHERE estatus = 'vencido' OR (estatus IN ('pendiente','parcial') AND fecha_vencimiento < CURDATE())")['t']
        ];
        
        $this->json($stats);
    }
    
    public function qr() {
        // API para generar códigos QR
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
            exit;
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        $contenido = $input['contenido'] ?? '';
        $tamano = min(max((int)($input['tamano'] ?? 200), 50), 500);
        
        if (empty($contenido)) {
            http_response_code(400);
            echo json_encode(['error' => 'El contenido es requerido']);
            exit;
        }
        
        // Generar URL del QR usando servicio externo
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=' . $tamano . 'x' . $tamano . '&data=' . urlencode($contenido);
        
        echo json_encode([
            'success' => true,
            'qr_url' => $qrUrl,
            'contenido' => $contenido,
            'tamano' => $tamano
        ]);
        exit;
    }
    
    public function generarQRMasivo() {
        $this->requireAuth();
        $this->requireRole(['administrador', 'operativo']);
        
        header('Content-Type: application/json');
        
        $tipo = $_POST['tipo'] ?? 'socios';
        $qrs = [];
        
        switch ($tipo) {
            case 'socios':
                $registros = $this->db->fetchAll(
                    "SELECT id, numero_socio, nombre, apellido_paterno FROM socios WHERE estatus = 'activo' LIMIT 100"
                );
                foreach ($registros as $r) {
                    $data = "SOCIO|{$r['numero_socio']}|{$r['nombre']} {$r['apellido_paterno']}";
                    $qrs[] = [
                        'id' => $r['id'],
                        'label' => $r['numero_socio'],
                        'url' => 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($data)
                    ];
                }
                break;
                
            case 'creditos':
                $registros = $this->db->fetchAll(
                    "SELECT c.id, c.numero_credito, s.nombre, s.apellido_paterno 
                     FROM creditos c 
                     JOIN socios s ON c.socio_id = s.id 
                     WHERE c.estatus IN ('activo', 'formalizado') 
                     LIMIT 100"
                );
                foreach ($registros as $r) {
                    $data = "CREDITO|{$r['numero_credito']}|{$r['nombre']} {$r['apellido_paterno']}";
                    $qrs[] = [
                        'id' => $r['id'],
                        'label' => $r['numero_credito'],
                        'url' => 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($data)
                    ];
                }
                break;
                
            case 'cuentas':
                $registros = $this->db->fetchAll(
                    "SELECT ca.id, ca.numero_cuenta, s.nombre, s.apellido_paterno 
                     FROM cuentas_ahorro ca 
                     JOIN socios s ON ca.socio_id = s.id 
                     WHERE ca.estatus = 'activa' 
                     LIMIT 100"
                );
                foreach ($registros as $r) {
                    $data = "CUENTA|{$r['numero_cuenta']}|{$r['nombre']} {$r['apellido_paterno']}";
                    $qrs[] = [
                        'id' => $r['id'],
                        'label' => $r['numero_cuenta'],
                        'url' => 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($data)
                    ];
                }
                break;
        }
        
        echo json_encode([
            'success' => true,
            'tipo' => $tipo,
            'total' => count($qrs),
            'qrs' => $qrs
        ]);
        exit;
    }
    
    /**
     * Get notifications for the current user
     */
    public function notificaciones() {
        $this->requireAuth();
        
        header('Content-Type: application/json');
        
        $notificaciones = $this->db->fetchAll(
            "SELECT * FROM notificaciones 
             WHERE usuario_id = :user_id 
             ORDER BY created_at DESC 
             LIMIT 20",
            ['user_id' => $_SESSION['user_id']]
        );
        
        $noLeidas = $this->db->fetch(
            "SELECT COUNT(*) as total FROM notificaciones 
             WHERE usuario_id = :user_id AND leida = 0",
            ['user_id' => $_SESSION['user_id']]
        )['total'];
        
        echo json_encode([
            'success' => true,
            'notificaciones' => $notificaciones,
            'no_leidas' => (int)$noLeidas
        ]);
        exit;
    }
    
    /**
     * Mark a notification as read
     */
    public function marcarNotificacionLeida() {
        $this->requireAuth();
        
        header('Content-Type: application/json');
        
        $id = $this->params['id'] ?? 0;
        
        if ($id) {
            $this->db->update('notificaciones', 
                ['leida' => 1],
                'id = :id AND usuario_id = :user_id',
                ['id' => $id, 'user_id' => $_SESSION['user_id']]
            );
        }
        
        echo json_encode(['success' => true]);
        exit;
    }
    
    /**
     * Mark all notifications as read
     */
    public function marcarTodasNotificacionesLeidas() {
        $this->requireAuth();
        
        header('Content-Type: application/json');
        
        $this->db->update('notificaciones', 
            ['leida' => 1],
            'usuario_id = :user_id AND leida = 0',
            ['user_id' => $_SESSION['user_id']]
        );
        
        echo json_encode(['success' => true]);
        exit;
    }
    
    /**
     * Credit campo endpoint - RESTful style
     * Handles both GET and DELETE requests for credit type fields
     * GET: Retrieve field data for editing
     * DELETE: Soft delete field (set activo = 0)
     */
    public function creditoCampo() {
        $this->requireAuth();
        $this->requireRole(['administrador', 'programador']);
        
        $campoId = $this->params['id'] ?? 0;
        
        if (!$campoId) {
            $this->json(['error' => 'ID de campo requerido'], 400);
        }
        
        // Handle DELETE request
        if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
            try {
                // Soft delete (marcar como inactivo)
                $this->db->execute(
                    "UPDATE tipo_credito_campos SET activo = 0, updated_at = NOW() WHERE id = :id",
                    ['id' => $campoId]
                );
                
                $this->logAction('ELIMINAR_CAMPO_CREDITO', "Se eliminó un campo personalizado de crédito", 'tipo_credito_campos', $campoId);
                $this->json(['success' => true]);
            } catch (Exception $e) {
                $this->json(['error' => 'Error al eliminar el campo'], 500);
            }
            return;
        }
        
        // Handle GET request
        $campo = $this->db->fetch(
            "SELECT * FROM tipo_credito_campos WHERE id = :id",
            ['id' => $campoId]
        );
        
        if (!$campo) {
            $this->json(['error' => 'Campo no encontrado'], 404);
        }
        
        $this->json($campo);
    }
    
    /**
     * Get all active fields for a specific credit type
     * GET /api/tipo-credito/{id}/campos
     */
    public function tipoCreditoCampos() {
        $this->requireAuth();
        
        $tipoId = intval($this->params['id'] ?? 0);
        
        if ($tipoId <= 0) {
            $this->json(['error' => 'ID de tipo de crédito inválido'], 400);
            return;
        }
        
        $campos = $this->db->fetchAll(
            "SELECT id, campo_nombre, campo_etiqueta, campo_tipo, campo_placeholder, campo_opciones, es_requerido, orden
             FROM tipo_credito_campos 
             WHERE tipo_credito_id = ? AND activo = 1
             ORDER BY orden, id",
            [$tipoId]
        );
        
        $this->json($campos);
    }
    
    public function actualizarOrdenCampos() {
        $this->requireAuth();
        $this->requireRole(['administrador', 'programador']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Método no permitido'], 405);
            return;
        }
        $this->validateCsrf();
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['orden']) || !is_array($data['orden'])) {
            $this->json(['error' => 'Datos de orden inválidos'], 400);
        }
        
        $transactionStarted = false;

        try {
            $this->db->beginTransaction();
            $transactionStarted = true;

            foreach ($data['orden'] as $item) {
                if (!isset($item['id']) || filter_var($item['id'], FILTER_VALIDATE_INT) === false) {
                    throw new InvalidArgumentException('El ID del campo debe ser un entero válido');
                }
                if (!isset($item['orden']) || filter_var($item['orden'], FILTER_VALIDATE_INT) === false) {
                    throw new InvalidArgumentException('El orden debe ser un entero válido');
                }

                $id = intval($item['id']);
                $orden = intval($item['orden']);

                if ($id < 1) {
                    throw new InvalidArgumentException('El ID del campo debe ser mayor que 0');
                }
                if ($orden < 1) {
                    throw new InvalidArgumentException('El orden debe ser mayor que 0');
                }

                $this->db->execute(
                    "UPDATE tipo_credito_campos SET orden = :orden WHERE id = :id",
                    [
                        'id' => $id,
                        'orden' => $orden
                    ]
                );
            }

            $this->db->commit();
            
            $this->logAction('ACTUALIZAR_ORDEN_CAMPOS', "Se actualizó el orden de campos personalizados", 'tipo_credito_campos', null);
            $this->json(['success' => true]);
        } catch (InvalidArgumentException $e) {
            if ($transactionStarted) {
                $this->db->rollBack();
            }
            $this->json(['error' => $e->getMessage()], 400);
        } catch (Exception $e) {
            if ($transactionStarted) {
                $this->db->rollBack();
            }
            $this->json(['error' => 'Error al actualizar el orden'], 500);
        }
    }
}
