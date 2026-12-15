<!-- Header -->
<div class="mb-6">
    <a href="<?= BASE_URL ?>/creditos" class="text-blue-600 hover:text-blue-800 mb-2 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Volver a Créditos
    </a>
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Catálogo de Tipos de Crédito</h2>
            <p class="text-gray-600">Gestión de tipos de crédito y sus campos personalizados</p>
        </div>
        <div class="flex gap-2">
            <a href="<?= BASE_URL ?>/creditos/solicitud-ingreso" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                <i class="fas fa-file-alt mr-2"></i> Solicitud de Ingreso al Sistema
            </a>
            <a href="<?= BASE_URL ?>/creditos/tipo-crear" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i> Nuevo Tipo de Crédito
            </a>
        </div>
    </div>
</div>

<!-- Grid de Tipos de Crédito -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($tipos as $tipo): ?>
    <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
        <div class="p-6">
            <!-- Header -->
            <div class="flex justify-between items-start mb-4">
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($tipo['nombre']) ?></h3>
                    <p class="text-sm text-gray-500 mt-1"><?= htmlspecialchars($tipo['descripcion']) ?></p>
                </div>
                <?php if ($tipo['activo']): ?>
                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Activo</span>
                <?php else: ?>
                <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Inactivo</span>
                <?php endif; ?>
            </div>
            
            <!-- Detalles -->
            <div class="space-y-2 mb-4">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Tasa de Interés:</span>
                    <span class="font-medium text-gray-900"><?= number_format($tipo['tasa_interes'] * 100, 2) ?>% mensual</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Monto:</span>
                    <span class="font-medium text-gray-900">
                        $<?= number_format($tipo['monto_minimo'], 0) ?> - $<?= number_format($tipo['monto_maximo'], 0) ?>
                    </span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Plazo:</span>
                    <span class="font-medium text-gray-900">
                        <?= $tipo['plazo_minimo'] ?> - <?= $tipo['plazo_maximo'] ?> meses
                    </span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Campos Personalizados:</span>
                    <span class="font-medium text-gray-900"><?= $tipo['total_campos'] ?? 0 ?></span>
                </div>
            </div>
            
            <!-- Acciones -->
            <div class="flex space-x-2">
                <a href="<?= BASE_URL ?>/creditos/tipo/<?= $tipo['id'] ?>/campos" 
                   class="flex-1 px-3 py-2 bg-purple-600 text-white text-center rounded-lg hover:bg-purple-700 transition text-sm">
                    <i class="fas fa-list mr-1"></i> Campos
                </a>
                <a href="<?= BASE_URL ?>/creditos/tipo-editar/<?= $tipo['id'] ?>" 
                   class="flex-1 px-3 py-2 bg-blue-600 text-white text-center rounded-lg hover:bg-blue-700 transition text-sm">
                    <i class="fas fa-edit mr-1"></i> Editar
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    
    <?php if (empty($tipos)): ?>
    <div class="col-span-3 text-center py-12">
        <i class="fas fa-folder-open text-gray-400 text-6xl mb-4"></i>
        <p class="text-gray-500 text-lg">No hay tipos de crédito configurados</p>
        <a href="<?= BASE_URL ?>/creditos/tipo-crear" class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-plus mr-2"></i> Crear Primer Tipo
        </a>
    </div>
    <?php endif; ?>
</div>

<!-- Info Panel -->
<div class="mt-6 bg-blue-50 rounded-lg p-6">
    <h3 class="font-semibold text-blue-800 mb-2">
        <i class="fas fa-info-circle mr-1"></i> Acerca de los Tipos de Crédito
    </h3>
    <ul class="text-sm text-blue-700 space-y-2">
        <li>• Cada tipo de crédito puede tener campos personalizados específicos</li>
        <li>• Los campos se cargan automáticamente en el formulario de solicitud según el tipo seleccionado</li>
        <li>• Puedes definir validaciones, tipos de campo y opciones para cada campo</li>
        <li>• Los tipos inactivos no estarán disponibles para nuevas solicitudes</li>
    </ul>
</div>
