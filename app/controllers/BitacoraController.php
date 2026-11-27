<?php
/**
 * Controlador de Bitácora
 * Sistema de Gestión Integral de Caja de Ahorros
 */

require_once CORE_PATH . '/Controller.php';

class BitacoraController extends Controller {
    
    public function index() {
        $this->requireRole(['administrador', 'auditoria', 'programador']);
        
        $page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $perPage = 50;
        $filtros = $this->getFiltros();
        $consulta = $this->buildConsulta($filtros);
        
        $total = $this->db->fetch(
            "SELECT COUNT(*) as total FROM bitacora b WHERE {$consulta['conditions']}",
            $consulta['params']
        )['total'];
        
        $totalPages = max(1, ceil($total / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }
        $offset = ($page - 1) * $perPage;
        
        $registros = $this->obtenerRegistros(
            $consulta['conditions'],
            $consulta['params'],
            $perPage,
            $offset
        );
        
        // Lista de usuarios para filtro
        $usuarios = $this->db->fetchAll("SELECT id, nombre FROM usuarios ORDER BY nombre");
        
        // Acciones disponibles
        $acciones = $this->db->fetchAll(
            "SELECT DISTINCT accion FROM bitacora ORDER BY accion"
        );
        
        $this->view('bitacora/index', [
            'pageTitle' => 'Bitácora de Acciones',
            'registros' => $registros,
            'usuarios' => $usuarios,
            'acciones' => $acciones,
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
            'fechaInicio' => $filtros['fecha_inicio'],
            'fechaFin' => $filtros['fecha_fin'],
            'usuarioFilter' => $filtros['usuario'],
            'accionFilter' => $filtros['accion'],
            'filtros' => $filtros,
            'filtrosQuery' => http_build_query($filtros)
        ]);
    }

    public function imprimir() {
        $this->requireRole(['administrador', 'auditoria', 'programador']);
        
        $filtros = $this->getFiltros();
        $consulta = $this->buildConsulta($filtros);
        $registros = $this->obtenerRegistros($consulta['conditions'], $consulta['params']);
        $usuarios = $this->db->fetchAll("SELECT id, nombre FROM usuarios ORDER BY nombre");
        
        $this->viewPartial('bitacora/imprimir', [
            'pageTitle' => 'Bitácora de Acciones',
            'registros' => $registros,
            'usuarios' => $usuarios,
            'fechaInicio' => $filtros['fecha_inicio'],
            'fechaFin' => $filtros['fecha_fin'],
            'usuarioFilter' => $filtros['usuario'],
            'accionFilter' => $filtros['accion'],
            'total' => count($registros),
            'siteName' => getSiteName(),
            'logoUrl' => getLogo()
        ]);
    }

    private function getFiltros() {
        return [
            'fecha_inicio' => trim($_GET['fecha_inicio'] ?? ''),
            'fecha_fin' => trim($_GET['fecha_fin'] ?? ''),
            'usuario' => trim($_GET['usuario'] ?? ''),
            'accion' => trim($_GET['accion'] ?? '')
        ];
    }

    private function buildConsulta($filtros) {
        $conditions = '1=1';
        $params = [];
        
        if ($filtros['fecha_inicio']) {
            $conditions .= ' AND DATE(b.fecha) >= :fecha_inicio';
            $params['fecha_inicio'] = $filtros['fecha_inicio'];
        }
        if ($filtros['fecha_fin']) {
            $conditions .= ' AND DATE(b.fecha) <= :fecha_fin';
            $params['fecha_fin'] = $filtros['fecha_fin'];
        }
        if ($filtros['usuario']) {
            $conditions .= ' AND b.usuario_id = :usuario';
            $params['usuario'] = $filtros['usuario'];
        }
        if ($filtros['accion']) {
            $conditions .= ' AND b.accion LIKE :accion';
            $params['accion'] = '%' . $filtros['accion'] . '%';
        }
        
        return [
            'conditions' => $conditions,
            'params' => $params
        ];
    }

    private function obtenerRegistros($conditions, $params, $limit = null, $offset = 0) {
        $sql = "SELECT b.*, u.nombre as usuario_nombre
                FROM bitacora b
                LEFT JOIN usuarios u ON b.usuario_id = u.id
                WHERE {$conditions}
                ORDER BY b.fecha DESC";
        
        if ($limit !== null) {
            $sql .= ' LIMIT :sql_limit OFFSET :sql_offset';
            $params['sql_limit'] = (int) $limit;
            $params['sql_offset'] = (int) $offset;
        }

        $stmt = $this->db->getConnection()->prepare($sql);
        foreach ($params as $key => $value) {
            $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue(':' . $key, $value, $type);
        }
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
