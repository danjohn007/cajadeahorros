<!-- Header -->
<div class="mb-6">
    <a href="<?= BASE_URL ?>/creditos/tipos" class="text-blue-600 hover:text-blue-800 mb-2 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Volver a Tipos de Crédito
    </a>
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Constructor de Formularios</h2>
            <p class="text-gray-600"><?= htmlspecialchars($tipoCred['nombre']) ?> - Campos Personalizados</p>
        </div>
        <button onclick="guardarOrden()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
            <i class="fas fa-save mr-2"></i> Guardar Cambios
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Campos Disponibles -->
    <div class="lg:col-span-1 bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-toolbox text-purple-600 mr-2"></i> Tipos de Campo
        </h3>
        
        <div class="space-y-2">
            <div class="p-3 bg-gray-50 rounded-lg cursor-move hover:bg-gray-100 border border-gray-200" 
                 draggable="true" 
                 ondragstart="dragStart(event)" 
                 data-tipo="text">
                <i class="fas fa-font text-blue-600 mr-2"></i>
                <span class="font-medium">Texto</span>
                <p class="text-xs text-gray-500 mt-1">Campo de texto simple</p>
            </div>
            
            <div class="p-3 bg-gray-50 rounded-lg cursor-move hover:bg-gray-100 border border-gray-200" 
                 draggable="true" 
                 ondragstart="dragStart(event)" 
                 data-tipo="number">
                <i class="fas fa-hashtag text-green-600 mr-2"></i>
                <span class="font-medium">Número</span>
                <p class="text-xs text-gray-500 mt-1">Campo numérico</p>
            </div>
            
            <div class="p-3 bg-gray-50 rounded-lg cursor-move hover:bg-gray-100 border border-gray-200" 
                 draggable="true" 
                 ondragstart="dragStart(event)" 
                 data-tipo="date">
                <i class="fas fa-calendar text-red-600 mr-2"></i>
                <span class="font-medium">Fecha</span>
                <p class="text-xs text-gray-500 mt-1">Selector de fecha</p>
            </div>
            
            <div class="p-3 bg-gray-50 rounded-lg cursor-move hover:bg-gray-100 border border-gray-200" 
                 draggable="true" 
                 ondragstart="dragStart(event)" 
                 data-tipo="select">
                <i class="fas fa-list text-purple-600 mr-2"></i>
                <span class="font-medium">Selección</span>
                <p class="text-xs text-gray-500 mt-1">Lista de opciones</p>
            </div>
            
            <div class="p-3 bg-gray-50 rounded-lg cursor-move hover:bg-gray-100 border border-gray-200" 
                 draggable="true" 
                 ondragstart="dragStart(event)" 
                 data-tipo="textarea">
                <i class="fas fa-align-left text-orange-600 mr-2"></i>
                <span class="font-medium">Área de Texto</span>
                <p class="text-xs text-gray-500 mt-1">Texto multilínea</p>
            </div>
            
            <div class="p-3 bg-gray-50 rounded-lg cursor-move hover:bg-gray-100 border border-gray-200" 
                 draggable="true" 
                 ondragstart="dragStart(event)" 
                 data-tipo="checkbox">
                <i class="fas fa-check-square text-indigo-600 mr-2"></i>
                <span class="font-medium">Casilla</span>
                <p class="text-xs text-gray-500 mt-1">Checkbox sí/no</p>
            </div>
            
            <div class="p-3 bg-gray-50 rounded-lg cursor-move hover:bg-gray-100 border border-gray-200" 
                 draggable="true" 
                 ondragstart="dragStart(event)" 
                 data-tipo="email">
                <i class="fas fa-envelope text-cyan-600 mr-2"></i>
                <span class="font-medium">Email</span>
                <p class="text-xs text-gray-500 mt-1">Campo de correo electrónico</p>
            </div>
            
            <div class="p-3 bg-gray-50 rounded-lg cursor-move hover:bg-gray-100 border border-gray-200" 
                 draggable="true" 
                 ondragstart="dragStart(event)" 
                 data-tipo="tel">
                <i class="fas fa-phone text-green-600 mr-2"></i>
                <span class="font-medium">Teléfono</span>
                <p class="text-xs text-gray-500 mt-1">Campo de teléfono</p>
            </div>
            
            <div class="p-3 bg-gray-50 rounded-lg cursor-move hover:bg-gray-100 border border-gray-200" 
                 draggable="true" 
                 ondragstart="dragStart(event)" 
                 data-tipo="radio">
                <i class="fas fa-dot-circle text-pink-600 mr-2"></i>
                <span class="font-medium">Radio</span>
                <p class="text-xs text-gray-500 mt-1">Botones de opción</p>
            </div>
            
            <div class="p-3 bg-gray-50 rounded-lg cursor-move hover:bg-gray-100 border border-gray-200" 
                 draggable="true" 
                 ondragstart="dragStart(event)" 
                 data-tipo="file">
                <i class="fas fa-file-upload text-teal-600 mr-2"></i>
                <span class="font-medium">Archivo</span>
                <p class="text-xs text-gray-500 mt-1">Subir documento</p>
            </div>

            <div class="p-3 bg-gray-50 rounded-lg cursor-move hover:bg-gray-100 border border-gray-200" 
                 draggable="true" 
                 ondragstart="dragStart(event)" 
                 data-tipo="titulo">
                <i class="fas fa-heading text-violet-600 mr-2"></i>
                <span class="font-medium">Título</span>
                <p class="text-xs text-gray-500 mt-1">Separador de secciones</p>
            </div>
        </div>
        
        <div class="mt-6 p-4 bg-blue-50 rounded-lg">
            <p class="text-xs text-blue-700">
                <i class="fas fa-info-circle mr-1"></i>
                Arrastra los tipos de campo al área de construcción para agregarlos al formulario.
            </p>
        </div>
    </div>
    
    <!-- Constructor de Formulario -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-hammer text-blue-600 mr-2"></i> Formulario
        </h3>
        
        <div id="formBuilder" 
             class="min-h-96 border-2 border-dashed border-gray-300 rounded-lg p-4"
             ondrop="drop(event)" 
             ondragover="allowDrop(event)"
             ondragleave="dragLeaveDrop(event)">
            
            <?php if (empty($campos)): ?>
            <div id="emptyPlaceholder" class="text-center py-12 text-gray-400">
                <i class="fas fa-mouse-pointer text-4xl mb-3"></i>
                <p>Arrastra campos aquí para construir el formulario</p>
            </div>
            <?php else: ?>
            <!-- Campos existentes -->
            <?php foreach ($campos as $campo): ?>
            <div class="campo-item mb-2 p-4 bg-gray-50 rounded-lg border border-gray-200 hover:shadow-md transition"
                 draggable="true"
                 data-id="<?= $campo['id'] ?>"
                 data-orden="<?= $campo['orden'] ?>"
                 ondragstart="dragStartExisting(event)"
                 ondragover="dragOverItem(event)"
                 ondragleave="dragLeaveItem(event)"
                 ondrop="dropOnItem(event)">
                <div class="drag-indicator-top hidden h-1 bg-blue-500 rounded mb-2 -mt-2 -mx-4"></div>
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-grip-vertical text-gray-400 mr-3 cursor-move"></i>
                            <span class="font-medium text-gray-800"><?= htmlspecialchars($campo['campo_etiqueta']) ?></span>
                            <?php if ($campo['es_requerido']): ?>
                            <span class="ml-2 px-2 py-0.5 bg-red-100 text-red-700 text-xs rounded">Requerido</span>
                            <?php endif; ?>
                        </div>
                        <p class="text-sm text-gray-600 ml-8">
                            Tipo: <span class="font-medium"><?= ucfirst($campo['campo_tipo']) ?></span>
                            <?php if ($campo['campo_nombre']): ?>
                            | Nombre: <span class="font-mono text-xs"><?= $campo['campo_nombre'] ?></span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="flex space-x-2">
                        <button type="button" onclick="editarCampo(<?= $campo['id'] ?>)" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" onclick="eliminarCampo(<?= $campo['id'] ?>)" class="text-red-600 hover:text-red-800">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="drag-indicator-bottom hidden h-1 bg-blue-500 rounded mt-2 -mb-2 -mx-4"></div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal para configurar campo -->
