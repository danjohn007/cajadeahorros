<?php
/**
 * Recordatorios de pago (cron de cPanel o línea de comandos):
 *   php tareas/recordatorios.php                    solo lista a quién le tocaría
 *   php tareas/recordatorios.php --enviar           envía hasta 50 correos
 *   php tareas/recordatorios.php --enviar --max=100
 *   Agrega --sitio=https://tudominio/sistema para que el logo del correo cargue.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

// En consola no hay petición web: la dirección del sitio se toma de --sitio
foreach (array_slice($argv, 1) as $argumento) {
    if (strpos($argumento, '--sitio=') === 0) {
        $url = parse_url(substr($argumento, 8));
        $_SERVER['HTTP_HOST'] = $url['host'] ?? 'localhost';
        $_SERVER['HTTPS'] = ($url['scheme'] ?? '') === 'https' ? 'on' : 'off';
        $_SERVER['SCRIPT_NAME'] = rtrim($url['path'] ?? '', '/') . '/index.php';
    }
}

require_once __DIR__ . '/../config/config.php';
require_once CORE_PATH . '/Database.php';
require_once CORE_PATH . '/recordatorios.php';

$max = 50;
foreach (array_slice($argv, 1) as $argumento) {
    if (preg_match('/^--max=(\d+)$/', $argumento, $m)) $max = (int)$m[1];
}

$db = Database::getInstance();
$pendientes = recordatoriosPendientes($db);
echo count($pendientes) . " socios con cuotas por avisar.\n";

if (!in_array('--enviar', $argv, true)) {
    echo "No se envió nada. Agrega --enviar para mandar los correos.\n";
    exit(0);
}

$r = enviarRecordatorios($db, array_slice($pendientes, 0, $max, true), 'sendStyledEmail');
echo "Enviados: {$r['enviados']}. Fallidos: {$r['fallidos']}" . ($r['error'] ? " ({$r['error']})" : '') . ".\n";
exit($r['fallidos'] ? 1 : 0);
