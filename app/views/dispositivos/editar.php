<?php
$titulo = 'Editar ' . $dispositivo['nombre'];
$accion = 'dispositivos/editar/' . (int)$dispositivo['id'];
$volver = 'dispositivos/ver/' . (int)$dispositivo['id'];
$d = $dispositivo;
$campos = [
    'nombre' => ['Nombre', 'text', $d['nombre']], 'modelo' => ['Modelo', 'text', $d['modelo']],
    'ubicacion' => ['Ubicación', 'text', $d['ubicacion']], 'ip_address' => ['Dirección IP', 'text', $d['ip_address']],
    'mac_address' => ['MAC', 'text', $d['mac_address']], 'descripcion' => ['Descripción', 'textarea', $d['descripcion']],
    'activo' => ['Activo', 'checkbox', $d['activo']],
];
require __DIR__ . '/_formulario.php';
