<?php
/** Evaluación preliminar de una solicitud */
$excede = $solicitud['plazo_meses'] > $plazo_maximo_permitido;
?>
<div class="max-w-4xl mx-auto space-y-6">
    <a href="<?= BASE_URL ?>/solicitudes" class="inline-block text-gray-600 hover:text-gray-800"><i class="fas fa-arrow-left mr-2"></i>Solicitudes</a>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4"><?= htmlspecialchars($solicitud['numero_credito'] . ' · ' . $solicitud['nombre'] . ' ' . $solicitud['apellido_paterno']) ?></h2>
        <dl class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div><dt class="text-sm text-gray-500">Monto solicitado</dt><dd>$<?= number_format((float)$solicitud['monto_solicitado'], 2) ?></dd></div>
            <div><dt class="text-sm text-gray-500">Plazo</dt><dd><?= (int)$solicitud['plazo_meses'] ?> meses</dd></div>
            <div><dt class="text-sm text-gray-500">Edad del socio</dt><dd><?= empty($solicitud['fecha_nacimiento']) ? 'Sin fecha de nacimiento' : (int)$edad . ' años' ?></dd></div>
            <div><dt class="text-sm text-gray-500">Estado</dt><dd><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $solicitud['estatus']))) ?></dd></div>
        </dl>
        <p class="mt-4 rounded p-3 <?= $excede ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' ?>">
            <?= $excede ? "El plazo pedido supera el máximo de $plazo_maximo_permitido meses para su edad." : 'El plazo está dentro de lo permitido para su edad.' ?>
        </p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-3">Requisitos de apertura</h2>
        <?php if (empty($checklist)): ?>
        <p class="text-gray-500">No hay una lista de requisitos activa para aperturas.</p>
        <?php else: ?>
        <ul class="divide-y">
            <?php foreach ($checklist as $item): ?>
            <li class="py-2 flex justify-between gap-4"><span><?= htmlspecialchars($item['descripcion']) ?></span><span class="text-sm text-gray-500"><?= $item['requerido'] ? 'Obligatorio' : 'Opcional' ?></span></li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </div>
    <div class="flex justify-end gap-3">
        <a href="<?= BASE_URL ?>/solicitudes/expediente/<?= (int)$solicitud['id'] ?>" class="px-4 py-2 border rounded hover:bg-gray-50">Ver expediente</a>
        <a href="<?= BASE_URL ?>/creditos/propuesta/<?= (int)$solicitud['id'] ?>" class="bg-primary-800 hover:bg-primary-700 text-white px-4 py-2 rounded">Preparar propuesta</a>
    </div>
</div>
