<!-- Header -->
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Módulo de Análisis de Datos</h2>
    <p class="text-gray-600">Análisis avanzado con integración PySpark</p>
</div>

<!-- Panel de analítica (PySpark) -->
<a href="<?= BASE_URL ?>/analisis/panel" class="block mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100">
    <div class="flex items-center justify-between">
        <div class="flex items-center">
            <i class="fas fa-chart-line text-blue-600 text-2xl mr-4"></i>
            <div>
                <p class="font-semibold text-blue-900">Panel de analítica</p>
                <p class="text-sm text-blue-700">Mora y riesgo, ahorro y socios, colocación y rentabilidad con datos reales calculados por PySpark.</p>
            </div>
        </div>
        <i class="fas fa-chevron-right text-blue-400"></i>
    </div>
</a>
<!-- Status Alert -->
<?php if (!$pysparkEnabled): ?>
<div class="mb-6 p-4 bg-yellow-100 border border-yellow-200 text-yellow-700 rounded-lg">
    <div class="flex items-start">
        <i class="fas fa-exclamation-triangle mt-0.5 mr-2"></i>
        <div>
            <p class="font-medium">Módulo de Análisis Deshabilitado</p>
            <p class="text-sm mt-1">El módulo de análisis está deshabilitado. Puedes habilitarlo en la configuración.</p>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Socios</p>
                <p class="text-2xl font-bold text-blue-600"><?= number_format($stats['total_socios']) ?></p>
            </div>
            <div class="p-3 bg-blue-100 rounded-full">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Créditos</p>
                <p class="text-2xl font-bold text-green-600"><?= number_format($stats['total_creditos']) ?></p>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
                <i class="fas fa-hand-holding-usd text-green-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Movimientos</p>
                <p class="text-2xl font-bold text-purple-600"><?= number_format($stats['total_movimientos']) ?></p>
            </div>
            <div class="p-3 bg-purple-100 rounded-full">
                <i class="fas fa-exchange-alt text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Análisis Ejecutados</p>
                <p class="text-2xl font-bold text-orange-600"><?= number_format($stats['total_analisis']) ?></p>
            </div>
            <div class="p-3 bg-orange-100 rounded-full">
                <i class="fas fa-chart-bar text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Analysis Types Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
    <!-- Comportamiento de Pago -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
        <div class="p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-blue-100 rounded-full mr-4">
                    <i class="fas fa-calendar-check text-blue-600 text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Comportamiento de Pago</h3>
                    <p class="text-sm text-gray-500">Analizar patrones de pago de socios</p>
                </div>
            </div>
            <button onclick="openAnalysisModal('comportamiento_pago')" 
                    class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-play mr-2"></i> Ejecutar Análisis
            </button>
        </div>
    </div>
    
    <!-- Predicción de Morosidad -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
        <div class="p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-red-100 rounded-full mr-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Predicción de Morosidad</h3>
                    <p class="text-sm text-gray-500">Identificar socios en riesgo</p>
                </div>
            </div>
            <button onclick="openAnalysisModal('prediccion_morosidad')" 
                    class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                <i class="fas fa-play mr-2"></i> Ejecutar Análisis
            </button>
        </div>
    </div>
    
    <!-- Segmentación de Socios -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
        <div class="p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-purple-100 rounded-full mr-4">
                    <i class="fas fa-layer-group text-purple-600 text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Segmentación de Socios</h3>
                    <p class="text-sm text-gray-500">Agrupar socios por características</p>
                </div>
            </div>
            <button onclick="openAnalysisModal('segmentacion_socios')" 
                    class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                <i class="fas fa-play mr-2"></i> Ejecutar Análisis
            </button>
        </div>
    </div>
    
    <!-- Análisis de Cartera -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
        <div class="p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-green-100 rounded-full mr-4">
                    <i class="fas fa-chart-pie text-green-600 text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Análisis de Cartera</h3>
                    <p class="text-sm text-gray-500">Distribución y calidad de cartera</p>
                </div>
            </div>
            <button onclick="openAnalysisModal('analisis_cartera')" 
                    class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                <i class="fas fa-play mr-2"></i> Ejecutar Análisis
            </button>
        </div>
    </div>
    
    <!-- Historial de Análisis -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
        <div class="p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-gray-100 rounded-full mr-4">
                    <i class="fas fa-history text-gray-600 text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Historial de Análisis</h3>
                    <p class="text-sm text-gray-500">Ver análisis anteriores</p>
                </div>
            </div>
            <a href="<?= BASE_URL ?>/analisis/historial" 
               class="w-full inline-block text-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                <i class="fas fa-list mr-2"></i> Ver Historial
            </a>
        </div>
    </div>
    
    <!-- Configuración -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
        <div class="p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-yellow-100 rounded-full mr-4">
                    <i class="fas fa-cog text-yellow-600 text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Configuración</h3>
                    <p class="text-sm text-gray-500">Configurar módulo PySpark</p>
                </div>
            </div>
            <a href="<?= BASE_URL ?>/analisis/configuracion" 
               class="w-full inline-block text-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition">
                <i class="fas fa-wrench mr-2"></i> Configurar
            </a>
        </div>
    </div>
</div>

