<?php
/**
 * Vista de eventos de dispositivos
 * Sistema de Gestión Integral de Caja de Ahorros
 */
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($pageTitle) ?></h1>
        <p class="text-gray-600"><?= number_format($total) ?> eventos registrados</p>
    </div>
    <a href="<?= url('dispositivos') ?>" class="text-blue-600 hover:text-blue-800"><i class="fas fa-arrow-left mr-2"></i>Volver a Dispositivos</a>
</div>

<form method="GET" action="<?= url('dispositivos/eventos') ?>" class="bg-white rounded-lg shadow-md p-4 mb-4 flex flex-wrap gap-3 items-end">
    <div>
        <label for="dispositivo" class="block text-sm font-medium text-gray-700 mb-1">Dispositivo</label>
        <select id="dispositivo" name="dispositivo" class="rounded-md border border-gray-300 px-3 py-2">
            <option value="">Todos</option>
            <?php foreach ($dispositivos as $d): ?>
                <option value="<?= (int)$d['id'] ?>" <?= (int)$dispositivoFilter === (int)$d['id'] ? 'selected' : '' ?>><?= htmlspecialchars($d['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Filtrar</button>
</form>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dispositivo</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Evento</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Descripción</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach ($eventos as $e): ?>
                <tr>
                    <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap"><?= date('d/m/Y H:i', strtotime($e['fecha'])) ?></td>
                    <td class="px-4 py-3 text-sm text-gray-900"><?= htmlspecialchars($e['dispositivo_nombre']) ?> <span class="text-xs text-gray-500">(<?= htmlspecialchars($e['dispositivo_tipo']) ?>)</span></td>
                    <td class="px-4 py-3 text-sm text-gray-700"><?= htmlspecialchars($e['tipo_evento']) ?></td>
                    <td class="px-4 py-3 text-sm text-gray-600"><?= htmlspecialchars($e['descripcion'] ?? '') ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($eventos)): ?>
                <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Todavía no hay eventos. Se registran cuando un dispositivo enciende, apaga o captura algo.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($totalPages > 1): ?>
    <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
        <p class="text-sm text-gray-600">Página <?= $page ?> de <?= $totalPages ?></p>
        <div class="flex space-x-2">
            <?php if ($page > 1): ?><a href="<?= url('dispositivos/eventos?page=' . ($page - 1) . '&dispositivo=' . (int)$dispositivoFilter) ?>" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-50"><i class="fas fa-chevron-left"></i></a><?php endif; ?>
            <?php if ($page < $totalPages): ?><a href="<?= url('dispositivos/eventos?page=' . ($page + 1) . '&dispositivo=' . (int)$dispositivoFilter) ?>" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-50"><i class="fas fa-chevron-right"></i></a><?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
