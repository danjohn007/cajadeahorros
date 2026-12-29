<?php
/** Renovación de membresía */
$base = ($membresia['estatus'] === 'activa' && $membresia['fecha_fin'] > date('Y-m-d')) ? $membresia['fecha_fin'] : date('Y-m-d');
$nuevaFecha = date('d/m/Y', strtotime($base . " +{$membresia['duracion_dias']} days"));
?>
<div class="max-w-xl mx-auto">
    <a href="<?= url('membresias/ver/' . (int)$membresia['id']) ?>" class="inline-block mb-4 text-gray-600 hover:text-gray-800"><i class="fas fa-arrow-left mr-2"></i>Regresar</a>
    <form method="POST" action="<?= url('membresias/renovar/' . (int)$membresia['id']) ?>" class="bg-white rounded-lg shadow p-6 space-y-4">
        <?= csrf_field() ?>
        <dl class="grid grid-cols-2 gap-4">
            <div><dt class="text-sm text-gray-500">Vence actualmente</dt><dd><?= date('d/m/Y', strtotime($membresia['fecha_fin'])) ?></dd></div>
            <div><dt class="text-sm text-gray-500">Nuevo vencimiento</dt><dd class="font-semibold"><?= $nuevaFecha ?></dd></div>
            <div><dt class="text-sm text-gray-500">Importe a cobrar</dt><dd class="font-semibold">$<?= number_format((float)$membresia['precio'], 2) ?></dd></div>
        </dl>
        <div>
            <label for="metodo_pago" class="block text-sm font-medium text-gray-700 mb-2">Método de pago</label>
            <select id="metodo_pago" name="metodo_pago" class="w-full border rounded px-3 py-2">
                <option value="efectivo">Efectivo</option>
                <option value="transferencia">Transferencia</option>
                <option value="tarjeta">Tarjeta</option>
            </select>
        </div>
        <div>
            <label for="referencia_pago" class="block text-sm font-medium text-gray-700 mb-2">Referencia</label>
            <input type="text" id="referencia_pago" name="referencia_pago" maxlength="100" class="w-full border rounded px-3 py-2">
        </div>
        <div class="flex justify-end">
            <button type="submit" class="bg-primary-800 hover:bg-primary-700 text-white px-6 py-2 rounded"><i class="fas fa-sync-alt mr-2"></i>Renovar y registrar pago</button>
        </div>
    </form>
</div>
