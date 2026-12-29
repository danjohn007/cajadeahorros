<?php
/**
 * Vista de Plazos y Condiciones
 */
?>
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Plazos y Condiciones</h1>
        <a href="<?= BASE_URL ?>/productos-financieros" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
            <i class="fas fa-arrow-left mr-2"></i>Regresar
        </a>
    </div>

    <?php if (!empty($producto)): ?>
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Configurar Plazos - <?= htmlspecialchars($producto['nombre']) ?></h2>
        <form method="POST" action="<?= BASE_URL ?>/productos-financieros/plazos/<?= $producto['id'] ?>" class="space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="producto_id" value="<?= $producto['id'] ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="plazo_min_meses" class="block text-sm font-medium text-gray-700 mb-2">Plazo Mínimo (meses)</label>
                    <input type="number" id="plazo_min_meses" name="plazo_min_meses" min="0" required value="<?= $producto['plazo_min_meses'] ?? '' ?>" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label for="plazo_max_meses" class="block text-sm font-medium text-gray-700 mb-2">Plazo Máximo (meses)</label>
                    <input type="number" id="plazo_max_meses" name="plazo_max_meses" min="0" required value="<?= $producto['plazo_max_meses'] ?? '' ?>" class="w-full border rounded px-3 py-2">
                </div>
                <div class="hidden md:block"></div>
                <div>
                    <label for="monto_min" class="block text-sm font-medium text-gray-700 mb-2">Monto Mínimo ($)</label>
                    <input type="number" id="monto_min" name="monto_min" step="0.01" min="0" required value="<?= $producto['monto_min'] ?? '' ?>" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label for="monto_max" class="block text-sm font-medium text-gray-700 mb-2">Monto Máximo ($)</label>
                    <input type="number" id="monto_max" name="monto_max" step="0.01" min="0" required value="<?= $producto['monto_max'] ?? '' ?>" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label for="monto_requiere_aval" class="block text-sm font-medium text-gray-700 mb-2">Requiere aval a partir de ($)</label>
                    <input type="number" id="monto_requiere_aval" name="monto_requiere_aval" step="0.01" min="0" value="<?= $producto['monto_requiere_aval'] ?? '' ?>" class="w-full border rounded px-3 py-2">
                </div>
            </div>
            
            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="requiere_aval" value="1" <?= !empty($producto['requiere_aval']) ? 'checked' : '' ?>> Requiere aval
            </label>
            
            <div class="flex justify-end">
                <button type="submit" class="bg-primary-800 hover:bg-primary-700 text-white px-6 py-2 rounded">
                    <i class="fas fa-save mr-2"></i>Guardar Cambios
                </button>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-6 border-b">
            <h2 class="text-lg font-semibold">Productos Financieros</h2>
        </div>
        
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Plazo Mín.</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Plazo Máx.</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Monto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (empty($productos)): ?>
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No hay productos configurados</td>
                </tr>
                <?php else: ?>
                <?php foreach ($productos as $prod): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($prod['nombre'] ?? 'N/A') ?></td>
                    <td class="px-6 py-4 whitespace-nowrap"><?= isset($prod['plazo_min_meses']) ? $prod['plazo_min_meses'] . ' meses' : '-' ?></td>
                    <td class="px-6 py-4 whitespace-nowrap"><?= isset($prod['plazo_max_meses']) ? $prod['plazo_max_meses'] . ' meses' : '-' ?></td>
                    <td class="px-6 py-4 whitespace-nowrap">$<?= number_format($prod['monto_min'] ?? 0, 2) ?> - $<?= number_format($prod['monto_max'] ?? 0, 2) ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <a href="<?= BASE_URL ?>/productos-financieros/plazos/<?= $prod['id'] ?>" class="text-blue-600 hover:text-blue-900">
                            <i class="fas fa-edit"></i> Configurar
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
