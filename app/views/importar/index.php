<?php
/**
 * Vista de Importaciones
 * Sistema de Gestión Integral de Caja de Ahorros
 */
?>

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($pageTitle) ?></h1>
    <p class="text-gray-600">Centraliza tus cargas masivas y descarga plantillas para cada tipo de información.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow-md p-6 border-t-4 border-green-500">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">
            <i class="fas fa-users text-green-600 mr-2"></i>Socios
        </h2>
        <p class="text-sm text-gray-600 mb-4">Importa y actualiza padrón de socios con vista previa y validaciones.</p>
        <div class="flex flex-wrap gap-2">
            <a href="<?= url('importar/clientes') ?>" class="inline-flex items-center px-3 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 text-sm">
                <i class="fas fa-file-import mr-2"></i>Importar
            </a>
            <a href="<?= url('importar/plantilla/socios') ?>" class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 text-sm">
                <i class="fas fa-download mr-2"></i>Plantilla
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-t-4 border-blue-500">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">
            <i class="fas fa-user-cog text-blue-600 mr-2"></i>Usuarios
        </h2>
        <p class="text-sm text-gray-600 mb-4">Plantilla lista para cargas de usuarios del sistema.</p>
        <div class="flex flex-wrap gap-2">
            <a href="<?= url('importar/usuarios') ?>" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm">
                <i class="fas fa-file-import mr-2"></i>Importar
            </a>
            <a href="<?= url('importar/plantilla/usuarios') ?>" class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 text-sm">
                <i class="fas fa-download mr-2"></i>Plantilla
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-t-4 border-purple-500">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">
            <i class="fas fa-exchange-alt text-purple-600 mr-2"></i>Transacciones
        </h2>
        <p class="text-sm text-gray-600 mb-4">Descarga el formato estándar para registrar transacciones masivas.</p>
        <div class="flex flex-wrap gap-2">
            <a href="<?= url('importar/transacciones') ?>" class="inline-flex items-center px-3 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 text-sm">
                <i class="fas fa-file-import mr-2"></i>Importar
            </a>
            <a href="<?= url('importar/plantilla/transacciones') ?>" class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 text-sm">
                <i class="fas fa-download mr-2"></i>Plantilla
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-t-4 border-amber-500">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">
            <i class="fas fa-money-check-alt text-amber-600 mr-2"></i>Pagos
        </h2>
        <p class="text-sm text-gray-600 mb-4">Plantilla disponible para cargas masivas de pagos.</p>
        <div class="flex flex-wrap gap-2">
            <a href="<?= url('importar/pagos') ?>" class="inline-flex items-center px-3 py-2 bg-amber-500 text-white rounded-md hover:bg-amber-600 text-sm">
                <i class="fas fa-file-import mr-2"></i>Importar
            </a>
            <a href="<?= url('importar/plantilla/pagos') ?>" class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 text-sm">
                <i class="fas fa-download mr-2"></i>Plantilla
            </a>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold text-gray-800">Últimas Importaciones</h2>
        <a href="<?= url('importar/historial') ?>" class="text-blue-600 hover:text-blue-800 text-sm">Ver historial</a>
    </div>
    
    <?php if (empty($importaciones)): ?>
        <p class="text-gray-500 text-center py-8">No hay importaciones registradas</p>
    <?php else: ?>
        <?php
        $statusClasses = [
            'completado' => 'bg-green-100 text-green-800',
            'parcial' => 'bg-yellow-100 text-yellow-800',
            'error' => 'bg-red-100 text-red-800',
            'procesando' => 'bg-blue-100 text-blue-800'
        ];
        $tipoLabels = [
            'socios' => 'Socios',
            'usuarios' => 'Usuarios',
            'transacciones' => 'Transacciones',
            'pagos' => 'Pagos'
        ];
        ?>
        <div class="space-y-4">
            <?php foreach ($importaciones as $imp): ?>
                <div class="border rounded-lg p-4 hover:bg-gray-50">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-medium text-gray-800"><?= htmlspecialchars($imp['nombre_archivo']) ?></p>
                            <p class="text-sm text-gray-500"><?= date('d/m/Y H:i', strtotime($imp['fecha_inicio'])) ?></p>
                        </div>
                        <?php $statusClass = $statusClasses[$imp['estatus']] ?? 'bg-gray-100 text-gray-800'; ?>
                        <span class="px-2 py-1 text-xs rounded-full <?= $statusClass ?>">
                            <?= ucfirst($imp['estatus']) ?>
                        </span>
                    </div>
                    <div class="mt-2 flex text-sm text-gray-600 space-x-4">
                        <?php $tipoLabel = $tipoLabels[$imp['tipo']] ?? ucfirst($imp['tipo']); ?>
                        <span><i class="fas fa-tag mr-1"></i> <?= htmlspecialchars($tipoLabel) ?></span>
                        <span><i class="fas fa-file mr-1"></i> <?= $imp['total_registros'] ?> total</span>
                        <span class="text-green-600"><i class="fas fa-check mr-1"></i> <?= $imp['registros_exitosos'] ?> OK</span>
                        <?php if ($imp['registros_error'] > 0): ?>
                            <span class="text-red-600"><i class="fas fa-times mr-1"></i> <?= $imp['registros_error'] ?> errores</span>
                        <?php endif; ?>
                    </div>
                    <div class="mt-2">
                        <a href="<?= url('importar/detalle/' . $imp['id']) ?>" class="text-blue-600 hover:text-blue-800 text-sm">
                            Ver detalles <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
