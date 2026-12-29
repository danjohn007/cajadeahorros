<?php
/** Expediente digital de una solicitud */
?>
<div class="max-w-4xl mx-auto space-y-6">
    <a href="<?= BASE_URL ?>/solicitudes" class="inline-block text-gray-600 hover:text-gray-800"><i class="fas fa-arrow-left mr-2"></i>Solicitudes</a>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-3">Documentos de <?= htmlspecialchars($solicitud['numero_credito'] ?? '') ?></h2>
        <?php if (empty($documentos)): ?>
        <p class="text-gray-500">El expediente está vacío. Sube el primer documento abajo.</p>
        <?php else: ?>
        <ul class="divide-y">
            <?php foreach ($documentos as $d): ?>
            <li class="py-3 flex justify-between gap-4">
                <span><?= htmlspecialchars($d['nombre_archivo']) ?><br><span class="text-sm text-gray-500"><?= htmlspecialchars(str_replace('_', ' ', $d['tipo'])) ?> · <?= date('d/m/Y H:i', strtotime($d['fecha_subida'])) ?></span></span>
                <a href="<?= BASE_URL ?>/solicitudes/documento/<?= (int)$d['id'] ?>" class="text-blue-600 hover:text-blue-800 self-center"><i class="fas fa-download mr-1"></i>Descargar</a>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </div>
    <form method="POST" enctype="multipart/form-data" action="<?= BASE_URL ?>/solicitudes/expediente/<?= (int)$solicitud['id'] ?>" class="bg-white rounded-lg shadow p-6 space-y-4">
        <?= csrf_field() ?>
        <h2 class="font-semibold text-gray-800">Subir documento</h2>
        <label class="block text-sm text-gray-700">Tipo
            <select name="tipo" class="border rounded px-3 py-2 mt-2 block">
                <option value="identificacion">Identificación</option>
                <option value="comprobante_domicilio">Comprobante de domicilio</option>
                <option value="comprobante_ingresos">Comprobante de ingresos</option>
                <option value="otro">Otro</option>
            </select>
        </label>
        <label class="block text-sm text-gray-700">Archivo (JPG, PNG o PDF, máximo 5 MB)<input type="file" name="documento" accept=".jpg,.jpeg,.png,.pdf" class="block mt-2" required></label>
        <div class="flex justify-end"><button type="submit" class="bg-primary-800 hover:bg-primary-700 text-white px-6 py-2 rounded"><i class="fas fa-upload mr-2"></i>Subir</button></div>
    </form>
</div>
