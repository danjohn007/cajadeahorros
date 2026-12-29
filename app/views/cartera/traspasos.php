<?php
/**
 * Vista de Traspasos de Cartera
 */
?>
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Traspasos de Cartera</h1>
        <a href="<?= BASE_URL ?>/cartera" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
            <i class="fas fa-arrow-left mr-2"></i>Regresar
        </a>
    </div>

    <?php if (!empty($error)): ?>
    <div class="bg-red-100 text-red-800 rounded p-4 mb-4" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <form method="GET" action="<?= BASE_URL ?>/cartera/traspasos" class="flex flex-col sm:flex-row sm:items-end gap-3">
            <div class="flex-1">
                <label for="credito" class="block text-sm font-medium text-gray-700 mb-1">Número de crédito</label>
                <input type="text" id="credito" name="credito" list="vigentes" required autocomplete="off"
                       value="<?= htmlspecialchars($numero) ?>" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Escribe o elige un crédito vigente">
                <datalist id="vigentes">
                    <?php foreach ($vigentes as $v): ?>
                    <option value="<?= htmlspecialchars($v['numero_credito']) ?>"><?= htmlspecialchars($v['nombre'] . ' ' . $v['apellido_paterno']) ?></option>
                    <?php endforeach; ?>
                </datalist>
            </div>
            <button type="submit" class="bg-primary-800 hover:bg-primary-700 text-white px-4 py-2 rounded"><i class="fas fa-search mr-2"></i>Buscar</button>
        </form>
    </div>

    <?php if ($credito): ?>
    <?php $actual = ($credito['tipo_cartera'] ?? 'vigente') === 'vencida' ? 'vencida' : 'vigente'; $destino = $actual === 'vencida' ? 'vigente' : 'vencida'; ?>
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-800">
            <?= htmlspecialchars($credito['numero_credito'] . ' · ' . $credito['nombre'] . ' ' . $credito['apellido_paterno']) ?>
        </h2>
        <p class="text-gray-600 mb-4">
            Cartera actual: <strong><?= $actual ?></strong>.
            Saldo vencido: <strong>$<?= number_format($atraso['saldo'], 2) ?></strong>.
            Días de atraso: <strong><?= $atraso['dias'] ?></strong>.
        </p>
        <?php if ($puedeEditar): ?>
        <form method="POST" action="<?= BASE_URL ?>/cartera/traspasos" class="space-y-4"
              onsubmit="return confirm('El crédito pasará a cartera <?= $destino ?>. ¿Continuar?')">
            <?= csrf_field() ?>
            <input type="hidden" name="credito" value="<?= htmlspecialchars($credito['numero_credito']) ?>">
            <input type="hidden" name="credito_id" value="<?= (int)$credito['id'] ?>">
            <div>
                <label for="motivo" class="block text-sm font-medium text-gray-700 mb-1">Motivo del traspaso</label>
                <textarea id="motivo" name="motivo" rows="2" required class="w-full border border-gray-300 rounded px-3 py-2"></textarea>
            </div>
            <button type="submit" class="bg-primary-800 hover:bg-primary-700 text-white px-4 py-2 rounded">Pasar a cartera <?= $destino ?></button>
        </form>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <h2 class="text-lg font-semibold text-gray-800 mb-3">Traspasos registrados</h2>
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Número Crédito</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Socio</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha Traspaso</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipo Origen</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipo Destino</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (empty($traspasos)): ?>
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No hay traspasos registrados</td>
                </tr>
                <?php else: ?>
                <?php foreach ($traspasos as $traspaso): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($traspaso['numero_credito'] ?? 'N/A') ?></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?= htmlspecialchars($traspaso['nombre'] . ' ' . $traspaso['apellido_paterno']) ?>
                        <div class="text-xs text-gray-500"><?= htmlspecialchars($traspaso['numero_socio'] ?? '') ?></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap"><?= date('d/m/Y', strtotime($traspaso['fecha_traspaso'])) ?></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                            <?= htmlspecialchars(ucfirst(explode('_a_', $traspaso['tipo_traspaso'] ?? '')[0] ?: 'N/A')) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                            <?= htmlspecialchars(ucfirst(explode('_a_', $traspaso['tipo_traspaso'] ?? '')[1] ?? 'N/A')) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <a href="<?= BASE_URL ?>/creditos/ver/<?= $traspaso['credito_id'] ?>" class="text-blue-600 hover:text-blue-900">
                            <i class="fas fa-eye"></i> Ver Crédito
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