<div id="campoModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold text-gray-800">Configurar Campo</h3>
            <button onclick="cerrarModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <form id="campoForm" method="POST" action="<?= BASE_URL ?>/creditos/tipo/<?= $tipoCred['id'] ?>/campos">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="campo_id" id="campo_id">
            <input type="hidden" name="campo_tipo" id="campo_tipo">
            <input type="hidden" name="tipo_credito_id" value="<?= $tipoCred['id'] ?>">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Etiqueta del Campo *</label>
                    <input type="text" name="campo_etiqueta" id="campo_etiqueta" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="Ej: Marca del Vehículo">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nombre del Campo *</label>
                    <input type="text" name="campo_nombre" id="campo_nombre" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="Ej: marca_vehiculo">
                    <p class="text-xs text-gray-500 mt-1">Solo letras minúsculas, números y guiones bajos</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Placeholder</label>
                    <input type="text" name="campo_placeholder" id="campo_placeholder"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="Texto de ayuda">
                </div>
                
                <div id="opcionesContainer" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Opciones (una por línea)</label>
                    <textarea name="campo_opciones" id="campo_opciones" rows="4"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                              placeholder="Opción 1&#10;Opción 2&#10;Opción 3"></textarea>
                </div>
                
                <div class="flex items-center">
                    <input type="checkbox" name="es_requerido" id="es_requerido" value="1"
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="es_requerido" class="ml-2 text-sm text-gray-700">Campo requerido</label>
                </div>
            </div>
            
            <div class="flex justify-end space-x-4 mt-6">
                <button type="button" onclick="cerrarModal()" 
                        class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                    Cancelar
                </button>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i> Guardar Campo
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let draggedElement = null;
let draggedType = null;

