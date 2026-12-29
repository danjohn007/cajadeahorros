<?php
/** Catálogo de beneficios y promociones */
?>
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex justify-between items-center">
        <p class="text-gray-600">Catálogo informativo: no cambia tasas ni comisiones de los créditos.</p>
        <a href="<?= BASE_URL ?>/productos-financieros" class="text-gray-600 hover:text-gray-800 whitespace-nowrap"><i class="fas fa-arrow-left mr-2"></i>Regresar</a>
    </div>

    <?php if (empty($beneficios)): ?>
    <p class="bg-white rounded-lg shadow p-6 text-gray-500">Todavía no hay promociones registradas. Agrega la primera con el formulario de abajo.</p>
    <?php endif; ?>
    <?php foreach ($beneficios as $b): ?>
    <section class="bg-white rounded-lg shadow p-6 flex justify-between gap-4">
        <div>
            <h2 class="font-semibold text-gray-800"><?= htmlspecialchars($b['nombre']) ?></h2>
            <p class="text-sm text-gray-600 whitespace-pre-line"><?= htmlspecialchars($b['descripcion']) ?></p>
            <?php if ($b['vigencia']): ?><p class="text-xs text-gray-500 mt-2">Vigente hasta <?= date('d/m/Y', strtotime($b['vigencia'])) ?><?= $b['vigencia'] < date('Y-m-d') ? ' (vencida)' : '' ?></p><?php endif; ?>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/productos-financieros/beneficios" onsubmit="return confirm('¿Eliminar esta promoción?')">
            <?= csrf_field() ?>
            <input type="hidden" name="eliminar" value="<?= htmlspecialchars($b['id']) ?>">
            <button type="submit" class="text-red-600 hover:text-red-800" aria-label="Eliminar"><i class="fas fa-trash"></i></button>
        </form>
    </section>
    <?php endforeach; ?>

    <form method="POST" action="<?= BASE_URL ?>/productos-financieros/beneficios" class="bg-white rounded-lg shadow p-6 space-y-4">
        <?= csrf_field() ?>
        <h2 class="font-semibold text-gray-800">Nueva promoción</h2>
        <label class="block text-sm text-gray-700">Nombre<input type="text" name="nombre" maxlength="150" class="w-full border rounded px-3 py-2 mt-2" required></label>
        <label class="block text-sm text-gray-700">Descripción y requisitos<textarea name="descripcion" rows="3" class="w-full border rounded px-3 py-2 mt-2" required></textarea></label>
        <label class="block text-sm text-gray-700">Vigente hasta (opcional)<input type="date" name="vigencia" class="border rounded px-3 py-2 mt-2 block"></label>
        <div class="flex justify-end"><button type="submit" class="bg-primary-800 hover:bg-primary-700 text-white px-6 py-2 rounded"><i class="fas fa-plus mr-2"></i>Agregar</button></div>
    </form>
</div>
