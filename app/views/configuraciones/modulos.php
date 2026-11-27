<?php
/**
 * Vista de Configuración del Menú del Sistema
 * Sistema de Gestión Integral de Caja de Ahorros
 * Permite ocultar/mostrar ítems del menú lateral principal
 */
?>

<div class="mb-6">
    <a href="<?= url('configuraciones') ?>" class="text-blue-600 hover:text-blue-800">
        <i class="fas fa-arrow-left mr-1"></i> Volver a Configuraciones
    </a>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex items-center mb-6">
        <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
            <i class="fas fa-bars text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($pageTitle) ?></h1>
            <p class="text-gray-600">Controla la visibilidad de los ítems del menú lateral principal</p>
        </div>
    </div>
    
    <?php if (!empty($success)): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
            <p><?= htmlspecialchars($success) ?></p>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($errors)): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
            <ul class="list-disc list-inside">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-blue-400"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-blue-700">
                    <strong>Nota:</strong> Los módulos deshabilitados no serán visibles en el menú lateral para los usuarios del sistema. Los usuarios con rol 'Administrador' y 'Programador' siempre tendrán acceso completo.
                </p>
            </div>
        </div>
    </div>
    
    <form method="POST" action="<?= url('configuraciones/modulos') ?>">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        
        <div class="space-y-4">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Módulos Principales del Sistema</h3>
            <p class="text-sm text-gray-600 mb-4">Marca los módulos que deseas ocultar del menú principal del sistema:</p>
            
            <!-- Dashboard -->
            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                <input type="checkbox" id="deshabilitar_dashboard" name="deshabilitar_dashboard" 
                       <?= in_array('dashboard', $modulosDeshabilitados) ? 'checked' : '' ?>
                       class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                <label for="deshabilitar_dashboard" class="ml-3 flex-1">
                    <span class="block font-medium text-gray-800"><i class="fas fa-tachometer-alt mr-2 text-gray-600"></i>Dashboard</span>
                    <span class="block text-sm text-gray-500">Panel principal con estadísticas del sistema</span>
                </label>
            </div>
            
            <!-- Socios -->
            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                <input type="checkbox" id="deshabilitar_socios" name="deshabilitar_socios" 
                       <?= in_array('socios', $modulosDeshabilitados) ? 'checked' : '' ?>
                       class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                <label for="deshabilitar_socios" class="ml-3 flex-1">
                    <span class="block font-medium text-gray-800"><i class="fas fa-users mr-2 text-blue-600"></i>Socios</span>
                    <span class="block text-sm text-gray-500">Gestión de socios y miembros</span>
                </label>
            </div>
            
            <!-- Ahorro -->
            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                <input type="checkbox" id="deshabilitar_ahorro" name="deshabilitar_ahorro" 
                       <?= in_array('ahorro', $modulosDeshabilitados) ? 'checked' : '' ?>
                       class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                <label for="deshabilitar_ahorro" class="ml-3 flex-1">
                    <span class="block font-medium text-gray-800"><i class="fas fa-wallet mr-2 text-green-600"></i>Ahorro</span>
                    <span class="block text-sm text-gray-500">Gestión de cuentas de ahorro</span>
                </label>
            </div>
            
            <!-- Créditos -->
            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                <input type="checkbox" id="deshabilitar_creditos" name="deshabilitar_creditos" 
                       <?= in_array('creditos', $modulosDeshabilitados) ? 'checked' : '' ?>
                       class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                <label for="deshabilitar_creditos" class="ml-3 flex-1">
                    <span class="block font-medium text-gray-800"><i class="fas fa-hand-holding-usd mr-2 text-purple-600"></i>Créditos</span>
                    <span class="block text-sm text-gray-500">Gestión de créditos y solicitudes</span>
                </label>
            </div>
            
            <!-- Nómina -->
            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                <input type="checkbox" id="deshabilitar_nomina" name="deshabilitar_nomina" 
                       <?= in_array('nomina', $modulosDeshabilitados) ? 'checked' : '' ?>
                       class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                <label for="deshabilitar_nomina" class="ml-3 flex-1">
                    <span class="block font-medium text-gray-800"><i class="fas fa-file-invoice-dollar mr-2 text-indigo-600"></i>Nómina</span>
                    <span class="block text-sm text-gray-500">Procesamiento de nóminas y descuentos</span>
                </label>
            </div>
            
            <!-- Cartera -->
            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                <input type="checkbox" id="deshabilitar_cartera" name="deshabilitar_cartera" 
                       <?= in_array('cartera', $modulosDeshabilitados) ? 'checked' : '' ?>
                       class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                <label for="deshabilitar_cartera" class="ml-3 flex-1">
                    <span class="block font-medium text-gray-800"><i class="fas fa-chart-pie mr-2 text-pink-600"></i>Cartera</span>
                    <span class="block text-sm text-gray-500">Análisis de cartera y cobranza</span>
                </label>
            </div>
            
            <!-- Reportes -->
            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                <input type="checkbox" id="deshabilitar_reportes" name="deshabilitar_reportes" 
                       <?= in_array('reportes', $modulosDeshabilitados) ? 'checked' : '' ?>
                       class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                <label for="deshabilitar_reportes" class="ml-3 flex-1">
                    <span class="block font-medium text-gray-800"><i class="fas fa-file-alt mr-2 text-gray-600"></i>Reportes</span>
                    <span class="block text-sm text-gray-500">Generación de reportes del sistema</span>
                </label>
            </div>
            
            <!-- Tesorería -->
            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                <input type="checkbox" id="deshabilitar_tesoreria" name="deshabilitar_tesoreria" 
                       <?= in_array('tesoreria', $modulosDeshabilitados) ? 'checked' : '' ?>
                       class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                <label for="deshabilitar_tesoreria" class="ml-3 flex-1">
                    <span class="block font-medium text-gray-800"><i class="fas fa-money-bill-trend-up mr-2 text-green-600"></i>Tesorería</span>
                    <span class="block text-sm text-gray-500">Gestión de tesorería y flujo de efectivo</span>
                </label>
            </div>
            
            <!-- Reportes CNBV -->
            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                <input type="checkbox" id="deshabilitar_cnbv" name="deshabilitar_cnbv" 
                       <?= in_array('cnbv', $modulosDeshabilitados) ? 'checked' : '' ?>
                       class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                <label for="deshabilitar_cnbv" class="ml-3 flex-1">
                    <span class="block font-medium text-gray-800"><i class="fas fa-file-shield mr-2 text-red-600"></i>Reportes CNBV</span>
                    <span class="block text-sm text-gray-500">Reportes regulatorios CNBV</span>
                </label>
            </div>
            
            <!-- Análisis de Datos -->
            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                <input type="checkbox" id="deshabilitar_analisis" name="deshabilitar_analisis" 
                       <?= in_array('analisis', $modulosDeshabilitados) ? 'checked' : '' ?>
                       class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                <label for="deshabilitar_analisis" class="ml-3 flex-1">
                    <span class="block font-medium text-gray-800"><i class="fas fa-chart-bar mr-2 text-teal-600"></i>Análisis de Datos</span>
                    <span class="block text-sm text-gray-500">Análisis avanzado y métricas</span>
                </label>
            </div>
            
            <hr class="my-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4 mt-6">Módulos Especiales</h3>
            
            <!-- Módulo Financiero -->
            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                <input type="checkbox" id="deshabilitar_financiero" name="deshabilitar_financiero" 
                       <?= in_array('financiero', $modulosDeshabilitados) ? 'checked' : '' ?>
                       class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                <label for="deshabilitar_financiero" class="ml-3 flex-1">
                    <span class="block font-medium text-gray-800"><i class="fas fa-coins mr-2 text-yellow-600"></i>Módulo Financiero</span>
                    <span class="block text-sm text-gray-500">Gestión de transacciones, categorías y reportes financieros</span>
                </label>
            </div>
            
            <!-- Membresías -->
            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                <input type="checkbox" id="deshabilitar_membresias" name="deshabilitar_membresias" 
                       <?= in_array('membresias', $modulosDeshabilitados) ? 'checked' : '' ?>
                       class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                <label for="deshabilitar_membresias" class="ml-3 flex-1">
                    <span class="block font-medium text-gray-800"><i class="fas fa-id-card mr-2 text-blue-600"></i>Membresías</span>
                    <span class="block text-sm text-gray-500">Gestión de tipos de membresía y renovaciones</span>
                </label>
            </div>
            
            <!-- Inversionistas -->
            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                <input type="checkbox" id="deshabilitar_inversionistas" name="deshabilitar_inversionistas" 
                       <?= in_array('inversionistas', $modulosDeshabilitados) ? 'checked' : '' ?>
                       class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                <label for="deshabilitar_inversionistas" class="ml-3 flex-1">
                    <span class="block font-medium text-gray-800"><i class="fas fa-chart-line mr-2 text-green-600"></i>Inversionistas</span>
                    <span class="block text-sm text-gray-500">Gestión de inversionistas e inversiones</span>
                </label>
            </div>
            
            <!-- Informe CRM -->
            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                <input type="checkbox" id="deshabilitar_crm" name="deshabilitar_crm" 
                       <?= in_array('crm', $modulosDeshabilitados) ? 'checked' : '' ?>
                       class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                <label for="deshabilitar_crm" class="ml-3 flex-1">
                    <span class="block font-medium text-gray-800"><i class="fas fa-address-book mr-2 text-purple-600"></i>Informe CRM</span>
                    <span class="block text-sm text-gray-500">Métricas de clientes, segmentos y customer journey</span>
                </label>
            </div>
            
            <!-- Sistema KYC -->
            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                <input type="checkbox" id="deshabilitar_kyc" name="deshabilitar_kyc" 
                       <?= in_array('kyc', $modulosDeshabilitados) ? 'checked' : '' ?>
                       class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                <label for="deshabilitar_kyc" class="ml-3 flex-1">
                    <span class="block font-medium text-gray-800"><i class="fas fa-user-shield mr-2 text-indigo-600"></i>Sistema KYC</span>
                    <span class="block text-sm text-gray-500">Know Your Customer - Verificación de identidad</span>
                </label>
            </div>
            
            <!-- Sistema ESCROW -->
            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                <input type="checkbox" id="deshabilitar_escrow" name="deshabilitar_escrow" 
                       <?= in_array('escrow', $modulosDeshabilitados) ? 'checked' : '' ?>
                       class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                <label for="deshabilitar_escrow" class="ml-3 flex-1">
                    <span class="block font-medium text-gray-800"><i class="fas fa-handshake mr-2 text-teal-600"></i>Sistema ESCROW</span>
                    <span class="block text-sm text-gray-500">Custodia de fondos y gestión de transacciones seguras</span>
                </label>
            </div>
        </div>
        
        <div class="mt-8 flex justify-end space-x-4">
            <a href="<?= url('configuraciones') ?>" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                Cancelar
            </a>
            <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700">
                <i class="fas fa-save mr-2"></i>Guardar Cambios
            </button>
        </div>
    </form>
</div>
