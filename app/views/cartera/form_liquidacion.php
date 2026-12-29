<?php
/**
 * Buscador de crédito y formularios de liquidación y abono a capital.
 * Se usa en Cartera > Prepagos y en Cobranza > Liquidaciones ($ruta, $permiteAbono).
 */
$dinero = function ($n) { return '$' . number_format((float)$n, 2); };
$campo = 'w-full border border-gray-300 rounded px-3 py-2';
$datosPago = function ($id) use ($campo) { ?>
    <div>
        <label for="origen-<?= $id ?>" class="block text-sm font-medium text-gray-700 mb-1">Forma de pago</label>
        <select id="origen-<?= $id ?>" name="origen" required class="<?= $campo ?>">
            <?php foreach (ORIGENES_PAGO as $origen): ?>
            <option value="<?= $origen ?>"><?= ucfirst(str_replace('_', ' ', $origen)) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="referencia-<?= $id ?>" class="block text-sm font-medium text-gray-700 mb-1">Referencia (opcional)</label>
        <input type="text" id="referencia-<?= $id ?>" name="referencia" maxlength="100" class="<?= $campo ?>">
    </div>
    <div>
        <label for="observaciones-<?= $id ?>" class="block text-sm font-medium text-gray-700 mb-1">Observaciones</label>
        <textarea id="observaciones-<?= $id ?>" name="observaciones" rows="2" class="<?= $campo ?>"></textarea>
    </div>
<?php };
?>
<?php if (!empty($error)): ?>
<div class="bg-red-100 text-red-800 rounded p-4 mb-4" role="alert"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="bg-white rounded-lg shadow p-6 mb-6">
    <form method="GET" action="<?= BASE_URL ?>/<?= $ruta ?>" class="flex flex-col sm:flex-row sm:items-end gap-3">
        <div class="flex-1">
            <label for="credito" class="block text-sm font-medium text-gray-700 mb-1">Número de crédito</label>
            <input type="text" id="credito" name="credito" list="vigentes" required autocomplete="off"
                   value="<?= htmlspecialchars($numero) ?>" class="<?= $campo ?>" placeholder="Escribe o elige un crédito vigente">
            <datalist id="vigentes">
                <?php foreach ($vigentes as $v): ?>
                <option value="<?= htmlspecialchars($v['numero_credito']) ?>"><?= htmlspecialchars($v['nombre'] . ' ' . $v['apellido_paterno']) ?></option>
                <?php endforeach; ?>
            </datalist>
        </div>
        <button type="submit" class="bg-primary-800 hover:bg-primary-700 text-white px-4 py-2 rounded">
            <i class="fas fa-search mr-2"></i>Buscar
        </button>
    </form>
</div>

<?php if ($credito): ?>
<?php $adeudo = round($situacion['capital'] + $situacion['interes'], 2); ?>
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h2 class="text-lg font-semibold text-gray-800">
        <?= htmlspecialchars($credito['numero_credito']) ?> ·
        <?= htmlspecialchars(trim($credito['nombre'] . ' ' . $credito['apellido_paterno'] . ' ' . $credito['apellido_materno'])) ?>
    </h2>
    <p class="text-sm text-gray-500 mb-4">Socio <?= htmlspecialchars($credito['numero_socio']) ?> · <?= count($situacion['cuotas']) ?> pagos pendientes</p>
    <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <dt class="text-sm text-gray-500">Capital pendiente</dt>
            <dd class="text-xl font-semibold text-gray-800"><?= $dinero($situacion['capital']) ?></dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Interés de cuotas vencidas</dt>
            <dd class="text-xl font-semibold text-gray-800"><?= $dinero($situacion['interes']) ?></dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Total para liquidar hoy</dt>
            <dd class="text-xl font-bold text-gray-900"><?= $dinero($adeudo) ?></dd>
        </div>
    </dl>
    <?php if ($situacion['interes_futuro'] > 0): ?>
    <p class="text-sm text-gray-500 mt-3">No se cobran <?= $dinero($situacion['interes_futuro']) ?> de intereses de cuotas que aún no vencen.</p>
    <?php endif; ?>
</div>

