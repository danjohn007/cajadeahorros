<?php
/**
 * Vista de Importación de Pagos de Crédito
 * Sistema de Gestión Integral de Caja de Ahorros
 */
?>

<div class="mb-6">
    <a href="<?= url('importar') ?>" class="text-blue-600 hover:text-blue-800 mb-2 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Volver
    </a>
    <h1 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($pageTitle) ?></h1>
    <p class="text-gray-600">Importa pagos de crédito desde archivos Excel o CSV</p>
</div>

<?php if (!empty($errors)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
        <ul class="list-disc list-inside">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
        <p><?= htmlspecialchars($success) ?></p>
        <?php if ($importacionId): ?>
            <a href="<?= url('importar/detalle/' . $importacionId) ?>" class="text-green-800 underline mt-2 inline-block">
                Ver detalles de la importación
            </a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if (!empty($previewData) && !empty($previewData['datos'])): ?>
<!-- Vista Previa de Datos -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold text-gray-800">
            <i class="fas fa-eye text-blue-600 mr-2"></i>Vista Previa de Registros
        </h2>
        <span class="text-sm text-gray-500">Mostrando primeros <?= count($previewData['datos']) ?> de <?= $previewData['total'] ?> registros</span>
    </div>
    
    <div class="overflow-x-auto mb-4">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                    <?php foreach ($previewData['columnas'] as $col): ?>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase"><?= htmlspecialchars($col) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($previewData['datos'] as $i => $row): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 text-sm text-gray-500"><?= $i + 1 ?></td>
                    <?php foreach ($row as $value): ?>
                        <td class="px-4 py-2 text-sm text-gray-900"><?= htmlspecialchars($value ?: '-') ?></td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="flex justify-end space-x-4">
        <a href="<?= url('importar/pagos') ?>" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">
            Cancelar
        </a>
        <form method="POST" action="<?= url('importar/pagos') ?>" class="inline">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="action" value="import">
            <button type="submit" class="px-4 py-2 bg-amber-500 text-white rounded-md hover:bg-amber-600">
                <i class="fas fa-check mr-2"></i>Confirmar e Importar <?= $previewData['total'] ?> Registros
            </button>
        </form>
    </div>
</div>
<?php else: ?>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Formulario de importación -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-file-excel text-amber-600 mr-2"></i>Importar desde Excel
        </h2>
        
        <form method="POST" action="<?= url('importar/pagos') ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="action" value="preview">
            
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-amber-500 transition-colors">
                <input type="file" id="archivo" name="archivo" accept=".xlsx,.xls,.csv" class="hidden" onchange="updateFileName(this)">
                <label for="archivo" class="cursor-pointer">
                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600 mb-2">Arrastra un archivo aquí o haz clic para seleccionar</p>
                    <p id="file-name" class="text-sm text-gray-500">Formatos aceptados: XLSX, XLS, CSV</p>
                </label>
            </div>
            
            <button type="submit" class="mt-4 w-full px-4 py-2 bg-amber-500 text-white rounded-md hover:bg-amber-600">
                <i class="fas fa-eye mr-2"></i>Vista Previa
            </button>
        </form>
        
        <!-- Descargar plantilla -->
        <div class="mt-6 p-4 bg-amber-50 rounded-lg border border-amber-200">
            <h3 class="text-sm font-medium text-amber-800 mb-2">
                <i class="fas fa-download mr-1"></i>Descargar Plantilla
            </h3>
            <p class="text-sm text-amber-700 mb-3">Descarga la plantilla con el formato correcto para importar pagos.</p>
            <a href="<?= url('importar/plantilla/pagos') ?>" class="inline-flex items-center px-4 py-2 bg-amber-500 text-white rounded-md hover:bg-amber-600 text-sm">
                <i class="fas fa-file-excel mr-2"></i>Descargar Plantilla
            </a>
        </div>
    </div>
    
    <!-- Instrucciones -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-info-circle text-amber-600 mr-2"></i>Instrucciones
        </h2>
        
        <div class="space-y-4">
            <div class="p-4 bg-gray-50 rounded-lg">
                <h3 class="text-sm font-medium text-gray-700 mb-2">Formato del archivo</h3>
                <p class="text-sm text-gray-600 mb-2">El archivo debe contener las siguientes columnas:</p>
                <ul class="text-sm text-gray-600 list-disc list-inside space-y-1">
                    <li><strong>numero_socio</strong> (requerido, ej: SOC-0001)</li>
                    <li><strong>monto</strong> (requerido, número positivo)</li>
                    <li>fecha_pago (YYYY-MM-DD, por defecto hoy)</li>
                    <li>metodo_pago (ventanilla, nomina, transferencia)</li>
                    <li>referencia</li>
                    <li>observaciones</li>
                </ul>
            </div>
            
            <div class="p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                <h3 class="text-sm font-medium text-yellow-800 mb-2">
                    <i class="fas fa-exclamation-triangle mr-1"></i>Consideraciones
                </h3>
                <ul class="text-sm text-yellow-700 list-disc list-inside space-y-1">
                    <li>La primera fila debe contener los nombres de las columnas</li>
                    <li>El tamaño máximo del archivo es 5MB</li>
                    <li>El socio debe tener un crédito activo o formalizado</li>
                    <li>Se aplicará el pago a la cuota pendiente más próxima</li>
                    <li>El saldo del crédito se actualiza automáticamente</li>
                    <li>Si el saldo llega a 0, el crédito se marca como liquidado</li>
                </ul>
            </div>
            
            <div class="p-4 bg-green-50 rounded-lg border border-green-200">
                <h3 class="text-sm font-medium text-green-800 mb-2">
                    <i class="fas fa-check-circle mr-1"></i>Métodos de pago
                </h3>
                <ul class="text-sm text-green-700 list-disc list-inside space-y-1">
                    <li><strong>ventanilla</strong> – Pago en caja (predeterminado)</li>
                    <li><strong>nomina</strong> – Descuento por nómina</li>
                    <li><strong>transferencia</strong> – Transferencia bancaria</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function updateFileName(input) {
    const fileName = input.files[0]?.name || 'Formatos aceptados: XLSX, XLS, CSV';
    document.getElementById('file-name').textContent = fileName;
}
</script>
