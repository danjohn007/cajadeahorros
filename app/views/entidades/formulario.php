<?php
/**
 * Formulario genérico de Entidades
 */
?>
<div class="max-w-2xl mx-auto">
    <a href="<?= BASE_URL ?>/<?= $volver ?>" class="inline-block mb-4 text-gray-600 hover:text-gray-800"><i class="fas fa-arrow-left mr-2"></i>Regresar</a>

    <?php if (!empty($error)): ?>
    <div class="bg-red-100 text-red-800 rounded p-4 mb-4" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/entidades/<?= $accion ?>" class="bg-white rounded-lg shadow p-6 space-y-4">
        <?= csrf_field() ?>
        <?php if (isset($registro['producto_id'])): ?>
        <input type="hidden" name="producto_id" value="<?= (int)$registro['producto_id'] ?>">
        <?php endif; ?>

        <?php foreach ($campos as $nombre => $def): ?>
        <?php [$etiqueta, $tipo] = $def; $valor = htmlspecialchars((string)($registro[$nombre] ?? '')); ?>
        <?php if ($tipo === 'checkbox'): ?>
        <label class="flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="<?= $nombre ?>" value="1" <?= !empty($registro[$nombre]) ? 'checked' : '' ?> <?= $soloLectura ? 'disabled' : '' ?>> <?= $etiqueta ?>
        </label>
        <?php else: ?>
        <div>
            <label for="<?= $nombre ?>" class="block text-sm font-medium text-gray-700 mb-2"><?= $etiqueta ?></label>
            <?php if ($tipo === 'select'): ?>
            <select id="<?= $nombre ?>" name="<?= $nombre ?>" class="w-full border rounded px-3 py-2" <?= !empty($def[2]) ? 'required' : '' ?> <?= $soloLectura ? 'disabled' : '' ?>>
                <option value="">Seleccione...</option>
                <?php foreach ($def[3] as $clave => $texto): ?>
                <option value="<?= (int)$clave ?>" <?= (string)$clave === $valor ? 'selected' : '' ?>><?= htmlspecialchars($texto) ?></option>
                <?php endforeach; ?>
            </select>
            <?php elseif ($tipo === 'textarea'): ?>
            <textarea id="<?= $nombre ?>" name="<?= $nombre ?>" rows="3" class="w-full border rounded px-3 py-2" <?= $soloLectura ? 'readonly' : '' ?>><?= $valor ?></textarea>
            <?php else: ?>
            <input type="<?= $tipo ?>" id="<?= $nombre ?>" name="<?= $nombre ?>" value="<?= $valor ?>" class="w-full border rounded px-3 py-2"
                   <?= $tipo === 'number' ? 'step="0.01"' : '' ?> <?= !empty($def[2]) ? 'required' : '' ?> <?= $soloLectura ? 'readonly' : '' ?>>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        <?php endforeach; ?>

        <?php if (!$soloLectura): ?>
        <div class="flex justify-end">
            <button type="submit" class="bg-primary-800 hover:bg-primary-700 text-white px-6 py-2 rounded"><i class="fas fa-save mr-2"></i>Guardar</button>
        </div>
        <?php endif; ?>
    </form>
</div>
