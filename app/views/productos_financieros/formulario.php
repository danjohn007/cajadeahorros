<?php
/**
 * Formulario de alta y edición de productos financieros
 * Las tasas y la comisión se capturan en % y se guardan como fracción.
 */
$esEdicion = !empty($producto['id']);
$valor = function ($campo, $defecto = '') use ($producto) {
    return htmlspecialchars((string)($producto[$campo] ?? $defecto));
};
$porcentaje = function ($campo) use ($producto) {
    return isset($producto[$campo]) && $producto[$campo] !== '' ? round($producto[$campo] * 100, 2) : '';
};
$tipos = ['credito' => 'Crédito', 'ahorro' => 'Ahorro', 'inversion' => 'Inversión'];
$tipoActual = $producto['tipo'] ?? 'credito';
if (!isset($tipos[$tipoActual])) {
    $tipos[$tipoActual] = ucfirst($tipoActual);
}
$campo = 'w-full border rounded px-3 py-2';
$etiqueta = 'block text-sm font-medium text-gray-700 mb-2';
?>
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800"><?= $esEdicion ? 'Editar Producto' : 'Nuevo Producto' ?></h1>
        <a href="<?= BASE_URL ?>/productos-financieros" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
            <i class="fas fa-arrow-left mr-2"></i>Regresar
        </a>
    </div>

    <?php if (!empty($error)): ?>
    <div class="bg-red-100 text-red-800 rounded p-4 mb-6" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/productos-financieros/<?= $esEdicion ? 'editar/' . (int)$producto['id'] : 'nuevo' ?>" class="bg-white rounded-lg shadow p-6 space-y-6">
        <?= csrf_field() ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="nombre" class="<?= $etiqueta ?>">Nombre</label>
                <input type="text" id="nombre" name="nombre" maxlength="200" value="<?= $valor('nombre') ?>" class="<?= $campo ?>" required>
            </div>
            <div>
                <label for="empresa_id" class="<?= $etiqueta ?>">Empresa</label>
                <select id="empresa_id" name="empresa_id" class="<?= $campo ?>" required>
                    <option value="">Seleccione...</option>
                    <?php foreach ($empresas as $empresa): ?>
                    <option value="<?= $empresa['id'] ?>" <?= ($producto['empresa_id'] ?? '') == $empresa['id'] ? 'selected' : '' ?>><?= htmlspecialchars($empresa['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="tipo" class="<?= $etiqueta ?>">Tipo</label>
                <select id="tipo" name="tipo" class="<?= $campo ?>" required>
                    <?php foreach ($tipos as $clave => $texto): ?>
                    <option value="<?= htmlspecialchars($clave) ?>" <?= $clave === $tipoActual ? 'selected' : '' ?>><?= htmlspecialchars($texto) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label for="descripcion" class="<?= $etiqueta ?>">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="3" class="<?= $campo ?>"><?= $valor('descripcion') ?></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="tasa_interes_min" class="<?= $etiqueta ?>">Tasa mínima (%)</label>
                <input type="number" id="tasa_interes_min" name="tasa_interes_min" step="0.01" min="0" max="999.99" value="<?= $porcentaje('tasa_interes_min') ?>" class="<?= $campo ?>" required>
            </div>
            <div>
                <label for="tasa_interes_max" class="<?= $etiqueta ?>">Tasa máxima (%)</label>
                <input type="number" id="tasa_interes_max" name="tasa_interes_max" step="0.01" min="0" max="999.99" value="<?= $porcentaje('tasa_interes_max') ?>" class="<?= $campo ?>" required>
            </div>
            <div>
                <label for="comision_apertura" class="<?= $etiqueta ?>">Comisión por apertura (%)</label>
                <input type="number" id="comision_apertura" name="comision_apertura" step="0.01" min="0" max="999.99" value="<?= $porcentaje('comision_apertura') ?>" class="<?= $campo ?>">
            </div>
            <div>
                <label for="plazo_min_meses" class="<?= $etiqueta ?>">Plazo mínimo (meses)</label>
                <input type="number" id="plazo_min_meses" name="plazo_min_meses" min="0" value="<?= $valor('plazo_min_meses', 1) ?>" class="<?= $campo ?>" required>
            </div>
            <div>
                <label for="plazo_max_meses" class="<?= $etiqueta ?>">Plazo máximo (meses)</label>
                <input type="number" id="plazo_max_meses" name="plazo_max_meses" min="0" value="<?= $valor('plazo_max_meses', 12) ?>" class="<?= $campo ?>" required>
            </div>
            <div class="hidden md:block"></div>
            <div>
                <label for="monto_min" class="<?= $etiqueta ?>">Monto mínimo ($)</label>
                <input type="number" id="monto_min" name="monto_min" step="0.01" min="0" value="<?= $valor('monto_min') ?>" class="<?= $campo ?>" required>
            </div>
            <div>
                <label for="monto_max" class="<?= $etiqueta ?>">Monto máximo ($)</label>
                <input type="number" id="monto_max" name="monto_max" step="0.01" min="0" value="<?= $valor('monto_max') ?>" class="<?= $campo ?>" required>
            </div>
            <div>
                <label for="monto_requiere_aval" class="<?= $etiqueta ?>">Requiere aval a partir de ($)</label>
                <input type="number" id="monto_requiere_aval" name="monto_requiere_aval" step="0.01" min="0" value="<?= $valor('monto_requiere_aval') ?>" class="<?= $campo ?>">
            </div>
        </div>

        <div class="flex flex-wrap gap-6">
            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="requiere_aval" value="1" <?= !empty($producto['requiere_aval']) ? 'checked' : '' ?>> Requiere aval
            </label>
            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="activo" value="1" <?= ($producto['activo'] ?? 1) ? 'checked' : '' ?>> Producto activo
            </label>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-primary-800 hover:bg-primary-700 text-white px-6 py-2 rounded">
                <i class="fas fa-save mr-2"></i><?= $esEdicion ? 'Guardar Cambios' : 'Crear Producto' ?>
            </button>
        </div>
    </form>
</div>
