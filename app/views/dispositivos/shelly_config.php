<?php
/* La consulta une dispositivos con shelly_config: 'id' es el de la configuración */
$titulo = 'Configurar Shelly: ' . $dispositivo['nombre'];
$accion = 'dispositivos/shelly/' . (int)$dispositivo['dispositivo_id'];
$volver = 'dispositivos/ver/' . (int)$dispositivo['dispositivo_id'];
$d = $dispositivo;
$campos = [
    'cloud_server' => ['Servidor de Shelly Cloud', 'text', $d['cloud_server']],
    'cloud_key' => ['Clave de nube', 'text', $d['cloud_key']],
    'auth_token' => ['Token de autorización', 'text', $d['auth_token']],
    'channel' => ['Canal', 'number', $d['channel']],
];
require __DIR__ . '/_formulario.php';
