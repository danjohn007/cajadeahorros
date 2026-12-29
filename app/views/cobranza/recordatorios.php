<?php /** Vista previa y envío de recordatorios de pago */ ?>
<div class="flex flex-wrap justify-between items-center gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Recordatorios de pago</h1>
        <p class="text-gray-600">Cuotas vencidas y las que vencen en los próximos <?= DIAS_ANTES_RECORDATORIO ?> días</p>
    </div>
    <a href="<?= BASE_URL ?>/cobranza" class="text-blue-600 hover:text-blue-800">Volver a Cobranza</a>
</div>

<?php if ($error): ?>
<div class="bg-red-50 text-red-800 rounded-lg p-4 mb-6"><?= htmlspecialchars($error) ?></div>
<?php else: ?>
<div class="bg-white rounded-lg shadow p-6 mb-6 flex flex-wrap items-center justify-between gap-3">
    <p class="text-gray-700"><strong><?= number_format($total) ?></strong> socios por avisar. Cada envío manda hasta <?= $lote ?> correos.</p>
    <?php if ($total > 0 && $puedeEnviar): ?>
    <form method="POST" action="<?= BASE_URL ?>/cobranza/recordatorios"
          onsubmit="return confirm('Se enviarán correos a <?= min($lote, $total) ?> socios. ¿Continuar?')">
        <?= csrf_field() ?>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            <i class="fas fa-paper-plane mr-2"></i>Enviar <?= min($lote, $total) ?> correos
        </button>
    </form>
    <?php endif; ?>
</div>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-600">
            <tr><th class="px-4 py-2">Socio</th><th class="px-4 py-2">Correo</th>
                <th class="px-4 py-2 text-right">Cuotas</th><th class="px-4 py-2 text-right">Importe</th></tr>
        </thead>
        <tbody class="divide-y">
            <?php foreach ($socios as $s): ?>
            <tr>
                <td class="px-4 py-2"><?= htmlspecialchars($s['nombre']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($s['email']) ?></td>
                <td class="px-4 py-2 text-right"><?= count($s['cuotas']) ?></td>
                <td class="px-4 py-2 text-right">$<?= number_format(array_sum(array_column($s['cuotas'], 'falta')), 2) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$socios): ?>
            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">No hay a quién avisar: ninguna cuota pendiente de socios con correo.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
