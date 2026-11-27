<!-- Header -->
<div class="mb-6">
    <a href="<?= BASE_URL ?>/analisis/historial" class="text-blue-600 hover:text-blue-800 mb-2 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Volver al Historial
    </a>
    <h2 class="text-2xl font-bold text-gray-800">Resultado de Análisis</h2>
    <p class="text-gray-600"><?= ucwords(str_replace('_', ' ', $analisis['tipo_analisis'])) ?> · datos reales calculados con PySpark</p>
</div>

<!-- Analysis Info -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <p class="text-sm text-gray-500">ID de Análisis</p>
        <p class="text-xl font-bold text-gray-800">#<?= $analisis['id'] ?></p>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-6">
        <p class="text-sm text-gray-500">Ejecutado por</p>
        <p class="text-xl font-bold text-gray-800"><?= htmlspecialchars($analisis['usuario_nombre']) ?></p>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-6">
        <p class="text-sm text-gray-500">Fecha</p>
        <p class="text-xl font-bold text-gray-800"><?= date('d/m/Y H:i', strtotime($analisis['fecha_inicio'])) ?></p>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-6">
        <p class="text-sm text-gray-500">Tiempo de Ejecución</p>
        <p class="text-xl font-bold text-gray-800"><?= $analisis['tiempo_ejecucion'] ? number_format($analisis['tiempo_ejecucion'], 2) . 's' : '-' ?></p>
    </div>
</div>

<!-- Parameters -->
<?php if (!empty($analisis['parametros'])): ?>
<div class="bg-white rounded-xl shadow-sm p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">
        <i class="fas fa-sliders-h text-blue-500 mr-2"></i> Parámetros Utilizados
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?php foreach ($analisis['parametros'] as $key => $value): ?>
        <div class="p-3 bg-gray-50 rounded-lg">
            <p class="text-sm text-gray-600"><?= ucwords(str_replace('_', ' ', $key)) ?></p>
            <p class="font-medium text-gray-900">
                <?php if (is_array($value)): ?>
                    <?= implode(', ', $value) ?>
                <?php else: ?>
                    <?= htmlspecialchars($value) ?>
                <?php endif; ?>
            </p>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Results -->
<div class="bg-white rounded-xl shadow-sm p-6 mb-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-800">
            <i class="fas fa-chart-bar text-green-500 mr-2"></i> Resultados del Análisis
        </h3>
        <div class="space-x-2">
            <a href="<?= BASE_URL ?>/analisis/exportar/<?= $analisis['id'] ?>?formato=json" 
               class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                <i class="fas fa-download mr-2"></i> Exportar JSON
            </a>
            <a href="<?= BASE_URL ?>/analisis/exportar/<?= $analisis['id'] ?>?formato=csv" 
               class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                <i class="fas fa-file-csv mr-2"></i> Exportar CSV
            </a>
        </div>
    </div>
    
    <?php if (empty($analisis['resultado'])): ?>
    <div class="text-center py-12">
        <i class="fas fa-exclamation-circle text-yellow-400 text-6xl mb-4"></i>
        <p class="text-gray-500 text-lg">No hay resultados disponibles</p>
    </div>
    <?php else: ?>
    
    <?php
    require_once __DIR__ . '/_modelo.php';
    analisis_modelo($analisis['tipo_analisis'], $analisis['resultado'], 'res', []);
    ?>

    <?php endif; ?>
</div>

<!-- Actions -->
<div class="flex justify-end space-x-4">
    <a href="<?= BASE_URL ?>/analisis/historial" 
       class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
        Volver al Historial
    </a>
    <a href="<?= BASE_URL ?>/analisis" 
       class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
        Ejecutar Nuevo Análisis
    </a>
</div>
