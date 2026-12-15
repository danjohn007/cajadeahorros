<!-- Header -->
<div class="mb-6">
    <a href="<?= BASE_URL ?>/socios" class="text-blue-600 hover:text-blue-800 mb-2 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Volver a Socios
    </a>
    <h2 class="text-2xl font-bold text-gray-800"><?= $action === 'crear' ? 'Nuevo Socio' : 'Editar Socio' ?></h2>
</div>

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

<!-- Form -->
<form method="POST" action="<?= BASE_URL ?>/socios/<?= $action === 'crear' ? 'crear' : 'editar/' . ($socio['id'] ?? '') ?>" 
      class="bg-white rounded-xl shadow-sm" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    
    <!-- Datos SNTE -->
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-id-badge text-blue-500 mr-2"></i> Datos SNTE
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Enlace</label>
                <input type="text" name="enlace" value="<?= htmlspecialchars($socio['enlace'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ofrec</label>
                <input type="text" name="ofrec" value="<?= htmlspecialchars($socio['ofrec'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dependencia</label>
                <input type="text" name="dependencia" value="<?= htmlspecialchars($socio['dependencia'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Subdependencia</label>
                <input type="text" name="subdependencia" value="<?= htmlspecialchars($socio['subdependencia'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Direc</label>
                <input type="text" name="direc" value="<?= htmlspecialchars($socio['direc'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dpto</label>
                <input type="text" name="dpto" value="<?= htmlspecialchars($socio['dpto'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ofna</label>
                <input type="text" name="ofna" value="<?= htmlspecialchars($socio['ofna'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Plaza</label>
                <input type="text" name="plaza" value="<?= htmlspecialchars($socio['plaza'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
        </div>
    </div>
    
    <!-- Identificación -->
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-user text-blue-500 mr-2"></i> Identificación del Socio
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre Completo * <span class="text-gray-400 text-xs">(Apellidos Nombre)</span></label>
                <input type="text" name="nombre" value="<?= htmlspecialchars($socio['nombre'] ?? '') ?>" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent uppercase">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">RFC</label>
                <input type="text" name="rfc" value="<?= htmlspecialchars($socio['rfc'] ?? '') ?>" maxlength="13"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent uppercase">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Homonimia</label>
                <input type="text" name="homonimia" value="<?= htmlspecialchars($socio['homonimia'] ?? '') ?>" maxlength="2"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent uppercase">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">CURP</label>
                <input type="text" name="curp" value="<?= htmlspecialchars($socio['curp'] ?? '') ?>" maxlength="18"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent uppercase">
            </div>
        </div>
    </div>
    
    <!-- Fechas y Categorización -->
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-calendar-alt text-purple-500 mr-2"></i> Fechas y Categorización
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Fecha Inicio</label>
                <input type="date" name="fechainicio" value="<?= htmlspecialchars($socio['fechainicio'] ?? $socio['fecha_alta'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Fecha Cancelación</label>
                <input type="date" name="fechacanc" value="<?= htmlspecialchars($socio['fechacanc'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Categoría</label>
                <input type="text" name="categoria" value="<?= htmlspecialchars($socio['categoria'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Edo. Plaza</label>
                <input type="text" name="edoplaza" value="<?= htmlspecialchars($socio['edoplaza'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Municipio</label>
                <input type="text" name="municipio" value="<?= htmlspecialchars($socio['municipio'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Zona de Pago</label>
                <input type="text" name="znapago" value="<?= htmlspecialchars($socio['znapago'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Región</label>
                <input type="text" name="region" value="<?= htmlspecialchars($socio['region'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
        </div>
    </div>
    
    <!-- Contacto -->
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-phone text-green-500 mr-2"></i> Contacto
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                <input type="tel" name="telefono" value="<?= htmlspecialchars($socio['telefono'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico</label>
                <input type="email" name="correo" value="<?= htmlspecialchars($socio['correo'] ?? $socio['email'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
        </div>
    </div>
    
    <!-- Acceso al Sistema -->
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-lock text-red-500 mr-2"></i> Acceso al Sistema
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Usuario <span class="text-gray-400 text-xs">(por defecto RFC)</span></label>
                <input type="text" name="usuario" value="<?= htmlspecialchars($socio['usuario'] ?? $socio['rfc'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <?= $action === 'crear' ? 'Contraseña' : 'Nueva Contraseña' ?>
                    <?= $action === 'editar' ? '<span class="text-gray-400 text-xs">(dejar vacío para no cambiar)</span>' : '' ?>
                </label>
                <input type="password" name="pass" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Estado Laboral</label>
                <select name="estado" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <?php
                    $estadoActual = strtoupper($socio['estado'] ?? 'ACTIVO');
                    $estadosLaborales = ['ACTIVO','JUBILADO','COMISIONADO','LICENCIA','BAJA','INACTIVO'];
                    foreach ($estadosLaborales as $est):
                    ?>
                    <option value="<?= $est ?>" <?= $estadoActual === $est ? 'selected' : '' ?>><?= $est ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="flex items-center pt-6">
                <input type="checkbox" name="cambio" id="cambio" value="1"
                       <?= !empty($socio['cambio']) ? 'checked' : '' ?>
                       class="w-4 h-4 text-blue-600 rounded border-gray-300">
                <label for="cambio" class="ml-2 text-sm font-medium text-gray-700">Requiere cambio de contraseña</label>
            </div>
        </div>
    </div>
    
    <!-- Identificación Oficial -->
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-id-card text-teal-500 mr-2"></i> Identificación Oficial
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Adjuntar Identificación</label>
                <div class="flex items-center space-x-4">
                    <div class="flex-1">
                        <input type="file" name="identificacion_oficial" id="identificacion_oficial" 
                               accept="image/*" capture="environment"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               onchange="previewImage(this)">
                        <p class="text-xs text-gray-500 mt-1">Formatos: JPG, PNG, JPEG. Max 5MB</p>
                    </div>
                    <button type="button" onclick="openCamera()" 
                            class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition"
                            title="Tomar foto con cámara">
                        <i class="fas fa-camera"></i>
                    </button>
                </div>
                
                <div id="imagePreviewContainer" class="mt-4 hidden">
                    <p class="text-sm font-medium text-gray-700 mb-2">Vista previa:</p>
                    <img id="imagePreview" src="" alt="Vista previa" 
                         class="max-w-xs max-h-48 rounded-lg border border-gray-300">
                </div>
                
                <?php if (!empty($socio['identificacion_oficial'])): ?>
                <div class="mt-4">
                    <p class="text-sm font-medium text-gray-700 mb-2">Identificación actual:</p>
                    <img src="<?= BASE_URL ?>/uploads/identificaciones/<?= htmlspecialchars($socio['identificacion_oficial']) ?>" 
                         alt="Identificación actual" class="max-w-xs max-h-48 rounded-lg border border-gray-300">
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Camera Modal -->
            <div id="cameraModal" class="fixed inset-0 bg-black bg-opacity-75 hidden z-50 flex items-center justify-center">
                <div class="bg-white rounded-lg p-4 max-w-lg w-full mx-4">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-lg font-semibold">Capturar Identificación</h4>
                        <button type="button" onclick="closeCamera()" class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    <video id="cameraVideo" autoplay playsinline class="w-full rounded-lg"></video>
                    <canvas id="cameraCanvas" class="hidden"></canvas>
                    <div class="mt-4 flex justify-center space-x-4">
                        <button type="button" onclick="takePhoto()" 
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-camera mr-2"></i>Capturar
                        </button>
                        <button type="button" onclick="closeCamera()" 
                                class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-100">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Observaciones -->
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-sticky-note text-yellow-500 mr-2"></i> Observaciones
        </h3>
        
        <textarea name="observaciones" rows="3"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="Notas adicionales sobre el socio..."><?= htmlspecialchars($socio['observaciones'] ?? '') ?></textarea>
    </div>
    
    <!-- Actions -->
    <div class="p-6 bg-gray-50 flex justify-end space-x-4">
        <a href="<?= BASE_URL ?>/socios" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
            Cancelar
        </a>
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-save mr-2"></i> <?= $action === 'crear' ? 'Crear Socio' : 'Guardar Cambios' ?>
        </button>
    </div>
