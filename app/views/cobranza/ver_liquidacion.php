<?php
/**
 * Detalle de una liquidación (se puede imprimir o guardar como PDF)
 */
$dinero = function ($monto) { return '$' . number_format((float)$monto, 2); };
$filas = [
    'Socio' => trim($liquidacion['numero_socio'] . ' - ' . $liquidacion['nombre'] . ' ' . $liquidacion['apellido_paterno'] . ' ' . $liquidacion['apellido_materno']),
    'Crédito' => $liquidacion['numero_credito'],
    'Tipo' => ucfirst($liquidacion['tipo']),
    'Fecha' => date('d/m/Y', strtotime($liquidacion['fecha_liquidacion'])),
    'Saldo de capital' => $dinero($liquidacion['saldo_capital']),
    'Intereses pendientes' => $dinero($liquidacion['intereses_pendientes']),
    'Descuento' => $dinero($liquidacion['descuento']),
    'Total liquidado' => $dinero($liquidacion['total_liquidado']),
    'Registró' => $liquidacion['usuario_nombre'] ?? 'Sin registro',
    'Observaciones' => $liquidacion['observaciones'] ?: 'Sin observaciones',
];
?>
<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6 no-print">
        <a href="<?= BASE_URL ?>/<?= $volver ?>" class="text-gray-600 hover:text-gray-800"><i class="fas fa-arrow-left mr-2"></i>Regresar</a>
        <button type="button" onclick="window.print()" class="bg-primary-800 hover:bg-primary-700 text-white px-4 py-2 rounded">
            <i class="fas fa-print mr-2"></i>Imprimir o guardar PDF
        </button>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Liquidación #<?= (int)$liquidacion['id'] ?></h2>
        <dl class="divide-y divide-gray-200">
            <?php foreach ($filas as $etiqueta => $valor): ?>
            <div class="grid grid-cols-3 gap-4 py-3">
                <dt class="text-sm text-gray-600"><?= $etiqueta ?></dt>
                <dd class="col-span-2 text-gray-900"><?= htmlspecialchars((string)$valor) ?></dd>
            </div>
            <?php endforeach; ?>
        </dl>
    </div>
</div>
<?php if (!empty($_GET['imprimir'])): ?>
<script>window.addEventListener('load', function () { window.print(); });</script>
<?php endif; ?>
