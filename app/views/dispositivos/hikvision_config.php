<?php
/* La consulta une dispositivos con hikvision_config: 'id' es el de la configuración */
$titulo = 'Configurar HikVision: ' . $dispositivo['nombre'];
$accion = 'dispositivos/hikvision/' . (int)$dispositivo['dispositivo_id'];
$volver = 'dispositivos/ver/' . (int)$dispositivo['dispositivo_id'];
$d = $dispositivo;
$campos = [
    'usuario' => ['Usuario', 'text', $d['usuario']],
    'password' => ['Contraseña (vacío para conservar la actual)', 'password', ''],
    'puerto_http' => ['Puerto HTTP', 'number', $d['puerto_http']],
    'puerto_rtsp' => ['Puerto RTSP', 'number', $d['puerto_rtsp']],
    'canales' => ['Canales', 'number', $d['canales']],
    'grabacion_activa' => ['Grabación activa', 'checkbox', $d['grabacion_activa']],
    'deteccion_movimiento' => ['Detección de movimiento', 'checkbox', $d['deteccion_movimiento']],
];
require __DIR__ . '/_formulario.php';
