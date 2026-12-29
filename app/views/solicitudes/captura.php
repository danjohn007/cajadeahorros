<?php
/**
 * Captura de datos del solicitante.
 * Los campos se definen en SolicitudesController::camposCaptura().
 */
$clase = 'w-full border rounded px-3 py-2';
?>
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Captura de Datos del Solicitante</h1>
            <p class="text-gray-600">
                <?= htmlspecialchars(trim(($socio['nombre'] ?? '') . ' ' . ($socio['apellido_paterno'] ?? '') . ' ' . ($socio['apellido_materno'] ?? ''))) ?>
                · Socio <?= htmlspecialchars($socio['numero_socio'] ?? '') ?>
                · Solicitud <?= htmlspecialchars($solicitud['numero_credito'] ?? $solicitud['id']) ?>
            </p>
        </div>
        <a href="<?= BASE_URL ?>/solicitudes" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
            <i class="fas fa-arrow-left mr-2"></i>Volver
        </a>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="bg-red-50 text-red-800 rounded-lg p-4 mb-6">
        <?php foreach ($errors as $error): ?>
        <p><i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/solicitudes/captura/<?= $solicitud['id'] ?>">
        <?= csrf_field() ?>

        <?php foreach ($secciones as $titulo => $campos): ?>
        <div class="bg-white rounded-lg shadow mb-6">
            <h2 class="text-lg font-semibold p-6 border-b"><?= htmlspecialchars($titulo) ?></h2>
            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <?php foreach ($campos as $nombre => $campo):
                    $valor = (string)($valores[$nombre] ?? '');
                    $tipo = $campo[1];
                ?>
                <div class="<?= $tipo === 'textarea' ? 'md:col-span-3' : '' ?>">
                    <label for="<?= $nombre ?>" class="block text-sm font-medium text-gray-700 mb-2"><?= htmlspecialchars($campo[0]) ?></label>
                    <?php if ($tipo === 'select'):
                        $opciones = $campo[2];
                        // Un valor guardado que no está en la lista se conserva como opción
                        if ($valor !== '' && !isset($opciones[$valor])) $opciones[$valor] = $valor;
                    ?>
                    <select id="<?= $nombre ?>" name="<?= $nombre ?>" class="<?= $clase ?>">
                        <option value="">Sin capturar</option>
                        <?php foreach ($opciones as $clave => $texto): ?>
                        <option value="<?= htmlspecialchars($clave) ?>" <?= $valor === (string)$clave ? 'selected' : '' ?>><?= htmlspecialchars($texto) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php elseif ($tipo === 'textarea'): ?>
                    <textarea id="<?= $nombre ?>" name="<?= $nombre ?>" rows="2" class="<?= $clase ?>"><?= htmlspecialchars($valor) ?></textarea>
                    <?php else: ?>
                    <input type="<?= $tipo ?>" id="<?= $nombre ?>" name="<?= $nombre ?>" value="<?= htmlspecialchars($valor) ?>"
                           <?= $tipo === 'number' ? 'step="0.01" min="0"' : '' ?> class="<?= $clase ?>">
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>

        <div class="bg-white rounded-lg shadow mb-6 p-6">
            <label for="observaciones" class="block text-sm font-medium text-gray-700 mb-2">Observaciones de la solicitud</label>
            <textarea id="observaciones" name="observaciones" rows="3" class="<?= $clase ?>"><?= htmlspecialchars($observaciones) ?></textarea>
        </div>

        <div class="flex justify-between items-center">
            <a href="<?= BASE_URL ?>/solicitudes" class="text-gray-600 hover:text-gray-800">Cancelar</a>
            <button type="submit" class="bg-primary-800 hover:bg-primary-700 text-white px-6 py-2 rounded">
                <i class="fas fa-save mr-2"></i>Guardar captura
            </button>
        </div>
    </form>
</div>
