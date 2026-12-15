<?php
/**
 * Calcula la analítica y la publica en analytics_resultados.
 *
 * Uso (cron de cPanel o línea de comandos):
 *   php analytics/ejecutar.php                 todos los módulos
 *   php analytics/ejecutar.php mora modelos    solo los indicados: mora | ahorro | creditos | modelos | cubos
 *
 * Solo corre por línea de comandos: desde el navegador responde 404.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../config/config.php';
require_once CORE_PATH . '/Database.php';
require_once __DIR__ . '/Analytics.php';

try {
    $analytics = new Analytics(Database::getInstance());
    $resultado = $analytics->ejecutar(array_slice($argv, 1));
} catch (InvalidArgumentException $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(2);
}

$fallidos = array_filter($resultado, function ($error) {
    return $error !== null;
});
echo $fallidos ? 'Terminó con errores en: ' . implode(', ', array_keys($fallidos)) . "\n" : "Listo.\n";
exit($fallidos ? 1 : 0);
