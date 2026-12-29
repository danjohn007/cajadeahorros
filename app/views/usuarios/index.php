<?php
/**
 * Vista de Lista de Usuarios
 * Sistema de Gestión Integral de Caja de Ahorros
 */
?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($pageTitle) ?></h1>
        <p class="text-gray-600">Administración de usuarios del sistema</p>
    </div>
    <a href="<?= url('usuarios/crear') ?>" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
        <i class="fas fa-plus mr-2"></i>Nuevo Usuario
    </a>
</div>

<form method="GET" action="<?= url('usuarios') ?>" class="bg-white rounded-lg shadow-md p-4 mb-4 flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[220px]">
        <label for="q" class="block text-sm font-medium text-gray-700 mb-1">Buscar</label>
        <input type="text" id="q" name="q" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Nombre o correo"
               class="w-full rounded-md border border-gray-300 px-3 py-2">
    </div>
    <div>
        <label for="rol" class="block text-sm font-medium text-gray-700 mb-1">Rol</label>
        <select id="rol" name="rol" class="rounded-md border border-gray-300 px-3 py-2">
            <option value="">Todos</option>
            <?php foreach (($roles ?? []) as $r): ?>
                <option value="<?= htmlspecialchars($r['rol']) ?>" <?= ($rolFiltro ?? '') === $r['rol'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars(ucfirst($r['rol'])) ?> (<?= number_format($r['total']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Filtrar</button>
</form>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuario</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Correo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rol</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estatus</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Último Acceso</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($usuarios as $u): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-10 w-10 flex-shrink-0">
                                    <span class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-medium">
                                        <?= strtoupper(substr($u['nombre'] ?? '', 0, 1)) ?>
                                    </span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($u['nombre']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?= htmlspecialchars($u['email']) ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-medium rounded-full 
                                <?php
                                switch($u['rol']) {
                                    case 'administrador': echo 'bg-purple-100 text-purple-800'; break;
                                    case 'operativo': echo 'bg-blue-100 text-blue-800'; break;
                                    default: echo 'bg-gray-100 text-gray-800';
                                }
                                ?>">
                                <?= ucfirst(htmlspecialchars($u['rol'])) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if ($u['activo']): ?>
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">Activo</span>
                            <?php else: ?>
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">Inactivo</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?= $u['ultimo_acceso'] ? date('d/m/Y H:i', strtotime($u['ultimo_acceso'])) : 'Nunca' ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="<?= url('auditoria?usuario_id=' . $u['id']) ?>" class="text-gray-600 hover:text-gray-900 mr-3" title="Ver Logs">
                                <i class="fas fa-history"></i>
                            </a>
                            <a href="<?= url('usuarios/editar/' . $u['id']) ?>" class="text-blue-600 hover:text-blue-900 mr-3">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                <form method="POST" action="<?= url('usuarios/eliminar/' . $u['id']) ?>" class="inline"
                                      onsubmit="return confirm('¿Desactivar este usuario?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-ban"></i> Desactivar
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($usuarios)): ?>
                    <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Ningún usuario coincide con el filtro.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if (($totalPages ?? 1) > 1): ?>
    <?php $qs = '&q=' . urlencode($search ?? '') . '&rol=' . urlencode($rolFiltro ?? ''); ?>
    <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
        <p class="text-sm text-gray-600">Mostrando <?= count($usuarios) ?> de <?= number_format($total) ?> usuarios</p>
        <div class="flex space-x-2">
            <?php if ($page > 1): ?>
                <a href="<?= url('usuarios?page=' . ($page - 1) . $qs) ?>" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-50"><i class="fas fa-chevron-left"></i></a>
            <?php endif; ?>
            <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                <a href="<?= url('usuarios?page=' . $i . $qs) ?>"
                   class="px-3 py-1 border rounded-lg <?= $i === $page ? 'bg-blue-600 text-white border-blue-600' : 'border-gray-300 hover:bg-gray-50' ?>"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="<?= url('usuarios?page=' . ($page + 1) . $qs) ?>" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-50"><i class="fas fa-chevron-right"></i></a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
