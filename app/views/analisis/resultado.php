<!-- Header -->
<div class="mb-6">
    <a href="<?= BASE_URL ?>/analisis/historial" class="text-blue-600 hover:text-blue-800 mb-2 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Volver al Historial
    </a>
    <h2 class="text-2xl font-bold text-gray-800">Resultado de Análisis</h2>
    <p class="text-gray-600"><?= ucwords(str_replace('_', ' ', $analisis['tipo_analisis'])) ?></p>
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
    // Display results based on analysis type
    $resultado = $analisis['resultado'];
    ?>
    
    <?php if ($analisis['tipo_analisis'] === 'comportamiento_pago'): ?>
        <!-- Payment Behavior Results -->
        <?php if (isset($resultado['metricas'])): ?>
        <div class="mb-6">
            <h4 class="font-semibold text-gray-700 mb-3">Métricas de Pago</h4>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php foreach ($resultado['metricas'] as $key => $value): ?>
                <div class="p-4 bg-blue-50 rounded-lg text-center">
                    <p class="text-sm text-gray-600"><?= ucwords(str_replace('_', ' ', $key)) ?></p>
                    <p class="text-2xl font-bold text-blue-600"><?= number_format($value, 1) ?>%</p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if (isset($resultado['tendencias'])): ?>
        <div>
            <h4 class="font-semibold text-gray-700 mb-3">Tendencias</h4>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left">Mes</th>
                            <th class="px-4 py-2 text-left">Puntual</th>
                            <th class="px-4 py-2 text-left">Atrasado</th>
                            <th class="px-4 py-2 text-left">Muy Atrasado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultado['tendencias'] as $t): ?>
                        <tr class="border-t">
                            <td class="px-4 py-2"><?= $t['mes'] ?></td>
                            <td class="px-4 py-2 text-green-600"><?= $t['puntual'] ?>%</td>
                            <td class="px-4 py-2 text-yellow-600"><?= $t['atrasado'] ?>%</td>
                            <td class="px-4 py-2 text-red-600"><?= $t['muy_atrasado'] ?>%</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
        
    <?php elseif ($analisis['tipo_analisis'] === 'prediccion_morosidad'): ?>
        <!-- Delinquency Prediction Results -->
        <?php if (isset($resultado['socios_en_riesgo'])): ?>
        <div class="mb-6">
            <h4 class="font-semibold text-gray-700 mb-3">Socios en Riesgo</h4>
            <div class="space-y-3">
                <?php foreach ($resultado['socios_en_riesgo'] as $socio): ?>
                <div class="p-4 bg-red-50 rounded-lg flex justify-between items-center">
                    <div>
                        <p class="font-medium text-gray-900"><?= $socio['nombre'] ?></p>
                        <p class="text-sm text-gray-600"><?= $socio['numero_socio'] ?></p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Probabilidad</p>
                        <p class="text-xl font-bold text-red-600"><?= number_format($socio['probabilidad'] * 100, 0) ?>%</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Monto en Riesgo</p>
                        <p class="text-xl font-bold text-red-600">$<?= number_format($socio['monto_en_riesgo'], 2) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
    <?php elseif ($analisis['tipo_analisis'] === 'segmentacion_socios'): ?>
        <!-- Member Segmentation Results -->
        <?php if (isset($resultado['clusters'])): ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <?php foreach ($resultado['clusters'] as $cluster): ?>
            <div class="p-6 bg-gradient-to-br from-purple-50 to-pink-50 rounded-lg">
                <h5 class="font-bold text-lg text-purple-900 mb-2"><?= $cluster['nombre'] ?></h5>
                <p class="text-sm text-purple-700 mb-3"><?= $cluster['caracteristicas'] ?></p>
                <div class="space-y-2">
                    <p class="text-sm text-purple-600">Tamaño: <strong><?= $cluster['tamaño'] ?></strong> socios</p>
                    <p class="text-sm text-purple-600">Saldo Promedio: <strong>$<?= number_format($cluster['saldo_promedio'], 2) ?></strong></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
    <?php elseif ($analisis['tipo_analisis'] === 'analisis_cartera'): ?>
        <!-- Portfolio Analysis Results -->
        <?php if (isset($resultado['resumen'])): ?>
        <div class="mb-6">
            <h4 class="font-semibold text-gray-700 mb-3">Resumen de Cartera</h4>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <?php foreach ($resultado['resumen'] as $key => $value): ?>
                <div class="p-4 bg-green-50 rounded-lg text-center">
                    <p class="text-sm text-gray-600"><?= ucwords(str_replace('_', ' ', $key)) ?></p>
                    <p class="text-xl font-bold text-green-600">
                        <?php if (strpos($key, 'cartera') !== false || strpos($key, 'promedio') !== false): ?>
                            $<?= number_format($value, 2) ?>
                        <?php elseif (strpos($key, 'indice') !== false || strpos($key, 'tasa') !== false): ?>
                            <?= number_format($value, 2) ?>%
                        <?php else: ?>
                            <?= number_format($value, 2) ?>
                        <?php endif; ?>
                    </p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if (isset($resultado['distribucion_plazos'])): ?>
        <div>
            <h4 class="font-semibold text-gray-700 mb-3">Distribución por Plazos</h4>
            <div class="space-y-2">
                <?php foreach ($resultado['distribucion_plazos'] as $plazo): ?>
                <div class="flex items-center space-x-4">
                    <div class="w-32 text-sm text-gray-600"><?= $plazo['plazo'] ?></div>
                    <div class="flex-1 bg-gray-200 rounded-full h-8">
                        <?php 
                        $total = array_sum(array_column($resultado['distribucion_plazos'], 'monto'));
                        $percentage = ($plazo['monto'] / $total) * 100;
                        ?>
                        <div class="bg-green-500 h-8 rounded-full flex items-center px-3" style="width: <?= $percentage ?>%">
                            <span class="text-white text-xs font-medium">$<?= number_format($plazo['monto'], 0) ?></span>
                        </div>
                    </div>
                    <div class="w-20 text-sm text-gray-600 text-right"><?= $plazo['cantidad'] ?> créditos</div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
    <?php else: ?>
        <!-- Generic JSON display for other types -->
        <pre class="bg-gray-50 p-4 rounded-lg overflow-x-auto"><code><?= json_encode($resultado, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?></code></pre>
    <?php endif; ?>
    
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
