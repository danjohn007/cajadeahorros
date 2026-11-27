<!-- Header -->
<div class="mb-6">
    <a href="<?= BASE_URL ?>/ahorro" class="text-blue-600 hover:text-blue-800 mb-2 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Volver a Ahorro
    </a>
    <h2 class="text-2xl font-bold text-gray-800">Registrar Movimiento de Ahorro</h2>
</div>

<!-- Movimiento Realizado - Print Option -->
<?php if (!empty($movimientoRealizado)): ?>
<div class="mb-6 p-6 bg-green-50 border border-green-200 rounded-lg" id="movimiento-exitoso">
    <div class="flex items-start justify-between">
        <div class="flex items-start">
            <i class="fas fa-check-circle text-green-500 text-2xl mt-0.5 mr-3"></i>
            <div>
                <h3 class="font-bold text-green-800 text-lg">¡Movimiento Registrado Exitosamente!</h3>
                <p class="text-green-700 mt-1">
                    <?= ucfirst($movimientoRealizado['tipo']) ?> de 
                    <strong>$<?= number_format($movimientoRealizado['monto'], 2) ?></strong>
                </p>
                <p class="text-green-600 text-sm mt-1">
                    <?= htmlspecialchars($movimientoRealizado['nombre_socio']) ?> - 
                    Cuenta: <?= htmlspecialchars($movimientoRealizado['numero_cuenta']) ?>
                </p>
                <p class="text-green-600 text-sm">
                    Nuevo Saldo: <strong>$<?= number_format($movimientoRealizado['saldo_nuevo'], 2) ?></strong>
                </p>
            </div>
        </div>
        <button type="button" onclick="imprimirMovimiento()" 
                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition flex items-center">
            <i class="fas fa-print mr-2"></i> Imprimir Comprobante
        </button>
    </div>
</div>

<!-- Hidden Print Template -->
<div id="print-template" class="hidden">
    <div style="font-family: Arial, sans-serif; padding: 20px; max-width: 400px; margin: 0 auto;">
        <div style="text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 15px;">
            <h2 style="margin: 0;">CAJA DE AHORROS</h2>
            <p style="margin: 5px 0; font-size: 14px;">Comprobante de <?= ucfirst($movimientoRealizado['tipo']) ?></p>
        </div>
        
        <div style="margin-bottom: 15px;">
            <p style="margin: 5px 0;"><strong>Folio:</strong> <?= str_pad($movimientoRealizado['id'], 6, '0', STR_PAD_LEFT) ?></p>
            <p style="margin: 5px 0;"><strong>Fecha:</strong> <?= date('d/m/Y H:i:s', strtotime($movimientoRealizado['fecha'])) ?></p>
        </div>
        
        <div style="border: 1px solid #ccc; padding: 10px; margin-bottom: 15px;">
            <p style="margin: 5px 0;"><strong>Socio:</strong> <?= htmlspecialchars($movimientoRealizado['nombre_socio']) ?></p>
            <p style="margin: 5px 0;"><strong>No. Socio:</strong> <?= htmlspecialchars($movimientoRealizado['numero_socio']) ?></p>
            <p style="margin: 5px 0;"><strong>Cuenta:</strong> <?= htmlspecialchars($movimientoRealizado['numero_cuenta']) ?></p>
        </div>
        
        <div style="border: 1px solid #ccc; padding: 10px; margin-bottom: 15px;">
            <p style="margin: 5px 0;"><strong>Tipo:</strong> <?= ucfirst($movimientoRealizado['tipo']) ?></p>
            <p style="margin: 5px 0; font-size: 18px;"><strong>Monto: $<?= number_format($movimientoRealizado['monto'], 2) ?></strong></p>
            <?php if ($movimientoRealizado['concepto']): ?>
            <p style="margin: 5px 0;"><strong>Concepto:</strong> <?= htmlspecialchars($movimientoRealizado['concepto']) ?></p>
            <?php endif; ?>
            <?php if ($movimientoRealizado['referencia']): ?>
            <p style="margin: 5px 0;"><strong>Referencia:</strong> <?= htmlspecialchars($movimientoRealizado['referencia']) ?></p>
            <?php endif; ?>
        </div>
        
        <div style="border: 1px solid #ccc; padding: 10px; margin-bottom: 15px;">
            <p style="margin: 5px 0;"><strong>Saldo Anterior:</strong> $<?= number_format($movimientoRealizado['saldo_anterior'], 2) ?></p>
            <p style="margin: 5px 0; font-size: 16px;"><strong>Saldo Nuevo: $<?= number_format($movimientoRealizado['saldo_nuevo'], 2) ?></strong></p>
        </div>
        
        <div style="text-align: center; border-top: 1px dashed #ccc; padding-top: 10px; margin-top: 15px;">
            <p style="margin: 5px 0; font-size: 12px;">Atendió: <?= htmlspecialchars($movimientoRealizado['usuario']) ?></p>
            <p style="margin: 5px 0; font-size: 12px;">Este comprobante es válido sin firma ni sello</p>
        </div>
    </div>
