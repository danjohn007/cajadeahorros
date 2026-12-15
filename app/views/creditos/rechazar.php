<?php
/**
 * Vista para rechazar una solicitud de crédito
 * Sistema de Gestión Integral de Caja de Ahorros
 */
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="<?= url('creditos/ver/' . (int)$credito['id']) ?>" class="text-blue-600 hover:text-blue-800">
            <i class="fas fa-arrow-left mr-2"></i>Volver a la solicitud
        </a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2"><?= htmlspecialchars($pageTitle) ?></h1>
        <p class="text-gray-600">
            Solicitud <?= htmlspecialchars($credito['numero_credito'] ?? ('#' . $credito['id'])) ?>
            · Monto solicitado $<?= number_format((float)($credito['monto_solicitado'] ?? 0), 2) ?>
        </p>
    </div>

    <form method="POST" action="<?= url('creditos/rechazar/' . (int)$credito['id']) ?>" class="bg-white rounded-lg shadow-md p-6">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

        <label for="motivo_rechazo" class="block text-sm font-medium text-gray-700 mb-1">Motivo del rechazo *</label>
        <textarea id="motivo_rechazo" name="motivo_rechazo" rows="5" required
                  placeholder="Explica por qué se rechaza la solicitud"
                  class="w-full rounded-md border border-gray-300 px-4 py-2"><?= htmlspecialchars($_POST['motivo_rechazo'] ?? '') ?></textarea>
        <p class="text-xs text-gray-500 mt-1">El motivo queda guardado en la solicitud y en la bitácora.</p>

        <div class="flex justify-end gap-3 mt-6">
            <a href="<?= url('creditos/ver/' . (int)$credito['id']) ?>" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancelar</a>
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700"
                    onclick="return confirm('¿Rechazar esta solicitud?')">
                <i class="fas fa-times mr-2"></i>Rechazar solicitud
            </button>
        </div>
    </form>
</div>
