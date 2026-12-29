<?php
/**
 * Vista de Gestión de Cartera Vencida
 */
?>
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Gestión de Cartera Vencida</h1>
        <a href="<?= BASE_URL ?>/cartera/exportar?tipo=vencida" download class="ml-auto mr-2 bg-green-100 hover:bg-green-200 text-green-700 px-4 py-2 rounded">
            <i class="fas fa-file-excel mr-2"></i>Excel
        </a>
        <a href="<?= BASE_URL ?>/cartera" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
            <i class="fas fa-arrow-left mr-2"></i>Regresar
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Número</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Socio</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Saldo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Días Mora</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Monto Vencido</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (empty($carteraVencida)): ?>
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No hay cartera vencida</td>
                </tr>
                <?php else: ?>
                <?php foreach ($carteraVencida as $credito): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($credito['numero_credito'] ?? 'N/A') ?></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?= htmlspecialchars($credito['nombre'] . ' ' . $credito['apellido_paterno']) ?>
                        <div class="text-xs text-gray-500"><?= htmlspecialchars($credito['numero_socio'] ?? '') ?></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">$<?= number_format($credito['saldo_actual'] ?? 0, 2) ?></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full 
                            <?= $credito['dias_mora_max'] <= 30 ? 'bg-yellow-100 text-yellow-800' : '' ?>
                            <?= $credito['dias_mora_max'] > 30 && $credito['dias_mora_max'] <= 90 ? 'bg-orange-100 text-orange-800' : '' ?>
                            <?= $credito['dias_mora_max'] > 90 ? 'bg-red-100 text-red-800' : '' ?>">
                            <?= $credito['dias_mora_max'] ?> días
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">$<?= number_format($credito['monto_vencido'] ?? 0, 2) ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <a href="<?= BASE_URL ?>/cobranza/convenios/<?= $credito['id'] ?>" class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-phone"></i> Gestionar
                        </a>
                        <a href="<?= BASE_URL ?>/creditos/ver/<?= $credito['id'] ?>" class="text-green-600 hover:text-green-900">
                            <i class="fas fa-eye"></i> Ver
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php $ruta = 'cartera/gestion-vencida'; $filtros = []; require APP_PATH . '/views/layouts/paginacion.php'; ?>
</div>