</form>

<script>
let videoStream = null;

function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const container = document.getElementById('imagePreviewContainer');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            container.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

async function openCamera() {
    const modal = document.getElementById('cameraModal');
    const video = document.getElementById('cameraVideo');
    
    try {
        videoStream = await navigator.mediaDevices.getUserMedia({ 
            video: { 
                facingMode: 'environment',
                width: { ideal: 1280 },
                height: { ideal: 720 }
            } 
        });
        video.srcObject = videoStream;
        modal.classList.remove('hidden');
    } catch (err) {
        alert('No se pudo acceder a la cámara. Asegúrese de dar permisos de cámara.');
        console.error('Error accessing camera:', err);
    }
}

function closeCamera() {
    const modal = document.getElementById('cameraModal');
    const video = document.getElementById('cameraVideo');
    
    if (videoStream) {
        videoStream.getTracks().forEach(track => track.stop());
        videoStream = null;
    }
    video.srcObject = null;
    modal.classList.add('hidden');
}

function takePhoto() {
    const video = document.getElementById('cameraVideo');
    const canvas = document.getElementById('cameraCanvas');
    const preview = document.getElementById('imagePreview');
    const container = document.getElementById('imagePreviewContainer');
    const input = document.getElementById('identificacion_oficial');
    
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    
    canvas.toBlob(function(blob) {
        const uniqueId = Date.now().toString(36) + Math.random().toString(36).substr(2, 9);
        const file = new File([blob], 'identificacion_' + uniqueId + '.jpg', { type: 'image/jpeg' });
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        input.files = dataTransfer.files;
        
        preview.src = URL.createObjectURL(blob);
        container.classList.remove('hidden');
        
        closeCamera();
    }, 'image/jpeg', 0.8);
}
</script>