function allowDrop(ev) {
    ev.preventDefault();
    ev.currentTarget.classList.add('bg-blue-50');
}

function dragLeaveDrop(ev) {
    ev.currentTarget.classList.remove('bg-blue-50');
}

function dragStart(ev) {
    const tile = ev.target.closest('[data-tipo]');
    if (!tile) return;
    draggedType = tile.dataset.tipo;
    draggedElement = null;
    ev.dataTransfer.effectAllowed = 'copy';
}

function dragStartExisting(ev) {
    draggedElement = ev.currentTarget;
    draggedType = null;
    ev.dataTransfer.effectAllowed = 'move';
    // slight delay so the element doesn't disappear instantly
    setTimeout(() => draggedElement && draggedElement.classList.add('opacity-50'), 0);
}

function dragOverItem(ev) {
    if (!draggedElement) return; // only reorder existing items
    ev.preventDefault();
    ev.stopPropagation();

    const target = ev.currentTarget;
    if (target === draggedElement) return;

    clearDragIndicators();

    const rect = target.getBoundingClientRect();
    const midY = rect.top + rect.height / 2;
    const indicatorTop = target.querySelector('.drag-indicator-top');
    const indicatorBottom = target.querySelector('.drag-indicator-bottom');

    if (ev.clientY < midY) {
        if (indicatorTop) indicatorTop.classList.remove('hidden');
    } else {
        if (indicatorBottom) indicatorBottom.classList.remove('hidden');
    }
}

function dragLeaveItem(ev) {
    const target = ev.currentTarget;
    // only clear if we actually left the element (not just moved to a child)
    if (!target.contains(ev.relatedTarget)) {
        const indicatorTop = target.querySelector('.drag-indicator-top');
        const indicatorBottom = target.querySelector('.drag-indicator-bottom');
        if (indicatorTop) indicatorTop.classList.add('hidden');
        if (indicatorBottom) indicatorBottom.classList.add('hidden');
    }
}

function dropOnItem(ev) {
    ev.preventDefault();
    ev.stopPropagation();

    if (!draggedElement) return;

    const target = ev.currentTarget;
    if (target === draggedElement) {
        clearDragIndicators();
        return;
    }

    const rect = target.getBoundingClientRect();
    const midY = rect.top + rect.height / 2;
    const formBuilder = document.getElementById('formBuilder');

    if (ev.clientY < midY) {
        formBuilder.insertBefore(draggedElement, target);
    } else {
        formBuilder.insertBefore(draggedElement, target.nextSibling);
    }

    clearDragIndicators();
    draggedElement.classList.remove('opacity-50');
    draggedElement = null;
}

function clearDragIndicators() {
    document.querySelectorAll('.drag-indicator-top, .drag-indicator-bottom').forEach(el => {
        el.classList.add('hidden');
    });
}

function drop(ev) {
    ev.preventDefault();
    ev.currentTarget.classList.remove('bg-blue-50');

    if (draggedType) {
        // New field type dropped onto empty area
        abrirModalNuevo(draggedType);
        draggedType = null;
    } else if (draggedElement) {
        // Existing field dropped onto empty area – append to end
        const formBuilder = ev.currentTarget;
        if (formBuilder.id === 'formBuilder') {
            formBuilder.appendChild(draggedElement);
        }
        draggedElement.classList.remove('opacity-50');
        draggedElement = null;
    }
}

