<?php
/**
 * Vista de programación de dispositivos
 * Sistema de Gestión Integral de Caja de Ahorros
 */
$dias = [1 => 'Lun', 2 => 'Mar', 3 => 'Mié', 4 => 'Jue', 5 => 'Vie', 6 => 'Sáb', 7 => 'Dom'];
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($pageTitle) ?></h1>
        <p class="text-gray-600">Acciones que se ejecutan en un horario fijo</p>
    </div>
    <a href="<?= url('dispositivos') ?>" class="text-blue-600 hover:text-blue-800"><i class="fas fa-arrow-left mr-2"></i>Volver a Dispositivos</a>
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
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Nueva programación</h2>
        <?php if (empty($dispositivos)): ?>
            <p class="text-sm text-gray-600">Primero da de alta un dispositivo activo en
                <a href="<?= url('dispositivos/crear') ?>" class="text-blue-600 hover:text-blue-800">Nuevo dispositivo</a>.</p>
        <?php else: ?>
        <form method="POST" action="<?= url('dispositivos/programacion') ?>" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="action" value="crear">
            <div>
                <label for="dispositivo_id" class="block text-sm font-medium text-gray-700 mb-1">Dispositivo *</label>
                <select id="dispositivo_id" name="dispositivo_id" required class="w-full rounded-md border border-gray-300 px-3 py-2">
                    <?php foreach ($dispositivos as $d): ?><option value="<?= (int)$d['id'] ?>"><?= htmlspecialchars($d['nombre']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
                <input type="text" id="nombre" name="nombre" required maxlength="100" class="w-full rounded-md border border-gray-300 px-3 py-2">
            </div>
            <div>
                <label for="accion" class="block text-sm font-medium text-gray-700 mb-1">Acción *</label>
                <select id="accion" name="accion" required class="w-full rounded-md border border-gray-300 px-3 py-2">
                    <option value="encender">Encender</option>
                    <option value="apagar">Apagar</option>
                    <option value="toggle">Alternar</option>
                    <option value="capturar">Capturar imagen</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="hora_inicio" class="block text-sm font-medium text-gray-700 mb-1">Hora *</label>
                    <input type="time" id="hora_inicio" name="hora_inicio" required class="w-full rounded-md border border-gray-300 px-3 py-2">
                </div>
                <div>
                    <label for="hora_fin" class="block text-sm font-medium text-gray-700 mb-1">Hasta (opcional)</label>
                    <input type="time" id="hora_fin" name="hora_fin" class="w-full rounded-md border border-gray-300 px-3 py-2">
                </div>
            </div>
            <fieldset>
                <legend class="block text-sm font-medium text-gray-700 mb-1">Días</legend>
                <div class="flex flex-wrap gap-3">
                    <?php foreach ($dias as $n => $nombre): ?>
                        <label class="inline-flex items-center text-sm text-gray-700">
                            <input type="checkbox" name="dias_semana[]" value="<?= $n ?>" <?= $n <= 5 ? 'checked' : '' ?> class="mr-1"><?= $nombre ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>
            <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Crear programación</button>
        </form>
        <?php endif; ?>
    </div>

    <div class="lg:col-span-2 bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dispositivo</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acción</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Horario</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($programaciones as $p):
                        $diasTxt = implode(', ', array_map(fn($d) => $dias[(int)$d] ?? $d, array_filter(explode(',', (string)$p['dias_semana']))));
                    ?>
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-900"><?= htmlspecialchars($p['nombre']) ?></td>
                        <td class="px-4 py-3 text-sm text-gray-700"><?= htmlspecialchars($p['dispositivo_nombre']) ?></td>
                        <td class="px-4 py-3 text-sm text-gray-700"><?= htmlspecialchars(ucfirst($p['accion'])) ?></td>
                        <td class="px-4 py-3 text-sm text-gray-700"><?= substr($p['hora_inicio'], 0, 5) ?><?= $p['hora_fin'] ? ' – ' . substr($p['hora_fin'], 0, 5) : '' ?><br><span class="text-xs text-gray-500"><?= htmlspecialchars($diasTxt) ?></span></td>
                        <td class="px-4 py-3 text-sm">
                            <form method="POST" action="<?= url('dispositivos/programacion') ?>">
                                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                <button type="submit" class="px-2 py-1 text-xs font-medium rounded-full <?= $p['activo'] ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' ?>">
                                    <?= $p['activo'] ? 'Activa · desactivar' : 'Inactiva · activar' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($programaciones)): ?>
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No hay programaciones. Crea la primera con el formulario.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
