<!-- Header -->
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-user-check text-green-500 mr-2"></i> Completa tu Perfil
    </h2>
    <p class="text-gray-600 mt-1">
        Para acceder al sistema debes completar tu información personal y establecer tu contraseña definitiva.
    </p>
</div>

<!-- Info Banner -->
<div class="mb-6 p-4 bg-blue-50 border border-blue-200 text-blue-800 rounded-lg flex items-start">
    <i class="fas fa-info-circle mt-0.5 mr-3 text-blue-500 flex-shrink-0"></i>
    <div>
        <p class="font-medium">Tu solicitud de ingreso fue aprobada</p>
        <p class="text-sm mt-1">Por favor completa todos tus datos y establece un correo y contraseña permanentes para continuar.</p>
    </div>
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
<form method="POST" action="<?= BASE_URL ?>/socios/completar-perfil"
      class="bg-white rounded-xl shadow-sm" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <!-- Datos Personales -->
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-user text-blue-500 mr-2"></i> Datos Personales
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre(s) *</label>
                <input type="text" name="nombre" value="<?= htmlspecialchars($socio['nombre'] ?? '') ?>" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Apellido Paterno *</label>
                <input type="text" name="apellido_paterno" value="<?= htmlspecialchars($socio['apellido_paterno'] ?? '') ?>" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Apellido Materno</label>
                <input type="text" name="apellido_materno" value="<?= htmlspecialchars($socio['apellido_materno'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">RFC</label>
                <input type="text" name="rfc" value="<?= htmlspecialchars($socio['rfc'] ?? '') ?>" maxlength="13"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent uppercase">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">CURP</label>
                <input type="text" name="curp" value="<?= htmlspecialchars($socio['curp'] ?? '') ?>" maxlength="18"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent uppercase">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de Nacimiento</label>
                <input type="date" name="fecha_nacimiento" value="<?= htmlspecialchars($socio['fecha_nacimiento'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Género</label>
                <select name="genero" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Seleccionar...</option>
                    <option value="M" <?= ($socio['genero'] ?? '') === 'M' ? 'selected' : '' ?>>Masculino</option>
                    <option value="F" <?= ($socio['genero'] ?? '') === 'F' ? 'selected' : '' ?>>Femenino</option>
                    <option value="O" <?= ($socio['genero'] ?? '') === 'O' ? 'selected' : '' ?>>Otro</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Estado Civil</label>
                <select name="estado_civil" id="estado_civil_cp"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Seleccionar...</option>
                    <option value="soltero"    <?= ($socio['estado_civil'] ?? '') === 'soltero'    ? 'selected' : '' ?>>Soltero(a)</option>
                    <option value="casado"     <?= ($socio['estado_civil'] ?? '') === 'casado'     ? 'selected' : '' ?>>Casado(a)</option>
                    <option value="divorciado" <?= ($socio['estado_civil'] ?? '') === 'divorciado' ? 'selected' : '' ?>>Divorciado(a)</option>
                    <option value="viudo"      <?= ($socio['estado_civil'] ?? '') === 'viudo'      ? 'selected' : '' ?>>Viudo(a)</option>
                    <option value="union_libre" <?= ($socio['estado_civil'] ?? '') === 'union_libre' ? 'selected' : '' ?>>Unión Libre</option>
                </select>
            </div>
            <div id="bienes_separados_container_cp" style="display:<?= ($socio['estado_civil'] ?? '') === 'casado' ? 'block' : 'none' ?>">
                <label class="block text-sm font-medium text-gray-700 mb-1">Bienes Separados</label>
                <select name="bienes_separados" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Seleccionar...</option>
                    <option value="si" <?= ($socio['bienes_separados'] ?? '') === 'si' ? 'selected' : '' ?>>Sí</option>
                    <option value="no" <?= ($socio['bienes_separados'] ?? '') === 'no' ? 'selected' : '' ?>>No</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Acceso al sistema (Email y Contraseña) -->
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-key text-yellow-500 mr-2"></i> Datos de Acceso
        </h3>
        <p class="text-sm text-gray-500 mb-4">Establece tu correo y contraseña permanentes para acceder al sistema.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico *</label>
                <input type="email" name="email" value="<?= htmlspecialchars($socio['email'] ?? '') ?>" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1">Este correo se usará para iniciar sesión</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nueva Contraseña *</label>
                <div class="relative" x-data="{ show: false }">
                    <input :type="show ? 'text' : 'password'" name="new_password" required minlength="6"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Mínimo 6 caracteres">
                    <button type="button" @click="show = !show"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                        <i :class="show ? 'fa-eye-slash' : 'fa-eye'" class="fas text-sm"></i>
                    </button>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirmar Contraseña *</label>
                <div class="relative" x-data="{ show: false }">
                    <input :type="show ? 'text' : 'password'" name="new_password_confirm" required minlength="6"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Repite la contraseña">
                    <button type="button" @click="show = !show"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                        <i :class="show ? 'fa-eye-slash' : 'fa-eye'" class="fas text-sm"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Contacto -->
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-phone text-green-500 mr-2"></i> Información de Contacto
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                <input type="tel" name="telefono" value="<?= htmlspecialchars($socio['telefono'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Celular</label>
                <input type="tel" name="celular" value="<?= htmlspecialchars($socio['celular'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
        </div>
    </div>

    <!-- Dirección -->
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-map-marker-alt text-red-500 mr-2"></i> Dirección
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Dirección (Calle y Número)</label>
                <input type="text" name="direccion" value="<?= htmlspecialchars($socio['direccion'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Colonia</label>
                <input type="text" name="colonia" value="<?= htmlspecialchars($socio['colonia'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Municipio</label>
                <input type="text" name="municipio" value="<?= htmlspecialchars($socio['municipio'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                <input type="text" name="estado_domicilio" value="<?= htmlspecialchars($socio['estado_domicilio'] ?? $socio['estado'] ?? 'Querétaro') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Código Postal</label>
                <input type="text" name="codigo_postal" value="<?= htmlspecialchars($socio['codigo_postal'] ?? '') ?>" maxlength="5"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
        </div>
    </div>

    <!-- Información Laboral -->
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-briefcase text-purple-500 mr-2"></i> Información Laboral
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Unidad de Trabajo</label>
                <select name="unidad_trabajo_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Seleccionar...</option>
                    <?php foreach ($unidades as $unidad): ?>
                    <option value="<?= $unidad['id'] ?>" <?= ($socio['unidad_trabajo_id'] ?? '') == $unidad['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($unidad['nombre']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Puesto</label>
                <input type="text" name="puesto" value="<?= htmlspecialchars($socio['puesto'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Número de Empleado</label>
                <input type="text" name="numero_empleado" value="<?= htmlspecialchars($socio['numero_empleado'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de Ingreso</label>
                <input type="date" name="fecha_ingreso_trabajo" value="<?= htmlspecialchars($socio['fecha_ingreso_trabajo'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Salario Mensual</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">$</span>
                    <input type="number" name="salario_mensual" value="<?= htmlspecialchars($socio['salario_mensual'] ?? '') ?>"
                           step="0.01" min="0"
                           class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nivel Educativo</label>
                <select name="nivel_educativo" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Seleccionar...</option>
                    <option value="primaria"     <?= ($socio['nivel_educativo'] ?? '') === 'primaria'     ? 'selected' : '' ?>>Primaria</option>
                    <option value="secundaria"   <?= ($socio['nivel_educativo'] ?? '') === 'secundaria'   ? 'selected' : '' ?>>Secundaria</option>
                    <option value="preparatoria" <?= ($socio['nivel_educativo'] ?? '') === 'preparatoria' ? 'selected' : '' ?>>Preparatoria</option>
                    <option value="tecnico"      <?= ($socio['nivel_educativo'] ?? '') === 'tecnico'      ? 'selected' : '' ?>>Técnico</option>
                    <option value="licenciatura" <?= ($socio['nivel_educativo'] ?? '') === 'licenciatura' ? 'selected' : '' ?>>Licenciatura</option>
                    <option value="maestria"     <?= ($socio['nivel_educativo'] ?? '') === 'maestria'     ? 'selected' : '' ?>>Maestría</option>
                    <option value="doctorado"    <?= ($socio['nivel_educativo'] ?? '') === 'doctorado'    ? 'selected' : '' ?>>Doctorado</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Beneficiario -->
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-users text-orange-500 mr-2"></i> Beneficiario
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre del Beneficiario</label>
                <input type="text" name="beneficiario_nombre" value="<?= htmlspecialchars($socio['beneficiario_nombre'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Parentesco</label>
                <input type="text" name="beneficiario_parentesco" value="<?= htmlspecialchars($socio['beneficiario_parentesco'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono del Beneficiario</label>
                <input type="tel" name="beneficiario_telefono" value="<?= htmlspecialchars($socio['beneficiario_telefono'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
        </div>
    </div>

    <!-- Identificación Oficial -->
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-id-card text-teal-500 mr-2"></i> Identificación Oficial
        </h3>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Adjuntar Identificación</label>
            <input type="file" name="identificacion_oficial" accept="image/*"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                   onchange="previewIdImage(this)">
            <p class="text-xs text-gray-500 mt-1">Formatos: JPG, PNG, JPEG. Máx 5 MB</p>

            <div id="idPreviewContainer" class="mt-4 hidden">
                <p class="text-sm font-medium text-gray-700 mb-2">Vista previa:</p>
                <img id="idPreview" src="" alt="Vista previa"
                     class="max-w-xs max-h-48 rounded-lg border border-gray-300">
            </div>

            <?php if (!empty($socio['identificacion_oficial'])): ?>
            <div class="mt-4">
                <p class="text-sm font-medium text-gray-700 mb-2">Identificación actual:</p>
                <img src="<?= BASE_URL ?>/uploads/identificaciones/<?= htmlspecialchars($socio['identificacion_oficial']) ?>"
                     alt="Identificación" class="max-w-xs max-h-48 rounded-lg border border-gray-300">
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Observaciones -->
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-sticky-note text-gray-500 mr-2"></i> Observaciones
        </h3>
        <textarea name="observaciones" rows="3"
                  placeholder="Observaciones adicionales (opcional)"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 resize-none"><?= htmlspecialchars($socio['observaciones'] ?? '') ?></textarea>
    </div>

    <!-- Submit -->
    <div class="p-6 flex justify-end">
        <button type="submit"
                class="px-8 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold flex items-center gap-2">
            <i class="fas fa-check-circle"></i> Completar mi Perfil
        </button>
    </div>
</form>

<script>
document.getElementById('estado_civil_cp').addEventListener('change', function () {
    document.getElementById('bienes_separados_container_cp').style.display =
        this.value === 'casado' ? 'block' : 'none';
});

function previewIdImage(input) {
    const container = document.getElementById('idPreviewContainer');
    const preview   = document.getElementById('idPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src   = e.target.result;
            container.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        container.classList.add('hidden');
    }
}
</script>
