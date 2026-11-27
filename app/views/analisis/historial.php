<!-- Header -->
<div class="mb-6">
    <a href="<?= BASE_URL ?>/analisis" class="text-blue-600 hover:text-blue-800 mb-2 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Volver a Análisis
    </a>
    <h2 class="text-2xl font-bold text-gray-800">Historial de Análisis</h2>
    <p class="text-gray-600">Registro de todos los análisis ejecutados</p>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm p-6 mb-6">
    <form method="GET" action="<?= BASE_URL ?>/analisis/historial" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Análisis</label>
            <select name="tipo" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Todos los tipos</option>
                <option value="comportamiento_pago" <?= $tipoFiltro === 'comportamiento_pago' ? 'selected' : '' ?>>Comportamiento de Pago</option>
                <option value="prediccion_morosidad" <?= $tipoFiltro === 'prediccion_morosidad' ? 'selected' : '' ?>>Predicción de Morosidad</option>
                <option value="segmentacion_socios" <?= $tipoFiltro === 'segmentacion_socios' ? 'selected' : '' ?>>Segmentación de Socios</option>
                <option value="analisis_cartera" <?= $tipoFiltro === 'analisis_cartera' ? 'selected' : '' ?>>Análisis de Cartera</option>
            </select>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
            <select name="estatus" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Todos los estados</option>
                <option value="completado" <?= $estatusFiltro === 'completado' ? 'selected' : '' ?>>Completado</option>
                <option value="error" <?= $estatusFiltro === 'error' ? 'selected' : '' ?>>Error</option>
                <option value="iniciado" <?= $estatusFiltro === 'iniciado' ? 'selected' : '' ?>>Iniciado</option>
            </select>
        </div>
        
        <div class="flex items-end">
            <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-filter mr-2"></i> Filtrar
            </button>
        </div>
    </form>
</div>

<!-- Results -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <?php if (empty($analisis)): ?>
    <div class="text-center py-12">
        <i class="fas fa-inbox text-gray-400 text-6xl mb-4"></i>
        <p class="text-gray-500 text-lg">No se encontraron análisis</p>
        <a href="<?= BASE_URL ?>/analisis" class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-plus mr-2"></i> Ejecutar Nuevo Análisis
        </a>
    </div>
    <?php else: ?>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuario</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tiempo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($analisis as $a): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-mono text-gray-900">#<?= $a['id'] ?></span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-medium text-gray-900">
                            <?= ucwords(str_replace('_', ' ', $a['tipo_analisis'])) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm text-gray-600"><?= htmlspecialchars($a['usuario_nombre']) ?></span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm text-gray-600">
                            <?= date('d/m/Y H:i', strtotime($a['fecha_inicio'])) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm text-gray-600">
                            <?= $a['tiempo_ejecucion'] ? number_format($a['tiempo_ejecucion'], 1) . 's' : '-' ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php
                        $statusClass = [
                            'completado' => 'bg-green-100 text-green-800',
                            'iniciado' => 'bg-yellow-100 text-yellow-800',
                            'error' => 'bg-red-100 text-red-800'
                        ];
                        $class = $statusClass[$a['estatus']] ?? 'bg-gray-100 text-gray-800';
                        ?>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $class ?>">
                            <?= ucfirst($a['estatus']) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <?php if ($a['estatus'] === 'completado'): ?>
                        <a href="<?= BASE_URL ?>/analisis/resultado/<?= $a['id'] ?>" 
                           class="text-blue-600 hover:text-blue-800 mr-3"
                           title="Ver resultados">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="<?= BASE_URL ?>/analisis/exportar/<?= $a['id'] ?>?formato=json" 
                           class="text-green-600 hover:text-green-800 mr-3"
                           title="Exportar JSON">
                            <i class="fas fa-download"></i>
                        </a>
                        <a href="<?= BASE_URL ?>/analisis/exportar/<?= $a['id'] ?>?formato=csv" 
                           class="text-purple-600 hover:text-purple-800"
                           title="Exportar CSV">
                            <i class="fas fa-file-csv"></i>
                        </a>
                        <?php elseif ($a['estatus'] === 'error'): ?>
                        <span class="text-red-600" title="<?= htmlspecialchars($a['mensaje_error'] ?? '') ?>">
                            <i class="fas fa-exclamation-circle"></i> Error
                        </span>
                        <?php else: ?>
                        <span class="text-yellow-600">
                            <i class="fas fa-spinner fa-spin"></i> En proceso
                        </span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="bg-gray-50 px-6 py-4 flex items-center justify-between border-t border-gray-200">
        <div class="text-sm text-gray-700">
            Mostrando página <?= $page ?> de <?= $totalPages ?> (<?= $total ?> resultados)
        </div>
        <div class="flex space-x-2">
            <?php if ($page > 1): ?>
            <a href="<?= BASE_URL ?>/analisis/historial?page=<?= $page - 1 ?>&tipo=<?= urlencode($tipoFiltro) ?>&estatus=<?= urlencode($estatusFiltro) ?>" 
               class="px-3 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                <i class="fas fa-chevron-left"></i>
            </a>
            <?php endif; ?>
            
            <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
            <a href="<?= BASE_URL ?>/analisis/historial?page=<?= $i ?>&tipo=<?= urlencode($tipoFiltro) ?>&estatus=<?= urlencode($estatusFiltro) ?>" 
               class="px-4 py-2 <?= $i === $page ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50' ?> border border-gray-300 rounded-lg transition">
                <?= $i ?>
            </a>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
            <a href="<?= BASE_URL ?>/analisis/historial?page=<?= $page + 1 ?>&tipo=<?= urlencode($tipoFiltro) ?>&estatus=<?= urlencode($estatusFiltro) ?>" 
               class="px-3 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                <i class="fas fa-chevron-right"></i>
            </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>
