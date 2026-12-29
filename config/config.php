<?php
/**
 * Configuración principal del sistema
 * Sistema de Gestión Integral de Caja de Ahorros
 *
 * Los datos propios de cada instalación (base de datos, modo debug) van en
 * config/config.local.php, que no se sube a git. Ver config.local.php.example.
 * También se aceptan las variables de entorno DB_HOST, DB_NAME, DB_USER,
 * DB_PASS y DEBUG_MODE.
 */

if (file_exists(__DIR__ . '/config.local.php')) {
    require_once __DIR__ . '/config.local.php';
}

// Auto-detect URL base (también detrás de un proxy/CDN que termina el HTTPS)
$https = (isset($_SERVER['HTTPS']) && ($_SERVER['HTTPS'] === 'on' || $_SERVER['HTTPS'] === '1'))
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    || (($_SERVER['SERVER_PORT'] ?? '') === '443');
$protocol = $https ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptPath = dirname($_SERVER['SCRIPT_NAME'] ?? '');
$basePath = rtrim(str_replace('/public', '', $scriptPath), '/');

// Definir constantes del sistema
define('APP_NAME', 'Caja de Ahorros');
define('APP_VERSION', '1.0.0');
define('BASE_URL', $protocol . $host . $basePath);
define('PUBLIC_URL', BASE_URL . '/public');

// Rutas del sistema
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('CORE_PATH', ROOT_PATH . '/core');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('UPLOADS_PATH', ROOT_PATH . '/uploads');

// Configuración de base de datos (config.local.php o variables de entorno)
if (!defined('DB_HOST')) define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
if (!defined('DB_NAME')) define('DB_NAME', getenv('DB_NAME') ?: 'caja_digital');
if (!defined('DB_USER')) define('DB_USER', getenv('DB_USER') ?: 'caja_digital');
if (!defined('DB_PASS')) define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');

// Configuración de sesiones
define('SESSION_NAME', 'caja_session');
define('SESSION_LIFETIME', 7200); // 2 horas

// Configuración de zona horaria
date_default_timezone_set('America/Mexico_City');

// Configuración de errores
// Apagado por defecto: en producción los errores van al log, no a la pantalla.
// Para depurar: DEBUG_MODE=true en el entorno o define('DEBUG_MODE', true) en config.local.php
if (!defined('DEBUG_MODE')) define('DEBUG_MODE', getenv('DEBUG_MODE') === 'true');

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE & ~E_WARNING);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
}

// Iniciar sesión
// (no en línea de comandos: los cron, como analytics/ejecutar.php, no usan sesión)
if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Pagos en línea (PayPal) desactivados: el cobro aún no se confirma con PayPal en el servidor
define('PAGOS_EN_LINEA', false);

// Cargar helpers globales
require_once CORE_PATH . '/helpers.php';
require_once CORE_PATH . '/pagos.php';
