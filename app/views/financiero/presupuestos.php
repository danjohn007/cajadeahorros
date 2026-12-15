<?php
/**
 * Vista de Presupuestos
 * Sistema de Gestión Integral de Caja de Ahorros
 */
$anio = $año;
$meses = [1 => 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($pageTitle) ?> <?= (int)$anio ?></h1>
        <p class="text-gray-600">Monto presupuestado frente a lo ejecutado, por categoría y mes</p>
    </div>
    <a href="<?= url('financiero') ?>" class="text-blue-600 hover:text-blue-800">
        <i class="fas fa-arrow-left mr-2"></i>Volver a Módulo Financiero
    </a>
</div>

<?php if (!empty($success)): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert"><p><?= htmlspecialchars($success) ?></p></div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
        <ul class="list-disc list-inside"><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Guardar presupuesto</h2>
        <form method="POST" action="<?= url('financiero/presupuestos?anio=' . (int)$anio) ?>" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <div>
                <label for="categoria_id" class="block text-sm font-medium text-gray-700 mb-1">Categoría *</label>
                <select id="categoria_id" name="categoria_id" required class="w-full rounded-md border border-gray-300 px-3 py-2">
                    <option value="">Selecciona…</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?> (<?= htmlspecialchars($c['tipo']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="mes" class="block text-sm font-medium text-gray-700 mb-1">Mes *</label>
                <select id="mes" name="mes" required class="w-full rounded-md border border-gray-300 px-3 py-2">
                    <?php foreach ($meses as $n => $nombre): ?>
                        <option value="<?= $n ?>" <?= $n === (int)date('n') ? 'selected' : '' ?>><?= $nombre ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="monto_presupuestado" class="block text-sm font-medium text-gray-700 mb-1">Monto presupuestado *</label>
                <input type="number" id="monto_presupuestado" name="monto_presupuestado" step="0.01" min="0.01" required
                       class="w-full rounded-md border border-gray-300 px-3 py-2">
            </div>
            <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Guardar</button>
            <p class="text-xs text-gray-500">Si ya existe un presupuesto para esa categoría y mes, se actualiza.</p>
        </form>
        <form method="GET" action="<?= url('financiero/presupuestos') ?>" class="mt-6 flex items-end gap-2">
            <div class="flex-1">
                <label for="anio" class="block text-sm font-medium text-gray-700 mb-1">Año</label>
                <input type="number" id="anio" name="anio" value="<?= (int)$anio ?>" min="2000" max="2100" class="w-full rounded-md border border-gray-300 px-3 py-2">
            </div>
            <button type="submit" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Ver</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mes</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Categoría</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Presupuestado</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Ejecutado</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Avance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($presupuestos as $p):
                        $presup = (float)$p['monto_presupuestado'];
                        $ejec = (float)$p['ejecutado'];
                        $avance = $presup > 0 ? round($ejec / $presup * 100) : 0;
                    ?>
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-700"><?= $meses[(int)$p['mes']] ?? (int)$p['mes'] ?></td>
                        <td class="px-4 py-3 text-sm text-gray-900"><?= htmlspecialchars($p['categoria_nombre']) ?></td>
                        <td class="px-4 py-3 text-sm text-right">$<?= number_format($presup, 2) ?></td>
                        <td class="px-4 py-3 text-sm text-right">$<?= number_format($ejec, 2) ?></td>
                        <td class="px-4 py-3 text-sm text-right <?= $avance > 100 ? 'text-red-700 font-medium' : 'text-gray-700' ?>"><?= $avance ?>%</td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($presupuestos)): ?>
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No hay presupuestos capturados para <?= (int)$anio ?>. Usa el formulario para agregar el primero.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