function abrirModalNuevo(tipo) {
    document.getElementById('campoModal').classList.remove('hidden');
    document.getElementById('campo_id').value = '';
    document.getElementById('campo_tipo').value = tipo;
    document.getElementById('campo_etiqueta').value = '';
    document.getElementById('campo_nombre').value = '';
    document.getElementById('campo_placeholder').value = '';
    document.getElementById('campo_opciones').value = '';
    document.getElementById('es_requerido').checked = false;
    
    // Mostrar/ocultar opciones según el tipo
    const opcionesContainer = document.getElementById('opcionesContainer');
    if (tipo === 'select' || tipo === 'radio') {
        opcionesContainer.classList.remove('hidden');
    } else {
        opcionesContainer.classList.add('hidden');
    }
}

function editarCampo(id) {
    // Cargar datos del campo y abrir modal
    fetch('<?= BASE_URL ?>/api/credito-campo/' + id)
        .then(response => response.json())
        .then(campo => {
            document.getElementById('campoModal').classList.remove('hidden');
            document.getElementById('campo_id').value = campo.id;
            document.getElementById('campo_tipo').value = campo.campo_tipo;
            document.getElementById('campo_etiqueta').value = campo.campo_etiqueta;
            document.getElementById('campo_nombre').value = campo.campo_nombre;
            document.getElementById('campo_placeholder').value = campo.campo_placeholder || '';
            document.getElementById('es_requerido').checked = campo.es_requerido == 1;
            
            if (campo.campo_opciones) {
                const opciones = JSON.parse(campo.campo_opciones);
                document.getElementById('campo_opciones').value = opciones.join('\n');
            }
            
            const opcionesContainer = document.getElementById('opcionesContainer');
            if (campo.campo_tipo === 'select' || campo.campo_tipo === 'radio') {
                opcionesContainer.classList.remove('hidden');
            } else {
                opcionesContainer.classList.add('hidden');
            }
        });
}

function eliminarCampo(id) {
    if (confirm('¿Estás seguro de eliminar este campo?')) {
        fetch('<?= BASE_URL ?>/api/credito-campo/' + id, {
            method: 'DELETE',
            headers: {
                'X-CSRF-Token': '<?= csrf_token() ?>'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error al eliminar el campo');
            }
        });
    }
}

function cerrarModal() {
    document.getElementById('campoModal').classList.add('hidden');
}

function guardarOrden() {
    const campos = document.querySelectorAll('.campo-item');
    const orden = [];
    
    campos.forEach((campo, index) => {
        orden.push({
            id: campo.dataset.id,
            orden: index + 1
        });
    });

    const btn = document.querySelector('[onclick="guardarOrden()"]');
    const originalHtml = btn ? btn.innerHTML : '';
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Guardando...';
    }
    
    fetch('<?= BASE_URL ?>/api/credito-campos-orden', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ orden: orden })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (btn) {
                btn.innerHTML = '<i class="fas fa-check mr-2"></i> ¡Guardado!';
                btn.classList.remove('bg-green-600');
                btn.classList.add('bg-green-500');
                setTimeout(() => {
                    btn.innerHTML = originalHtml;
                    btn.classList.remove('bg-green-500');
                    btn.classList.add('bg-green-600');
                    btn.disabled = false;
                }, 2000);
            }
        } else {
            if (btn) { btn.innerHTML = originalHtml; btn.disabled = false; }
            alert('Error al guardar el orden');
        }
    })
    .catch(() => {
        if (btn) { btn.innerHTML = originalHtml; btn.disabled = false; }
        alert('Error de conexión al guardar el orden');
    });
}

// Clean up drag state if drag is cancelled
document.addEventListener('dragend', function() {
    if (draggedElement) {
        draggedElement.classList.remove('opacity-50');
        draggedElement = null;
    }
    draggedType = null;
    clearDragIndicators();
    document.getElementById('formBuilder').classList.remove('bg-blue-50');
});

// Prevenir comportamiento por defecto en toda la página
document.addEventListener('dragover', function(e) {
    e.preventDefault();
});

document.addEventListener('drop', function(e) {
    if (e.target.id !== 'formBuilder' && !e.target.closest('#formBuilder')) {
        e.preventDefault();
    }
});
</script>
