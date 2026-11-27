<!-- Header -->
<div class="mb-6">
    <a href="<?= BASE_URL ?>/creditos/tipos" class="text-blue-600 hover:text-blue-800 mb-2 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Volver a Tipos de Crédito
    </a>
    <h2 class="text-2xl font-bold text-gray-800">Editar Tipo de Crédito</h2>
    <p class="text-gray-600">Modifica la configuración del tipo de crédito</p>
</div>

<!-- Mensajes de Error -->
<?php if (!empty($errors)): ?>
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
    <ul class="list-disc list-inside">
        <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<!-- Mensaje de Éxito -->
<?php if (!empty($success)): ?>
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4">
    <?= htmlspecialchars($success) ?>
</div>
<?php endif; ?>

<!-- Formulario -->
<div class="bg-white rounded-xl shadow-sm p-6">
    <form method="POST" action="<?= BASE_URL ?>/creditos/tipo-editar/<?= $tipo['id'] ?>" class="space-y-6">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        
        <!-- Información Básica -->
        <div class="border-b pb-4">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Información Básica</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                        Nombre del Tipo de Crédito <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="nombre" 
                           name="nombre" 
                           value="<?= htmlspecialchars($_POST['nombre'] ?? $tipo['nombre'] ?? '') ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           required
                           placeholder="Ej: Crédito Personal, Crédito Automotriz">
                </div>
                
                <div class="md:col-span-2">
                    <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-2">
                        Descripción
                    </label>
                    <textarea id="descripcion" 
                              name="descripcion" 
                              rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Descripción breve del tipo de crédito"><?= htmlspecialchars($_POST['descripcion'] ?? $tipo['descripcion'] ?? '') ?></textarea>
                </div>
            </div>
        </div>
        
        <!-- Tasas y Montos -->
        <div class="border-b pb-4">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Tasas y Montos</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="tasa_interes" class="block text-sm font-medium text-gray-700 mb-2">
                        Tasa de Interés Mensual (%) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           id="tasa_interes" 
                           name="tasa_interes" 
                           value="<?= htmlspecialchars($_POST['tasa_interes'] ?? ($tipo['tasa_interes'] * 100) ?? '') ?>"
                           step="0.01" 
                           min="0.01"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           required
                           placeholder="Ej: 1.30">
                    <p class="text-xs text-gray-500 mt-1">Tasa de interés mensual en porcentaje</p>
                </div>
                
                <div></div>
                
                <div>
                    <label for="monto_minimo" class="block text-sm font-medium text-gray-700 mb-2">
                        Monto Mínimo <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           id="monto_minimo" 
                           name="monto_minimo" 
                           value="<?= htmlspecialchars($_POST['monto_minimo'] ?? $tipo['monto_minimo'] ?? '') ?>"
                           step="0.01" 
                           min="0.01"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           required
                           placeholder="Ej: 5000">
                </div>
                
                <div>
                    <label for="monto_maximo" class="block text-sm font-medium text-gray-700 mb-2">
                        Monto Máximo <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           id="monto_maximo" 
                           name="monto_maximo" 
                           value="<?= htmlspecialchars($_POST['monto_maximo'] ?? $tipo['monto_maximo'] ?? '') ?>"
                           step="0.01" 
                           min="0.01"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           required
                           placeholder="Ej: 50000">
                </div>
            </div>
        </div>
        
        <!-- Plazos -->
        <div class="border-b pb-4">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Plazos</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="plazo_minimo" class="block text-sm font-medium text-gray-700 mb-2">
                        Plazo Mínimo (meses) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           id="plazo_minimo" 
                           name="plazo_minimo" 
                           value="<?= htmlspecialchars($_POST['plazo_minimo'] ?? $tipo['plazo_minimo'] ?? '') ?>"
                           min="1"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           required
                           placeholder="Ej: 6">
                </div>
                
                <div>
                    <label for="plazo_maximo" class="block text-sm font-medium text-gray-700 mb-2">
                        Plazo Máximo (meses) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           id="plazo_maximo" 
                           name="plazo_maximo" 
                           value="<?= htmlspecialchars($_POST['plazo_maximo'] ?? $tipo['plazo_maximo'] ?? '') ?>"
                           min="1"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           required
                           placeholder="Ej: 24">
                </div>
            </div>
        </div>
        
        <!-- Requisitos -->
        <div class="border-b pb-4">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Requisitos</h3>
            
            <div>
                <label for="requisitos" class="block text-sm font-medium text-gray-700 mb-2">
                    Requisitos del Crédito
                </label>
                <textarea id="requisitos" 
                          name="requisitos" 
                          rows="5"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Listado de requisitos necesarios para este tipo de crédito"><?= htmlspecialchars($_POST['requisitos'] ?? $tipo['requisitos'] ?? '') ?></textarea>
                <p class="text-xs text-gray-500 mt-1">Puede incluir múltiples requisitos, uno por línea</p>
            </div>
        </div>
        
        <!-- Estado -->
        <div>
            <?php 
            // Determine checkbox state: use POST data if form was submitted, otherwise use database value
            $isActive = isset($_POST['activo']) || (!isset($_POST['activo']) && ($tipo['activo'] ?? 0));
            ?>
            <label class="flex items-center space-x-2">
                <input type="checkbox" 
                       name="activo" 
                       id="activo"
                       <?= $isActive ? 'checked' : '' ?>
                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <span class="text-sm font-medium text-gray-700">Tipo de crédito activo</span>
            </label>
            <p class="text-xs text-gray-500 mt-1 ml-6">Los tipos de crédito inactivos no estarán disponibles para nuevas solicitudes</p>
        </div>
        
        <!-- Botones -->
        <div class="flex justify-end space-x-3 pt-4">
            <a href="<?= BASE_URL ?>/creditos/tipos" 
               class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                Cancelar
            </a>
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save mr-2"></i> Actualizar Tipo de Crédito
            </button>
        </div>
    </form>
</div>