</div>

<script>
function imprimirMovimiento() {
    var printContent = document.getElementById('print-template').innerHTML;
    var printWindow = window.open('', '_blank', 'width=450,height=600');
    printWindow.document.write('<html><head><title>Comprobante de Movimiento</title>');
    printWindow.document.write('<style>@media print { body { margin: 0; } }</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write(printContent);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.focus();
    setTimeout(function() { printWindow.print(); }, 250);
}
</script>
<?php endif; ?>

<!-- Errors -->
<?php if (!empty($errors)): ?>
<div class="mb-6 p-4 bg-red-100 border border-red-200 text-red-700 rounded-lg">
    <div class="flex items-start">
        <i class="fas fa-exclamation-circle mt-0.5 mr-2"></i>
        <div>
            <p class="font-medium">Por favor corrige los siguientes errores:</p>
            <ul class="mt-2 list-disc list-inside">
                <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form -->
    <div class="lg:col-span-2">
        <form method="POST" action="<?= BASE_URL ?>/ahorro/movimiento" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-exchange-alt text-green-500 mr-2"></i> Datos del Movimiento
                </h3>
                
                <div class="space-y-4">
                    <!-- Socio Search -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Socio *</label>
                        <div class="relative">
                            <input type="hidden" name="socio_id" id="socio_id_hidden" value="<?= htmlspecialchars($data['socio_id'] ?? ($_GET['socio'] ?? '')) ?>" required>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" id="socio_search" 
                                       placeholder="Buscar por nombre, número de socio, RFC o CURP..."
                                       autocomplete="off"
                                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            </div>
                            <div id="socio_results" class="absolute z-10 w-full bg-white border border-gray-300 rounded-lg shadow-lg mt-1 max-h-60 overflow-y-auto hidden"></div>
                            <div id="socio_selected" class="mt-2 p-3 bg-green-50 rounded-lg hidden">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium text-green-800" id="socio_nombre"></p>
                                        <p class="text-sm text-green-600" id="socio_info"></p>
                                    </div>
                                    <button type="button" onclick="clearSocio()" class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <p class="text-sm text-gray-500 mt-1">Escribe para buscar por nombre, número de socio, RFC o CURP</p>
                    </div>
                    
                    <!-- Tipo -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Movimiento *</label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 <?= ($data['tipo'] ?? '') === 'aportacion' ? 'border-green-500 bg-green-50' : 'border-gray-300' ?>">
                                <input type="radio" name="tipo" value="aportacion" required 
                                       <?= ($data['tipo'] ?? '') === 'aportacion' ? 'checked' : '' ?>
                                       class="hidden" onchange="this.closest('form').querySelectorAll('label.flex').forEach(l => l.classList.remove('border-green-500', 'bg-green-50')); this.closest('label').classList.add('border-green-500', 'bg-green-50');">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-arrow-down text-green-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">Aportación</p>
                                    <p class="text-sm text-gray-500">Depósito de ahorro</p>
                                </div>
                            </label>
                            <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 <?= ($data['tipo'] ?? '') === 'retiro' ? 'border-red-500 bg-red-50' : 'border-gray-300' ?>">
                                <input type="radio" name="tipo" value="retiro" required 
                                       <?= ($data['tipo'] ?? '') === 'retiro' ? 'checked' : '' ?>
                                       class="hidden" onchange="this.closest('form').querySelectorAll('label.flex').forEach(l => l.classList.remove('border-red-500', 'bg-red-50')); this.closest('label').classList.add('border-red-500', 'bg-red-50');">
                                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-arrow-up text-red-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">Retiro</p>
                                    <p class="text-sm text-gray-500">Retiro de ahorro</p>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Monto -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Monto *</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">$</span>
                            <input type="number" name="monto" id="monto" step="0.01" min="0.01" required
                                   value="<?= htmlspecialchars($data['monto'] ?? '') ?>"
                                   class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>
                    
                    <!-- Concepto -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Concepto</label>
                        <input type="text" name="concepto" value="<?= htmlspecialchars($data['concepto'] ?? '') ?>"
                               placeholder="Ej: Aportación quincenal, Retiro personal..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <!-- Referencia -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Referencia</label>
                        <input type="text" name="referencia" value="<?= htmlspecialchars($data['referencia'] ?? '') ?>"
                               placeholder="Número de recibo, folio, etc."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <!-- Método de Pago -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Método de Pago *</label>
                        <select name="metodo_pago" id="metodo_pago" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            <option value="">Seleccionar método...</option>
                            <option value="efectivo" <?= ($data['metodo_pago'] ?? '') === 'efectivo' ? 'selected' : '' ?>>Efectivo</option>
                            <option value="transferencia" <?= ($data['metodo_pago'] ?? '') === 'transferencia' ? 'selected' : '' ?>>Transferencia Bancaria</option>
                            <option value="cheque" <?= ($data['metodo_pago'] ?? '') === 'cheque' ? 'selected' : '' ?>>Cheque</option>
                            <option value="tarjeta" <?= ($data['metodo_pago'] ?? '') === 'tarjeta' ? 'selected' : '' ?>>Tarjeta de Débito/Crédito</option>
                            <option value="nomina" <?= ($data['metodo_pago'] ?? '') === 'nomina' ? 'selected' : '' ?>>Descuento de Nómina</option>
                            <option value="otro" <?= ($data['metodo_pago'] ?? '') === 'otro' ? 'selected' : '' ?>>Otro</option>
                        </select>
                    </div>
                    
                    <!-- Adjuntar Comprobante -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Adjuntar Comprobante
                            <span class="text-gray-500 text-xs">(Opcional)</span>
                        </label>
                        <input type="file" name="comprobante" id="comprobante" accept="image/*,application/pdf"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <p class="text-xs text-gray-500 mt-1">Formatos permitidos: JPG, PNG, PDF. Tamaño máximo: 5MB</p>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="p-6 bg-gray-50 flex justify-end space-x-4">
                <a href="<?= BASE_URL ?>/ahorro" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <i class="fas fa-save mr-2"></i> Registrar Movimiento
                </button>
            </div>
        </form>
    </div>
    
    <!-- Info Panel -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm p-6" id="socioInfo" style="display: none;">
            <h3 class="font-semibold text-gray-800 mb-4">Información de Cuenta</h3>
            <div class="text-center mb-4">
                <p class="text-sm text-gray-500">Saldo Actual</p>
                <p class="text-3xl font-bold text-green-600" id="saldoActual">$0.00</p>
                <p class="text-sm text-gray-500 mt-1" id="numeroCuenta"></p>
            </div>
            <div class="border-t pt-4">
                <p class="text-sm text-gray-500 mb-2">Saldo después del movimiento:</p>
                <p class="text-2xl font-bold" id="saldoNuevo">$0.00</p>
            </div>
        </div>
        
        <div class="bg-blue-50 rounded-xl p-6 mt-6">
            <h3 class="font-semibold text-blue-800 mb-2">
                <i class="fas fa-info-circle mr-1"></i> Información
            </h3>
            <ul class="text-sm text-blue-700 space-y-2">
                <li>• Las aportaciones incrementan el saldo del socio</li>
                <li>• Los retiros disminuyen el saldo disponible</li>
                <li>• No se permiten retiros mayores al saldo</li>
                <li>• Todos los movimientos quedan registrados en la bitácora</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const socioSearchInput = document.getElementById('socio_search');
    const socioIdHidden = document.getElementById('socio_id_hidden');
    const socioResults = document.getElementById('socio_results');
    const socioSelected = document.getElementById('socio_selected');
    const socioNombre = document.getElementById('socio_nombre');
    const socioInfo = document.getElementById('socio_info');
    const montoInput = document.getElementById('monto');
    const tipoInputs = document.querySelectorAll('input[name="tipo"]');
    const infoPanelSocio = document.getElementById('socioInfo');
    const saldoActual = document.getElementById('saldoActual');
    const numeroCuenta = document.getElementById('numeroCuenta');
    const saldoNuevo = document.getElementById('saldoNuevo');
    
    let currentSocioData = null;
    let searchTimeout = null;
    
    // Función para buscar socios
    function buscarSocios(query) {
        if (query.length < 2) {
            socioResults.classList.add('hidden');
            return;
        }
        
        fetch('<?= BASE_URL ?>/api/buscarSocios?q=' + encodeURIComponent(query))
            .then(response => {
                // Only validate Content-Type for error responses to prevent parsing HTML
                // For success responses (2xx), attempt JSON parsing regardless of Content-Type
                if (!response.ok) {
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('application/json')) {
                        throw new Error('Error del servidor (código: ' + response.status + ')');
                    }
                }
                
                // Try to parse JSON, catch errors if response is not valid JSON
                return response.json().catch(error => {
                    console.error('Error parsing JSON response:', error);
                    throw new Error('El servidor devolvió una respuesta inválida');
                });
            })
            .then(data => {
                if (data.results && data.results.length > 0) {
                    socioResults.innerHTML = data.results.map(socio => {
                        const socioData = JSON.stringify(socio).replace(/"/g, '&quot;');
                        return `
                            <div class="p-3 hover:bg-gray-100 cursor-pointer border-b border-gray-200" 
                                 data-socio="${socioData}">
                                <p class="font-medium">${socio.nombre} ${socio.apellido_paterno} ${socio.apellido_materno || ''}</p>
                                <p class="text-sm text-gray-500">${socio.numero_socio} | RFC: ${socio.rfc || 'N/A'}</p>
                            </div>
                        `;
                    }).join('');
                    socioResults.classList.remove('hidden');
                    
                    // Agregar event listeners a los resultados
                    socioResults.querySelectorAll('[data-socio]').forEach(item => {
                        item.addEventListener('click', function() {
                            const socio = JSON.parse(this.dataset.socio);
                            seleccionarSocio(socio);
                        });
                    });
                } else {
                    socioResults.innerHTML = '<div class="p-3 text-gray-500 text-center">No se encontraron resultados</div>';
                    socioResults.classList.remove('hidden');
                }
            })
            .catch(error => {
                console.error('Error al buscar socios:', error);
                socioResults.innerHTML = '<div class="p-3 text-red-500 text-center">Error al buscar socios. Por favor intente nuevamente.</div>';
                socioResults.classList.remove('hidden');
            });
    }
    
    // Función para seleccionar un socio
    function seleccionarSocio(socio) {
        // Obtener datos completos de la cuenta de ahorro
        fetch('<?= BASE_URL ?>/api/socio/' + socio.id + '/cuenta')
            .then(response => {
                // Only validate Content-Type for error responses
                if (!response.ok) {
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('application/json')) {
                        throw new Error('Error al obtener datos de la cuenta (código: ' + response.status + ')');
                    }
                }
                
                // Try to parse JSON, catch errors if response is not valid JSON
                return response.json().catch(error => {
                    console.error('Error parsing JSON response:', error);
                    throw new Error('El servidor devolvió una respuesta inválida');
                });
            })
            .then(data => {
                currentSocioData = data;
                socioIdHidden.value = socio.id;
                socioNombre.textContent = `${socio.nombre} ${socio.apellido_paterno} ${socio.apellido_materno || ''}`;
                socioInfo.textContent = `${socio.numero_socio} | RFC: ${socio.rfc || 'N/A'}`;
                socioSelected.classList.remove('hidden');
                socioSearchInput.value = '';
                socioResults.classList.add('hidden');
                
                // Actualizar panel de información
                updateInfo();
            })
            .catch(error => {
                console.error('Error al obtener datos del socio:', error);
                // Si falla el API, usar solo los datos básicos
                currentSocioData = { saldo: 0, numero_cuenta: socio.numero_socio };
                socioIdHidden.value = socio.id;
                socioNombre.textContent = `${socio.nombre} ${socio.apellido_paterno} ${socio.apellido_materno || ''}`;
                socioInfo.textContent = `${socio.numero_socio} | RFC: ${socio.rfc || 'N/A'}`;
                socioSelected.classList.remove('hidden');
                socioSearchInput.value = '';
                socioResults.classList.add('hidden');
                updateInfo();
            });
    }
    
    // Función para limpiar la selección
    window.clearSocio = function() {
        socioIdHidden.value = '';
        socioSelected.classList.add('hidden');
        currentSocioData = null;
        infoPanelSocio.style.display = 'none';
    };
    
    // Event listener para búsqueda
    socioSearchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            buscarSocios(this.value);
        }, 300);
    });
    
    // Cerrar resultados al hacer clic fuera
    document.addEventListener('click', function(e) {
        if (!socioSearchInput.contains(e.target) && !socioResults.contains(e.target)) {
            socioResults.classList.add('hidden');
        }
    });
    
    function updateInfo() {
        if (currentSocioData && socioIdHidden.value) {
            const saldo = parseFloat(currentSocioData.saldo) || 0;
            const cuenta = currentSocioData.numero_cuenta || '';
            const monto = parseFloat(montoInput.value) || 0;
            const tipo = document.querySelector('input[name="tipo"]:checked')?.value;
            
            infoPanelSocio.style.display = 'block';
            saldoActual.textContent = '$' + saldo.toLocaleString('es-MX', {minimumFractionDigits: 2});
            numeroCuenta.textContent = cuenta;
            
            let nuevoSaldo = saldo;
            if (tipo === 'aportacion') {
                nuevoSaldo = saldo + monto;
                saldoNuevo.className = 'text-2xl font-bold text-green-600';
            } else if (tipo === 'retiro') {
                nuevoSaldo = saldo - monto;
                saldoNuevo.className = nuevoSaldo < 0 ? 'text-2xl font-bold text-red-600' : 'text-2xl font-bold text-orange-600';
            }
            saldoNuevo.textContent = '$' + nuevoSaldo.toLocaleString('es-MX', {minimumFractionDigits: 2});
        } else {
            infoPanelSocio.style.display = 'none';
        }
    }
    
    montoInput.addEventListener('input', updateInfo);
    tipoInputs.forEach(input => input.addEventListener('change', updateInfo));
    
    // Cargar socio preseleccionado si existe
    const preselectedSocioId = socioIdHidden.value;
    if (preselectedSocioId) {
        fetch('<?= BASE_URL ?>/api/socio/' + preselectedSocioId)
            .then(response => {
                // Only validate Content-Type for error responses
                if (!response.ok) {
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('application/json')) {
                        throw new Error('Error al cargar socio preseleccionado (código: ' + response.status + ')');
                    }
                }
                
                // Try to parse JSON, catch errors if response is not valid JSON
                return response.json().catch(error => {
                    console.error('Error parsing JSON response:', error);
                    throw new Error('El servidor devolvió una respuesta inválida');
                });
            })
            .then(socio => {
                if (socio.id) {
                    seleccionarSocio(socio);
                }
            })
            .catch(error => console.error('Error al cargar socio preseleccionado:', error));
    }
});
</script>
