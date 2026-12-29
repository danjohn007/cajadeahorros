<?php
/**
 * Controlador base del sistema
 * Sistema de Gestión Integral de Caja de Ahorros
 */

abstract class Controller {
    protected $params = [];
    protected $db;

    public function __construct($params = []) {
        $this->params = $params;
        $this->db = Database::getInstance();
    }

    protected function view($view, $data = []) {
        // Toda pantalla tiene token, aunque la vista lo lea directo de la sesión
        $this->csrf_token();
        extract($data);
        $viewFile = APP_PATH . '/views/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            ob_start();
            require $viewFile;
            $content = ob_get_clean();
            
            // Cargar el layout principal
            require APP_PATH . '/views/layouts/main.php';
        } else {
            error_log("Vista {$view} no encontrada");
            http_response_code(404);
            $pageTitle = 'Pantalla no disponible';
            $content = '<div class="max-w-xl mx-auto bg-white rounded-lg shadow-md p-8 text-center">'
                . '<i class="fas fa-tools text-4xl text-yellow-500 mb-4"></i>'
                . '<h1 class="text-xl font-semibold text-gray-800 mb-2">Esta pantalla aún no está disponible</h1>'
                . '<p class="text-gray-600 mb-6">La función que intentas abrir todavía no tiene su pantalla en esta versión del sistema.</p>'
                . '<a href="' . BASE_URL . '/dashboard" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">'
                . '<i class="fas fa-home mr-2"></i>Volver al inicio</a></div>';
            require APP_PATH . '/views/layouts/main.php';
        }
    }

    protected function viewPartial($view, $data = []) {
        extract($data);
        $viewFile = APP_PATH . '/views/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            throw new Exception("Vista parcial {$view} no encontrada");
        }
    }

    /** Página actual (?page=) acotada a las que existen */
    protected function paginar($total, $porPagina = 25) {
        $paginas = max(1, (int)ceil($total / $porPagina));
        $page = min($paginas, max(1, (int)($_GET['page'] ?? 1)));
        return ['page' => $page, 'paginas' => $paginas, 'total' => (int)$total,
                'porPagina' => $porPagina, 'offset' => ($page - 1) * $porPagina];
    }

    protected function redirect($url) {
        // Validate URL to prevent open redirect vulnerability
        // Only allow relative URLs starting with known paths
        $url = ltrim($url, '/');
        $allowedPrefixes = ['dashboard', 'socios', 'ahorro', 'creditos', 'nomina', 
                           'cartera', 'reportes', 'configuraciones', 'usuarios', 
                           'bitacora', 'auth', 'api', 'membresias', 'crm', 'importar',
                           'financiero', 'auditoria', 'dispositivos', 'pago', 'cliente', 'kyc',
                           'escrow', 'buro', 'inversionistas', 'soporte', 'solicitudes-ingreso',
                           'tesoreria', 'cnbv', 'analisis', 'politicas',
                           'solicitudes', 'dispersion', 'cobranza', 'productos-financieros', 'entidades'];
        
        $isAllowed = false;
        foreach ($allowedPrefixes as $prefix) {
            if ($url === '' || strpos($url, $prefix) === 0) {
                $isAllowed = true;
                break;
            }
        }
        
        if (!$isAllowed) {
            $url = 'dashboard'; // Default safe redirect
        }
        
        header('Location: ' . BASE_URL . '/' . $url);
        exit;
    }

    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Cuentas externas que solo pueden usar ciertos controladores.
     * Se revisa en requireAuth(), así aplica a todo el sistema.
     */
    const ACCESO_EXTERNO = [
        'cliente' => ['ClienteController', 'PagoController', 'BuroController',
                      'UsuariosController', 'SoporteController', 'ApiController'],
        'inversionista' => ['InversionistasController', 'PagoController',
                            'UsuariosController', 'SoporteController', 'ApiController'],
    ];

    protected function requireAuth() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('auth/login');
        }
        $rol = $_SESSION['user_role'] ?? '';
        if (isset(self::ACCESO_EXTERNO[$rol]) && !in_array(get_class($this), self::ACCESO_EXTERNO[$rol])) {
            $this->redirect($rol === 'cliente' ? 'cliente' : 'usuarios/perfil');
        }
    }

    /**
     * El rol 'socios' es de empleados. La excepción son las cuentas ligadas a un socio
     * (usuarios_socios), que el sistema crea para afiliados: esas solo ven lo suyo.
     */
    public static function esAfiliado() {
        static $cache = [];
        if (($_SESSION['user_role'] ?? '') !== 'socios') return false;
        $id = $_SESSION['user_id'] ?? 0;
        if (!isset($cache[$id])) {
            $cache[$id] = (bool)Database::getInstance()->fetch(
                "SELECT socio_id FROM usuarios_socios WHERE usuario_id = :id LIMIT 1", ['id' => $id]
            );
        }
        return $cache[$id];
    }

    /** Rol para decidir permisos: un afiliado nunca cuenta como el empleado 'socios' */
    public static function rolEfectivo() {
        return self::esAfiliado() ? 'afiliado' : ($_SESSION['user_role'] ?? '');
    }

    /**
     * Solo personal interno: excluye afiliados, clientes e inversionistas
     */
    protected function requireInterno() {
        $this->requireAuth();
        if (in_array(self::rolEfectivo(), ['afiliado', 'cliente', 'inversionista'])) {
            $this->setFlash('error', 'No tienes permiso para acceder a esta información');
            $this->redirect('dashboard');
        }
    }

    protected function requireRole($roles) {
        $this->requireAuth();
        if (!is_array($roles)) {
            $roles = [$roles];
        }
        if (!in_array(self::rolEfectivo(), $roles)) {
            $this->redirect('dashboard?error=acceso_denegado');
        }
    }

    /**
     * Permisos por módulo.
     * 'editan' puede ver y modificar; 'consultan' solo puede ver (peticiones GET).
     * Los afiliados, clientes e inversionistas no entran.
     */
    const PERMISOS = [
        'cartera'    => ['editan' => ['administrador', 'operativo', 'programador', 'cobranza', 'creditos'],
                         'consultan' => ['consulta', 'socios', 'presidencia', 'contabilidad', 'auditoria']],
        'cobranza'   => ['editan' => ['administrador', 'operativo', 'programador', 'cobranza'],
                         'consultan' => ['consulta', 'socios', 'presidencia', 'contabilidad', 'auditoria']],
        'creditos'   => ['editan' => ['administrador', 'operativo', 'programador', 'creditos'],
                         'consultan' => ['consulta', 'socios', 'presidencia', 'contabilidad', 'auditoria']],
        'solicitudes' => ['editan' => ['administrador', 'operativo', 'programador', 'creditos'],
                         'consultan' => ['consulta', 'socios', 'presidencia', 'contabilidad', 'auditoria']],
        'dispersion' => ['editan' => ['administrador', 'operativo', 'programador', 'creditos', 'tesoreria'],
                         'consultan' => ['consulta', 'socios', 'presidencia', 'contabilidad', 'auditoria']],
        'entidades'  => ['editan' => ['administrador', 'operativo', 'programador'], 'consultan' => []],
        'productos-financieros' => ['editan' => ['administrador', 'operativo', 'programador'], 'consultan' => []],
        'tesoreria'  => ['editan' => ['administrador', 'operativo', 'programador', 'tesoreria'], 'consultan' => []],
    ];

    public static function puedeVer($modulo, $rol) {
        $p = self::PERMISOS[$modulo] ?? null;
        if ($p !== null && $rol === 'socios' && self::esAfiliado()) return false;
        return $p === null || in_array($rol, $p['editan']) || in_array($rol, $p['consultan']);
    }

    protected function requireModulo($modulo) {
        $this->requireAuth();
        $rol = self::rolEfectivo();
        $soloLectura = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET';
        $roles = self::PERMISOS[$modulo]['editan'];
        if ($soloLectura) {
            $roles = array_merge($roles, self::PERMISOS[$modulo]['consultan']);
        }
        if (!in_array($rol, $roles)) {
            $this->setFlash('error', 'No tienes permiso para realizar esta acción');
            $this->redirect('dashboard?error=acceso_denegado');
        }
    }

    protected function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Get the socio_id linked to the current user via usuarios_socios table.
     * Returns null if no linked socio exists.
     */
    protected function getSocioIdForCurrentUser() {
        if (!isset($_SESSION['user_id'])) return null;
        $vinculo = $this->db->fetch(
            "SELECT socio_id FROM usuarios_socios WHERE usuario_id = :user_id",
            ['user_id' => $_SESSION['user_id']]
        );
        return $vinculo ? (int)$vinculo['socio_id'] : null;
    }

    protected function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'nombre' => $_SESSION['user_nombre'],
                'email' => $_SESSION['user_email'],
                'role' => $_SESSION['user_role']
            ];
        }
        return null;
    }

    protected function setFlash($type, $message) {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    protected function getFlash() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }

    protected function csrf_token() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function csrf_field() {
        $token = $this->csrf_token();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    /**
     * El token llega en el campo csrf_token de los formularios o en la cabecera
     * X-CSRF-Token de las peticiones fetch (la agrega public/js/ui.js).
     */
    protected function validateCsrf() {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        $esperado = $_SESSION['csrf_token'] ?? '';
        // Una sesión sin token nunca valida: vacío contra vacío no cuenta
        if ($esperado !== '' && is_string($token) && hash_equals($esperado, $token)) {
            return;
        }
        $mensaje = 'Token de seguridad inválido. Recarga la página e inténtalo de nuevo.';
        if (isset($_SERVER['HTTP_X_CSRF_TOKEN']) || stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
            $this->json(['success' => false, 'message' => $mensaje, 'error' => $mensaje], 403);
        }
        $this->setFlash('error', $mensaje);
        $this->redirect($_SERVER['HTTP_REFERER'] ?? 'dashboard');
    }
    
    protected function sanitize($data) {
        if (is_array($data)) {
            return array_map([$this, 'sanitize'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    protected function jsonResponse($data, $statusCode = 200) {
        $this->json($data, $statusCode);
    }

    protected function registrarBitacora($usuarioId, $action, $description, $entity = null, $entityId = null) {
        $this->db->insert('bitacora', [
            'usuario_id' => $usuarioId ?? ($_SESSION['user_id'] ?? null),
            'accion' => $action,
            'descripcion' => $description,
            'entidad' => $entity,
            'entidad_id' => $entityId,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'fecha' => date('Y-m-d H:i:s')
        ]);
    }

    protected function logAction($action, $description, $entity = null, $entityId = null) {
        $this->db->insert('bitacora', [
            'usuario_id' => $_SESSION['user_id'] ?? null,
            'accion' => $action,
            'descripcion' => $description,
            'entidad' => $entity,
            'entidad_id' => $entityId,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'fecha' => date('Y-m-d H:i:s')
        ]);
    }
}