<!-- Recent Analysis -->
<?php if (!empty($analisisRecientes)): ?>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800">Análisis Recientes</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuario</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tiempo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($analisisRecientes as $analisis): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-medium text-gray-900">
                            <?= ucfirst(str_replace('_', ' ', $analisis['tipo_analisis'])) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm text-gray-600"><?= htmlspecialchars($analisis['usuario_nombre']) ?></span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm text-gray-600"><?= date('d/m/Y H:i', strtotime($analisis['fecha_inicio'])) ?></span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm text-gray-600"><?= $analisis['tiempo_ejecucion'] ?? 0 ?>s</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php
                        $statusClass = [
                            'completado' => 'bg-green-100 text-green-800',
                            'iniciado' => 'bg-yellow-100 text-yellow-800',
                            'error' => 'bg-red-100 text-red-800'
                        ];
                        $class = $statusClass[$analisis['estatus']] ?? 'bg-gray-100 text-gray-800';
                        ?>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $class ?>">
                            <?= ucfirst($analisis['estatus']) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <?php if ($analisis['estatus'] === 'completado'): ?>
                        <a href="<?= BASE_URL ?>/analisis/resultado/<?= $analisis['id'] ?>" 
                           class="text-blue-600 hover:text-blue-800 mr-3">
                            <i class="fas fa-eye"></i> Ver
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Modal for Analysis Parameters -->
<div id="analysisModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold text-gray-800" id="modalTitle">Ejecutar Análisis</h3>
            <button onclick="closeAnalysisModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <form method="POST" action="<?= BASE_URL ?>/analisis/ejecutar" id="analysisForm">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="tipo_analisis" id="tipo_analisis_input">
            
            <div id="parametrosContainer" class="space-y-4 mb-6">
                <!-- Parameters will be dynamically inserted here -->
            </div>
            
            <div class="flex justify-end space-x-4">
                <button type="button" onclick="closeAnalysisModal()" 
                        class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                    Cancelar
                </button>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-play mr-2"></i> Ejecutar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const analysisParams = {
    'comportamiento_pago': {
        title: 'Comportamiento de Pago',
        fields: [
            {
                name: 'fecha_inicio',
                label: 'Fecha Inicio',
                type: 'date',
                required: true
            },
            {
                name: 'fecha_fin',
                label: 'Fecha Fin',
                type: 'date',
                required: true
            },
            {
                name: 'tipo_credito',
                label: 'Tipo de Crédito',
                type: 'select',
                options: ['Todos', 'Personal', 'Automotriz', 'Hipotecario'],
                required: false
            }
        ]
    },
    'prediccion_morosidad': {
        title: 'Predicción de Morosidad',
        fields: [
            {
                name: 'dias_anticipacion',
                label: 'Días de Anticipación',
                type: 'number',
                value: 30,
                required: true
            },
            {
                name: 'umbral_probabilidad',
                label: 'Umbral de Probabilidad',
                type: 'number',
                step: '0.1',
                min: '0',
                max: '1',
                value: 0.7,
                required: true
            }
        ]
    },
    'segmentacion_socios': {
        title: 'Segmentación de Socios',
        fields: [
            {
                name: 'num_clusters',
                label: 'Número de Clusters',
                type: 'number',
                value: 5,
                min: '2',
                max: '10',
                required: true
            }
        ]
    },
    'analisis_cartera': {
        title: 'Análisis de Cartera',
        fields: [
            {
                name: 'fecha_corte',
                label: 'Fecha de Corte',
                type: 'date',
                value: '<?= date('Y-m-d') ?>',
                required: true
            },
            {
                name: 'incluir_historico',
                label: 'Incluir Histórico',
                type: 'checkbox',
                value: '1',
                checked: true
            }
        ]
    }
};

function openAnalysisModal(tipo) {
    const modal = document.getElementById('analysisModal');
    const modalTitle = document.getElementById('modalTitle');
    const tipoInput = document.getElementById('tipo_analisis_input');
    const parametrosContainer = document.getElementById('parametrosContainer');
    
    const config = analysisParams[tipo];
    
    if (!config) {
        console.error('Tipo de análisis no encontrado:', tipo);
        return;
    }
    
    modalTitle.textContent = config.title;
    tipoInput.value = tipo;
    
    // Build form fields
    parametrosContainer.innerHTML = config.fields.map(field => {
        let fieldHtml = `<div>`;
        fieldHtml += `<label class="block text-sm font-medium text-gray-700 mb-1">${field.label}${field.required ? ' *' : ''}</label>`;
        
        if (field.type === 'select') {
            fieldHtml += `<select name="${field.name}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" ${field.required ? 'required' : ''}>`;
            (field.options || []).forEach(opt => {
                fieldHtml += `<option value="${opt.toLowerCase()}">${opt}</option>`;
            });
            fieldHtml += `</select>`;
        } else if (field.type === 'checkbox') {
            fieldHtml += `<input type="checkbox" name="${field.name}" value="${field.value || '1'}" ${field.checked ? 'checked' : ''} class="mr-2">`;
        } else {
            const attrs = [];
            if (field.type) attrs.push(`type="${field.type}"`);
            if (field.value) attrs.push(`value="${field.value}"`);
            if (field.min) attrs.push(`min="${field.min}"`);
            if (field.max) attrs.push(`max="${field.max}"`);
            if (field.step) attrs.push(`step="${field.step}"`);
            if (field.required) attrs.push('required');
            
            fieldHtml += `<input name="${field.name}" ${attrs.join(' ')} class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">`;
        }
        
        fieldHtml += `</div>`;
        return fieldHtml;
    }).join('');
    
    modal.classList.remove('hidden');
}

function closeAnalysisModal() {
    const modal = document.getElementById('analysisModal');
    modal.classList.add('hidden');
}
</script>
