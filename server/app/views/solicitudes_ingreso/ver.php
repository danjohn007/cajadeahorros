<!-- Vista: Detalle de Solicitud de Ingreso al Sistema -->
<div class="space-y-6">

    <!-- Encabezado con botón volver -->
    <div class="flex items-center gap-4">
        <a href="<?= BASE_URL ?>/solicitudes-ingreso"
           class="text-gray-500 hover:text-gray-700 transition">
            <i class="fas fa-arrow-left text-lg"></i>
        </a>
        <div>
            <h2 class="text-xl font-bold text-gray-800">Solicitud <?= htmlspecialchars($solicitud['folio']) ?></h2>
            <p class="text-sm text-gray-500">Recibida el <?= date('d/m/Y \a \l\a\s H:i', strtotime($solicitud['created_at'])) ?></p>
        </div>
        <div class="ml-auto">
            <?php if ($solicitud['estatus'] === 'pendiente'): ?>
                <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-sm font-medium">
                    <i class="fas fa-clock mr-1"></i> Pendiente
                </span>
            <?php elseif ($solicitud['estatus'] === 'atendida'): ?>
                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                    <i class="fas fa-check-circle mr-1"></i> Aprobada
                </span>
            <?php else: ?>
                <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-medium">
                    <i class="fas fa-times-circle mr-1"></i> Rechazada
                </span>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Columna izquierda: Datos de la solicitud -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Información del solicitante -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-base font-semibold text-gray-700 mb-4 flex items-center gap-2">
                    <i class="fas fa-user text-primary-600"></i> Información del Solicitante
                </h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Nombre</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-800">
                            <?= $solicitud['nombre_solicitante'] ? htmlspecialchars($solicitud['nombre_solicitante']) : '<span class="text-gray-400 italic">No proporcionado</span>' ?>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Correo Electrónico</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-800">
                            <?= $solicitud['email_solicitante'] ? htmlspecialchars($solicitud['email_solicitante']) : '<span class="text-gray-400 italic">No proporcionado</span>' ?>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Teléfono</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-800">
                            <?= $solicitud['telefono_solicitante'] ? htmlspecialchars($solicitud['telefono_solicitante']) : '<span class="text-gray-400 italic">No proporcionado</span>' ?>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Dirección IP</dt>
                        <dd class="mt-1 text-sm text-gray-600 font-mono">
                            <?= htmlspecialchars($solicitud['ip'] ?? '—') ?>
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Datos del formulario dinámico -->
            <?php if (!empty($datosCampos)): ?>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-base font-semibold text-gray-700 mb-4 flex items-center gap-2">
                    <i class="fas fa-clipboard-list text-primary-600"></i> Datos del Formulario
                </h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php foreach ($datosCampos as $campo): ?>
                        <?php $etiquetaCampo = trim((string)($campo['campo_etiqueta'] ?? $campo['campo_nombre'] ?? '')); ?>
                        <?php if (($campo['campo_tipo'] ?? '') === 'titulo'): ?>
                            <?php if ($etiquetaCampo === '') continue; ?>
                            <div class="sm:col-span-2 pt-2 mt-2 border-t border-gray-200">
                                <h4 class="text-base font-semibold text-purple-700">
                                    <?= htmlspecialchars($etiquetaCampo) ?>
                                </h4>
                            </div>
                            <?php continue; ?>
                        <?php endif; ?>
                        <?php $valor = $campo['valor'] ?? ''; ?>
                        <div class="<?= ($campo['campo_tipo'] ?? '') === 'textarea' ? 'sm:col-span-2' : '' ?>">
                            <dt class="text-xs text-gray-500 uppercase tracking-wide"><?= htmlspecialchars($etiquetaCampo) ?></dt>
                            <dd class="mt-1 text-sm text-gray-800">
                                <?php if ($valor !== '' && $valor !== null): ?>
                                    <?php if (($campo['campo_tipo'] ?? '') === 'textarea'): ?>
                                        <div class="bg-gray-50 rounded p-3 whitespace-pre-wrap"><?= htmlspecialchars($valor) ?></div>
                                    <?php elseif (($campo['campo_tipo'] ?? '') === 'checkbox'): ?>
                                        <?= $valor ? '<span class="text-green-600"><i class="fas fa-check"></i> Sí</span>' : '<span class="text-gray-400">No</span>' ?>
                                    <?php else: ?>
                                        <?= htmlspecialchars($valor) ?>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-gray-400 italic">No proporcionado</span>
                                <?php endif; ?>
                            </dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </div>
            <?php endif; ?>

        </div>

        <!-- Columna derecha: Gestión -->
        <div class="space-y-6">

            <!-- Información de gestión -->
            <?php if ($solicitud['estatus'] !== 'pendiente'): ?>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-base font-semibold text-gray-700 mb-4 flex items-center gap-2">
                    <i class="fas fa-user-check text-primary-600"></i> Gestión
                </h3>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Atendida por</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-800"><?= htmlspecialchars($solicitud['atendido_nombre'] ?? '—') ?></dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Fecha de atención</dt>
                        <dd class="mt-1 text-sm text-gray-600">
                            <?= $solicitud['fecha_atencion'] ? date('d/m/Y H:i', strtotime($solicitud['fecha_atencion'])) : '—' ?>
                        </dd>
                    </div>
                    <?php if ($solicitud['notas_admin']): ?>
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Notas</dt>
                        <dd class="mt-1 text-sm text-gray-800 bg-gray-50 rounded p-3 whitespace-pre-wrap"><?= htmlspecialchars($solicitud['notas_admin']) ?></dd>
                    </div>
                    <?php endif; ?>
                </dl>
            </div>
            <?php endif; ?>

            <!-- Acciones (solo si está pendiente) -->
            <?php if ($solicitud['estatus'] === 'pendiente'): ?>

            <!-- Aprobar -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-base font-semibold text-gray-700 mb-3 flex items-center gap-2">
                    <i class="fas fa-check-circle text-green-600"></i> Aprobar Solicitud
                </h3>
                <form method="POST" action="<?= BASE_URL ?>/solicitudes-ingreso/aprobar/<?= $solicitud['id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                    <div class="mb-3">
                        <label class="block text-xs text-gray-600 mb-1">Notas (opcional)</label>
                        <textarea name="notas_admin" rows="3"
                                  placeholder="Comentarios adicionales..."
                                  class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-green-400 resize-none"></textarea>
                    </div>
                    <button type="submit"
                            onclick="return confirm('¿Confirma que desea APROBAR esta solicitud?')"
                            class="w-full py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium flex items-center justify-center gap-2">
                        <i class="fas fa-check"></i> Aprobar
                    </button>
                </form>
            </div>

            <!-- Rechazar -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-base font-semibold text-gray-700 mb-3 flex items-center gap-2">
                    <i class="fas fa-times-circle text-red-600"></i> Rechazar Solicitud
                </h3>
                <form method="POST" action="<?= BASE_URL ?>/solicitudes-ingreso/rechazar/<?= $solicitud['id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                    <div class="mb-3">
                        <label class="block text-xs text-gray-600 mb-1">Motivo del rechazo <span class="text-red-500">*</span></label>
                        <textarea name="notas_admin" rows="3" required
                                  placeholder="Indica el motivo del rechazo..."
                                  class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-red-400 resize-none"></textarea>
                    </div>
                    <button type="submit"
                            onclick="return confirm('¿Confirma que desea RECHAZAR esta solicitud?')"
                            class="w-full py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium flex items-center justify-center gap-2">
                        <i class="fas fa-times"></i> Rechazar
                    </button>
                </form>
            </div>

            <?php endif; ?>

            <!-- Metadatos técnicos -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-base font-semibold text-gray-700 mb-3 flex items-center gap-2">
                    <i class="fas fa-info-circle text-gray-400"></i> Información técnica
                </h3>
                <dl class="space-y-2 text-xs text-gray-500">
                    <div class="flex justify-between">
                        <dt>ID</dt>
                        <dd class="font-mono"><?= (int)$solicitud['id'] ?></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>IP</dt>
                        <dd class="font-mono"><?= htmlspecialchars($solicitud['ip'] ?? '—') ?></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Recibida</dt>
                        <dd><?= date('d/m/Y H:i:s', strtotime($solicitud['created_at'])) ?></dd>
                    </div>
                    <?php if ($solicitud['updated_at'] && $solicitud['updated_at'] !== $solicitud['created_at']): ?>
                    <div class="flex justify-between">
                        <dt>Actualizada</dt>
                        <dd><?= date('d/m/Y H:i:s', strtotime($solicitud['updated_at'])) ?></dd>
                    </div>
                    <?php endif; ?>
                </dl>
            </div>

        </div>
    </div>

</div>
