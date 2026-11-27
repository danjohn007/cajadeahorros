<!-- Header -->
<div class="mb-6">
    <a href="<?= BASE_URL ?>/creditos" class="text-blue-600 hover:text-blue-800 mb-2 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Volver a Créditos
    </a>
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Constructor de Formularios</h2>
        <p class="text-gray-600">Definir campos personalizados para cada tipo de crédito usando Drag & Drop</p>
    </div>
</div>

<!-- Info Card -->
<div class="bg-purple-50 rounded-lg p-6 mb-6">
    <h3 class="font-semibold text-purple-800 mb-2">
        <i class="fas fa-info-circle mr-2"></i> Selecciona un Tipo de Crédito
    </h3>
    <p class="text-purple-700 text-sm">
        Elige el tipo de crédito para el cual deseas configurar los campos del formulario. 
        Podrás agregar, eliminar y ordenar campos usando la funcionalidad de arrastrar y soltar.
    </p>
</div>

<!-- Grid de Tipos de Crédito -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($tipos as $tipo): ?>
    <a href="<?= BASE_URL ?>/creditos/tipo/<?= $tipo['id'] ?>/campos" 
       class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition-all transform hover:scale-105 block">
        <div class="p-6">
            <!-- Header -->
            <div class="flex justify-between items-start mb-4">
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2"><?= htmlspecialchars($tipo['nombre']) ?></h3>
                    <p class="text-sm text-gray-500"><?= htmlspecialchars($tipo['descripcion']) ?></p>
                </div>
                <div class="ml-3">
                    <div class="bg-purple-100 rounded-full p-3">
                        <i class="fas fa-tools text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <!-- Stats -->
            <div class="border-t border-gray-200 pt-4 mt-4">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-xs text-gray-500">Campos Configurados</p>
                        <p class="text-2xl font-bold text-purple-600"><?= $tipo['total_campos'] ?? 0 ?></p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500">Tasa de Interés</p>
                        <p class="text-lg font-semibold text-gray-700"><?= number_format($tipo['tasa_interes'] * 100, 2) ?>%</p>
                    </div>
                </div>
            </div>
            
            <!-- Action Button -->
            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="flex items-center justify-between text-purple-600 font-medium">
                    <span><i class="fas fa-edit mr-2"></i> Configurar Campos</span>
                    <i class="fas fa-arrow-right"></i>
                </div>
            </div>
        </div>
    </a>
    <?php endforeach; ?>
    
    <?php if (empty($tipos)): ?>
    <div class="col-span-3 text-center py-12">
        <i class="fas fa-folder-open text-gray-400 text-6xl mb-4"></i>
        <p class="text-gray-500 text-lg mb-2">No hay tipos de crédito activos</p>
        <p class="text-gray-400 text-sm mb-4">Crea y activa tipos de crédito para poder configurar sus campos</p>
        <a href="<?= BASE_URL ?>/creditos/tipos" class="inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-list mr-2"></i> Ver Catálogo de Tipos
        </a>
    </div>
    <?php endif; ?>
</div>

<!-- Features Info -->
<div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white rounded-lg p-5 shadow-sm">
        <div class="flex items-center mb-3">
            <div class="bg-blue-100 rounded-lg p-2 mr-3">
                <i class="fas fa-mouse-pointer text-blue-600"></i>
            </div>
            <h4 class="font-semibold text-gray-800">Drag & Drop</h4>
        </div>
        <p class="text-sm text-gray-600">Arrastra y suelta campos para ordenarlos de manera intuitiva</p>
    </div>
    
    <div class="bg-white rounded-lg p-5 shadow-sm">
        <div class="flex items-center mb-3">
            <div class="bg-green-100 rounded-lg p-2 mr-3">
                <i class="fas fa-list-ul text-green-600"></i>
            </div>
            <h4 class="font-semibold text-gray-800">Tipos de Campo</h4>
        </div>
        <p class="text-sm text-gray-600">Texto, número, fecha, selección, checkbox, archivo y más</p>
    </div>
    
    <div class="bg-white rounded-lg p-5 shadow-sm">
        <div class="flex items-center mb-3">
            <div class="bg-purple-100 rounded-lg p-2 mr-3">
                <i class="fas fa-check-circle text-purple-600"></i>
            </div>
            <h4 class="font-semibold text-gray-800">Carga Automática</h4>
        </div>
        <p class="text-sm text-gray-600">Los campos se cargan automáticamente en el formulario de solicitud</p>
    </div>
</div>
