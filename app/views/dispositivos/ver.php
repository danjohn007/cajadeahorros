<?php
/** Detalle de un dispositivo */
$txt = function ($v, $vacio = 'Sin dato') { return $v === null || $v === '' ? $vacio : htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8', false); };
$configRuta = ['shelly' => 'dispositivos/shelly/', 'hikvision' => 'dispositivos/hikvision/'][$dispositivo['tipo']] ?? null;
?>
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-wrap justify-between items-center gap-3">
        <a href="<?= url('dispositivos') ?>" class="text-gray-600 hover:text-gray-800"><i class="fas fa-arrow-left mr-2"></i>Dispositivos</a>
        <div class="flex gap-2">
            <?php if ($configRuta && $config): ?>
            <a href="<?= url($configRuta . (int)$dispositivo['id']) ?>" class="px-4 py-2 border rounded hover:bg-gray-50"><i class="fas fa-sliders-h mr-2"></i>Configurar</a>
            <?php endif; ?>
            <a href="<?= url('dispositivos/editar/' . (int)$dispositivo['id']) ?>" class="bg-primary-800 hover:bg-primary-700 text-white px-4 py-2 rounded"><i class="fas fa-edit mr-2"></i>Editar</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4"><?= $txt($dispositivo['nombre']) ?></h2>
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php foreach (['Tipo' => ucfirst($dispositivo['tipo']), 'Modelo' => $dispositivo['modelo'], 'Ubicación' => $dispositivo['ubicacion'],
                            'Dirección IP' => $dispositivo['ip_address'], 'MAC' => $dispositivo['mac_address'],
                            'Estado' => $dispositivo['activo'] ? 'Activo' : 'Inactivo', 'Última conexión' => $dispositivo['ultima_conexion'] ?? null,
                            'Descripción' => $dispositivo['descripcion']] as $etiqueta => $valor): ?>
            <div><dt class="text-sm text-gray-500"><?= $etiqueta ?></dt><dd class="text-gray-900"><?= $txt($valor) ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-3">Programaciones</h2>
        <?php if (empty($programaciones)): ?>
        <p class="text-gray-500">Este dispositivo no tiene programaciones. Puedes crearlas en <a href="<?= url('dispositivos/programacion') ?>" class="text-blue-600 hover:underline">Programación</a>.</p>
        <?php else: ?>
        <ul class="divide-y">
            <?php foreach ($programaciones as $p): ?>
            <li class="py-2 flex justify-between"><span><?= $txt($p['nombre']) ?></span><span class="text-gray-600"><?= $txt($p['accion']) ?> · <?= $txt(substr((string)$p['hora_inicio'], 0, 5)) ?></span></li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-3">Últimos eventos</h2>
        <?php if (empty($eventos)): ?>
        <p class="text-gray-500">Aún no hay eventos registrados.</p>
        <?php else: ?>
        <ul class="divide-y">
            <?php foreach ($eventos as $e): ?>
            <li class="py-2 flex justify-between gap-4"><span><?= $txt($e['descripcion'], $e['tipo_evento']) ?></span><span class="text-gray-600 whitespace-nowrap"><?= date('d/m/Y H:i', strtotime($e['fecha'])) ?></span></li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </div>
</div>
