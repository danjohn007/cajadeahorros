<?php
/** Formulario compartido: $titulo, $accion, $volver, $campos, $errors */
?>
<div class="max-w-2xl mx-auto">
    <a href="<?= url($volver) ?>" class="inline-block mb-4 text-gray-600 hover:text-gray-800"><i class="fas fa-arrow-left mr-2"></i>Regresar</a>
    <?php if (!empty($errors)): ?>
    <div class="bg-red-100 text-red-800 rounded p-4 mb-4" role="alert"><?= htmlspecialchars(implode(' ', $errors)) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= url($accion) ?>" class="bg-white rounded-lg shadow p-6 space-y-4">
        <?= csrf_field() ?>
        <h2 class="text-lg font-semibold"><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8', false) ?></h2>
        <?php foreach ($campos as $nombre => [$etiqueta, $tipo, $valor]): ?>
        <?php if ($tipo === 'checkbox'): ?>
        <label class="flex items-center gap-2 text-sm text-gray-700"><input type="checkbox" name="<?= $nombre ?>" value="1" <?= $valor ? 'checked' : '' ?>> <?= $etiqueta ?></label>
        <?php else: ?>
        <div>
            <label for="<?= $nombre ?>" class="block text-sm font-medium text-gray-700 mb-2"><?= $etiqueta ?></label>
            <?php if ($tipo === 'textarea'): ?>
            <textarea id="<?= $nombre ?>" name="<?= $nombre ?>" rows="3" class="w-full border rounded px-3 py-2"><?= htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8', false) ?></textarea>
            <?php else: ?>
            <input type="<?= $tipo ?>" id="<?= $nombre ?>" name="<?= $nombre ?>" value="<?= htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8', false) ?>" class="w-full border rounded px-3 py-2" <?= $tipo === 'password' ? 'autocomplete="new-password"' : '' ?> <?= $nombre === 'nombre' ? 'required' : '' ?>>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        <?php endforeach; ?>
        <div class="flex justify-end">
            <button type="submit" class="bg-primary-800 hover:bg-primary-700 text-white px-6 py-2 rounded"><i class="fas fa-save mr-2"></i>Guardar</button>
        </div>
    </form>
</div>
