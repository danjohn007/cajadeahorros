<?php
/** Estado de cuenta de un crédito */
$dinero = function ($m) { return '$' . number_format((float)$m, 2); };
$fecha = function ($f) { return $f ? date('d/m/Y', strtotime($f)) : '—'; };
$pagado = array_sum(array_column($amortizaciones, 'monto_pagado'));
$proximo = null;
foreach ($amortizaciones as $a) {
    if ($a['estatus'] !== 'pagado') { $proximo = $a; break; }
}
$nombre = trim($credito['nombre'] . ' ' . $credito['apellido_paterno'] . ' ' . $credito['apellido_materno']);
?>
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex justify-between items-center no-print">
        <a href="<?= BASE_URL ?>/cartera/vigente" class="text-gray-600 hover:text-gray-800"><i class="fas fa-arrow-left mr-2"></i>Cartera vigente</a>
        <button type="button" onclick="window.print()" class="bg-primary-800 hover:bg-primary-700 text-white px-4 py-2 rounded"><i class="fas fa-print mr-2"></i>Imprimir o guardar PDF</button>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold">Crédito <?= htmlspecialchars($credito['numero_credito'] ?? '') ?></h2>
        <p class="text-gray-600 mb-4"><?= htmlspecialchars($nombre) ?></p>
        <dl class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php foreach (['Monto' => $dinero($credito['monto_autorizado'] ?? $credito['monto_solicitado']), 'Total pagado' => $dinero($pagado),
                            'Saldo actual' => $dinero($credito['saldo_actual']),
                            'Próximo pago' => $proximo ? $dinero($proximo['monto_total'] - $proximo['monto_pagado']) . ' el ' . $fecha($proximo['fecha_vencimiento']) : 'Sin pagos pendientes'] as $e => $v): ?>
            <div><dt class="text-sm text-gray-500"><?= $e ?></dt><dd class="text-lg font-semibold text-gray-800"><?= $v ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </div>
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <?php if (empty($amortizaciones)): ?>
        <p class="p-6 text-gray-500">Este crédito todavía no tiene tabla de amortización. Se genera al autorizarlo.</p>
        <?php else: ?>
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50"><tr>
                <?php foreach (['Pago', 'Vence', 'Capital', 'Interés', 'Cuota', 'Pagado', 'Fecha de pago', 'Estado'] as $t): ?>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><?= $t ?></th>
                <?php endforeach; ?>
            </tr></thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach ($amortizaciones as $a): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2"><?= (int)$a['numero_pago'] ?></td>
                    <td class="px-4 py-2"><?= $fecha($a['fecha_vencimiento']) ?></td>
                    <td class="px-4 py-2"><?= $dinero($a['monto_capital']) ?></td>
                    <td class="px-4 py-2"><?= $dinero($a['monto_interes']) ?></td>
                    <td class="px-4 py-2"><?= $dinero($a['monto_total']) ?></td>
                    <td class="px-4 py-2"><?= $dinero($a['monto_pagado']) ?></td>
                    <td class="px-4 py-2"><?= $fecha($a['fecha_pago']) ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars(ucfirst($a['estatus'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
