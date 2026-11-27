<!-- Vista: Lista de Solicitudes de Ingreso al Sistema -->
<div class="space-y-6">

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total</p>
                    <p class="text-2xl font-bold text-gray-800"><?= number_format($stats['total']) ?></p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="fas fa-inbox text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Pendientes</p>
                    <p class="text-2xl font-bold text-yellow-600"><?= number_format($stats['pendiente']) ?></p>
                </div>
                <div class="p-3 bg-yellow-100 rounded-full">
                    <i class="fas fa-clock text-yellow-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Aprobadas</p>
                    <p class="text-2xl font-bold text-green-600"><?= number_format($stats['atendida']) ?></p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Rechazadas</p>
                    <p class="text-2xl font-bold text-red-600"><?= number_format($stats['rechazada']) ?></p>
                </div>
                <div class="p-3 bg-red-100 rounded-full">
                    <i class="fas fa-times-circle text-red-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" class="flex flex-wrap gap-3 items-center">
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>"
                   placeholder="Buscar por folio, nombre, email..."
                   class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 flex-1 min-w-[200px]">

            <select name="estatus" class="px-4 py-2 border rounded-lg">
                <option value="">Todos los estatus</option>
                <option value="pendiente"  <?= $estatus === 'pendiente'  ? 'selected' : '' ?>>Pendiente</option>
                <option value="atendida"   <?= $estatus === 'atendida'   ? 'selected' : '' ?>>Aprobada</option>
                <option value="rechazada"  <?= $estatus === 'rechazada'  ? 'selected' : '' ?>>Rechazada</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition flex items-center gap-2">
                <i class="fas fa-search"></i> Filtrar
            </button>

            <?php if ($search || $estatus): ?>
            <a href="<?= BASE_URL ?>/solicitudes-ingreso"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition flex items-center gap-2">
                <i class="fas fa-times"></i> Limpiar
            </a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Tabla de Solicitudes -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-700">
                Solicitudes de Ingreso
                <span class="text-sm font-normal text-gray-500 ml-2">(<?= number_format($total) ?> registro<?= $total !== 1 ? 's' : '' ?>)</span>
            </h2>
        </div>

        <?php if (empty($solicitudes)): ?>
        <div class="text-center py-12 text-gray-500">
            <i class="fas fa-inbox text-4xl mb-3"></i>
            <p class="text-lg">No hay solicitudes<?= $search || $estatus ? ' con los filtros aplicados' : '' ?></p>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 text-left">Folio</th>
                        <th class="px-4 py-3 text-left">Solicitante</th>
                        <th class="px-4 py-3 text-left">Contacto</th>
                        <th class="px-4 py-3 text-left">Fecha</th>
                        <th class="px-4 py-3 text-center">Estatus</th>
                        <th class="px-4 py-3 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($solicitudes as $s): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-mono text-xs text-gray-700"><?= htmlspecialchars($s['folio']) ?></td>
                        <td class="px-4 py-3">
                            <?php if ($s['nombre_solicitante']): ?>
                                <span class="font-medium text-gray-800"><?= htmlspecialchars($s['nombre_solicitante']) ?></span>
                            <?php else: ?>
                                <span class="text-gray-400 italic">Sin nombre</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-gray-600">
                            <?php if ($s['email_solicitante']): ?>
                                <div class="flex items-center gap-1">
                                    <i class="fas fa-envelope text-gray-400 text-xs"></i>
                                    <?= htmlspecialchars($s['email_solicitante']) ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($s['telefono_solicitante']): ?>
                                <div class="flex items-center gap-1 text-xs text-gray-500">
                                    <i class="fas fa-phone text-gray-400"></i>
                                    <?= htmlspecialchars($s['telefono_solicitante']) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-gray-500 text-xs whitespace-nowrap">
                            <?= date('d/m/Y H:i', strtotime($s['created_at'])) ?>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <?php if ($s['estatus'] === 'pendiente'): ?>
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">Pendiente</span>
                            <?php elseif ($s['estatus'] === 'atendida'): ?>
                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Aprobada</span>
                            <?php else: ?>
                                <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">Rechazada</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="<?= BASE_URL ?>/solicitudes-ingreso/ver/<?= $s['id'] ?>"
                               class="inline-flex items-center gap-1 px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition text-xs">
                                <i class="fas fa-eye"></i> Ver
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <?php if ($totalPages > 1): ?>
        <div class="px-6 py-4 border-t flex items-center justify-between">
            <p class="text-sm text-gray-500">
                Página <?= $page ?> de <?= $totalPages ?>
            </p>
            <div class="flex gap-2">
                <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>&q=<?= urlencode($search) ?>&estatus=<?= urlencode($estatus) ?>"
                   class="px-3 py-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition text-sm">
                    <i class="fas fa-chevron-left"></i> Anterior
                </a>
                <?php endif; ?>
                <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>&q=<?= urlencode($search) ?>&estatus=<?= urlencode($estatus) ?>"
                   class="px-3 py-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition text-sm">
                    Siguiente <i class="fas fa-chevron-right"></i>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>

</div>