<?php if ($puedeEditar && $situacion['cuotas']): ?>
<div class="grid grid-cols-1 <?= $permiteAbono ? 'lg:grid-cols-2' : '' ?> gap-6 mb-6">
    <form method="POST" action="<?= BASE_URL ?>/<?= $ruta ?>" class="bg-white rounded-lg shadow p-6 space-y-4 self-start"
          onsubmit="return confirm('Se cobrará la liquidación y el crédito quedará cerrado. ¿Continuar?')">
        <h3 class="font-semibold text-gray-800">Liquidar todo el crédito</h3>
        <?= csrf_field() ?>
        <input type="hidden" name="operacion" value="total">
        <input type="hidden" name="credito" value="<?= htmlspecialchars($credito['numero_credito']) ?>">
        <input type="hidden" name="credito_id" value="<?= (int)$credito['id'] ?>">
        <input type="hidden" name="total_esperado" value="<?= $adeudo ?>">
        <?php $datosPago('total'); ?>
        <?php if ($puedeDescontar): ?>
        <div>
            <label for="descuento" class="block text-sm font-medium text-gray-700 mb-1">Descuento (opcional)</label>
            <input type="number" id="descuento" name="descuento" min="0" max="<?= $adeudo ?>" step="0.01" value="0" class="<?= $campo ?>">
            <p class="text-sm text-gray-500 mt-1">Se resta del total. Si capturas uno, escribe el motivo en observaciones.</p>
        </div>
        <?php endif; ?>
        <button type="submit" class="bg-primary-800 hover:bg-primary-700 text-white px-4 py-2 rounded">
            Cobrar <?= $dinero($adeudo) ?><?= $puedeDescontar ? ' menos descuento' : '' ?> y liquidar
        </button>
    </form>

    <?php if ($permiteAbono): ?>
    <div class="bg-white rounded-lg shadow p-6 space-y-4 self-start">
        <h3 class="font-semibold text-gray-800">Abonar a capital</h3>
        <?php if ($situacion['atrasadas'] > 0): ?>
        <p class="text-gray-600">Este crédito tiene cuotas vencidas o pagadas a medias. Cúbrelas primero desde
            <a href="<?= BASE_URL ?>/creditos/amortizacion/<?= (int)$credito['id'] ?>" class="text-blue-600 hover:text-blue-800">la tabla de amortización</a>.</p>
        <?php else: ?>
        <p class="text-sm text-gray-500">La cuota y las fechas no cambian; se acorta el plazo.</p>
        <form method="GET" action="<?= BASE_URL ?>/<?= $ruta ?>" class="flex items-end gap-3">
            <input type="hidden" name="credito" value="<?= htmlspecialchars($credito['numero_credito']) ?>">
            <div class="flex-1">
                <label for="abono" class="block text-sm font-medium text-gray-700 mb-1">Importe del abono</label>
                <input type="number" id="abono" name="abono" min="0.01" step="0.01" required
                       value="<?= $plan ? $plan['monto'] : htmlspecialchars($_GET['abono'] ?? '') ?>" class="<?= $campo ?>">
            </div>
            <button type="submit" class="border border-gray-300 text-gray-700 hover:bg-gray-50 px-4 py-2 rounded">Calcular</button>
        </form>

        <?php if (!empty($errorAbono)): ?>
        <p class="bg-red-100 text-red-800 rounded p-3" role="alert"><?= htmlspecialchars($errorAbono) ?></p>
        <?php endif; ?>

        <?php if ($plan): ?>
        <dl class="divide-y divide-gray-200 border-t border-b border-gray-200 text-sm">
            <?php foreach ([
                'Capital' => $dinero($plan['capital_antes']) . ' a ' . $dinero($plan['capital_despues']),
                'Pagos pendientes' => count($situacion['cuotas']) . ' a ' . count($plan['cuotas']),
                'Último pago' => date('d/m/Y', strtotime(end($plan['cuotas'])['fecha_vencimiento'])) . ' por ' . $dinero(end($plan['cuotas'])['monto_total']),
                'Intereses que se ahorran' => $dinero($plan['ahorro_interes'])
            ] as $etiqueta => $valor): ?>
            <div class="flex justify-between gap-4 py-2">
                <dt class="text-gray-600"><?= $etiqueta ?></dt>
                <dd class="text-gray-900 text-right"><?= $valor ?></dd>
            </div>
            <?php endforeach; ?>
        </dl>
        <form method="POST" action="<?= BASE_URL ?>/<?= $ruta ?>" class="space-y-4"
              onsubmit="return confirm('Se registrará el abono y cambiará la tabla de pagos. ¿Continuar?')">
            <?= csrf_field() ?>
            <input type="hidden" name="operacion" value="abono">
            <input type="hidden" name="credito" value="<?= htmlspecialchars($credito['numero_credito']) ?>">
            <input type="hidden" name="credito_id" value="<?= (int)$credito['id'] ?>">
            <input type="hidden" name="monto" value="<?= $plan['monto'] ?>">
            <input type="hidden" name="capital_esperado" value="<?= $plan['capital_antes'] ?>">
            <?php $datosPago('abono'); ?>
            <button type="submit" class="bg-primary-800 hover:bg-primary-700 text-white px-4 py-2 rounded">
                Registrar abono de <?= $dinero($plan['monto']) ?>
            </button>
        </form>
        <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>
<?php endif; ?>
