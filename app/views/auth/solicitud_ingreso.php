<?php
$systemColors = getSystemColors();
$siteName = getSiteName();
$logoUrl = getLogo();
$colorPrimario = $systemColors['color_primario'];
$colorSecundario = $systemColors['color_secundario'];
$textoCopyright = getConfig('texto_copyright', '© ' . date('Y') . ' ' . APP_NAME . '. Todos los derechos reservados.');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud de Ingreso - <?= htmlspecialchars($siteName) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .login-gradient {
            background: linear-gradient(135deg, <?= htmlspecialchars($colorPrimario) ?> 0%, <?= htmlspecialchars($colorSecundario) ?> 100%);
        }
        .btn-primary {
            background-color: <?= htmlspecialchars($colorSecundario) ?>;
        }
        .btn-primary:hover {
            background-color: <?= htmlspecialchars($colorPrimario) ?>;
        }
    </style>
    <script src="<?= BASE_URL ?>/public/js/password.js?v=<?= filemtime(ROOT_PATH . '/public/js/password.js') ?>" defer></script>
</head>
<body>
<div class="min-h-screen flex items-center justify-center login-gradient py-8">
    <div class="max-w-2xl w-full mx-4">
        <div class="text-center mb-6">
            <?php if ($logoUrl): ?>
                <img src="<?= htmlspecialchars($logoUrl) ?>" alt="<?= htmlspecialchars($siteName) ?>" class="h-16 w-auto mx-auto mb-4">
            <?php else: ?>
                <i class="fas fa-file-signature text-5xl text-white mb-4"></i>
            <?php endif; ?>
            <h1 class="text-2xl font-bold text-white"><?= htmlspecialchars($siteName) ?></h1>
            <p class="text-blue-200 mt-1"><?= htmlspecialchars($tipo['nombre'] ?? 'Solicitud de Ingreso al Sistema') ?></p>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 text-center">Formulario de Solicitud</h2>

            <?php if (!empty($tipo['descripcion'])): ?>
            <p class="text-sm text-gray-600 text-center mb-4"><?= htmlspecialchars($tipo['descripcion']) ?></p>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
            <div class="mb-4 p-4 bg-green-100 border border-green-200 text-green-700 rounded-lg">
                <i class="fas fa-check-circle mr-2"></i><?= htmlspecialchars($success) ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
            <div class="mb-4 p-4 bg-red-100 border border-red-200 text-red-700 rounded-lg">
                <ul class="list-disc list-inside text-sm">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <?php if (!empty($campos)): ?>
            <form method="POST" action="<?= BASE_URL ?>/auth/solicitud-ingreso" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                <?php foreach ($campos as $campo): ?>
                    <?php
                        $key = 'campo_' . $campo['id'];
                        $valor = $data[$key] ?? '';
                        $requerido = (int)$campo['es_requerido'] === 1;
                        $tiposInputPermitidos = ['text', 'email', 'tel', 'date'];
                        $tipoCampoSeguro = in_array($campo['campo_tipo'], $tiposInputPermitidos) ? $campo['campo_tipo'] : 'text';
                        $opciones = [];
                        if (in_array($campo['campo_tipo'], ['select', 'radio'])) {
                            $opciones = json_decode($campo['campo_opciones'] ?? '[]', true);
                            if (!is_array($opciones)) $opciones = [];
                        }
                    ?>

                    <?php if ($campo['campo_tipo'] === 'titulo'): ?>
                        <div class="pt-4 mt-4 border-t border-gray-200">
                            <h3 class="text-lg font-semibold text-purple-700"><?= htmlspecialchars($campo['campo_etiqueta']) ?></h3>
                        </div>
                        <?php continue; ?>
                    <?php endif; ?>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <?= htmlspecialchars($campo['campo_etiqueta']) ?>
                            <?php if ($requerido): ?><span class="text-red-500">*</span><?php endif; ?>
                        </label>

                        <?php if (in_array($campo['campo_tipo'], ['text', 'email', 'tel', 'date'])): ?>
                            <input type="<?= $tipoCampoSeguro ?>"
                                   name="<?= $key ?>"
                                   value="<?= htmlspecialchars($valor) ?>"
                                   <?= $requerido ? 'required' : '' ?>
                                   placeholder="<?= htmlspecialchars($campo['campo_placeholder'] ?? '') ?>"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <?php elseif ($campo['campo_tipo'] === 'number'): ?>
                            <input type="number"
                                   name="<?= $key ?>"
                                   value="<?= htmlspecialchars($valor) ?>"
                                   <?= $requerido ? 'required' : '' ?>
                                   step="any"
                                   placeholder="<?= htmlspecialchars($campo['campo_placeholder'] ?? '') ?>"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <?php elseif ($campo['campo_tipo'] === 'textarea'): ?>
                            <textarea name="<?= $key ?>"
                                      rows="3"
                                      <?= $requerido ? 'required' : '' ?>
                                      placeholder="<?= htmlspecialchars($campo['campo_placeholder'] ?? '') ?>"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"><?= htmlspecialchars($valor) ?></textarea>
                        <?php elseif ($campo['campo_tipo'] === 'select'): ?>
                            <select name="<?= $key ?>" <?= $requerido ? 'required' : '' ?> class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                                <option value="">Seleccionar...</option>
                                <?php foreach ($opciones as $op): ?>
                                    <option value="<?= htmlspecialchars($op) ?>" <?= $valor === $op ? 'selected' : '' ?>><?= htmlspecialchars($op) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php elseif ($campo['campo_tipo'] === 'radio'): ?>
                            <div class="space-y-2">
                                <?php foreach ($opciones as $idx => $op): ?>
                                    <label class="inline-flex items-center mr-4">
                                        <input type="radio"
                                               name="<?= $key ?>"
                                               value="<?= htmlspecialchars($op) ?>"
                                               <?= $valor === $op ? 'checked' : '' ?>
                                               <?= $requerido ? 'required' : '' ?>
                                               class="mr-2 text-purple-600">
                                        <?= htmlspecialchars($op) ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php elseif ($campo['campo_tipo'] === 'checkbox'): ?>
                            <label class="inline-flex items-center">
                                <input type="checkbox"
                                       name="<?= $key ?>"
                                       value="1"
                                       <?= $valor === '1' ? 'checked' : '' ?>
                                       <?= $requerido ? 'required' : '' ?>
                                       class="mr-2 text-purple-600 rounded">
                                <span class="text-sm text-gray-700"><?= htmlspecialchars($campo['campo_placeholder'] ?: 'Sí, acepto') ?></span>
                            </label>
                        <?php else: ?>
                            <input type="text"
                                   name="<?= $key ?>"
                                   value="<?= htmlspecialchars($valor) ?>"
                                   <?= $requerido ? 'required' : '' ?>
                                   placeholder="<?= htmlspecialchars($campo['campo_placeholder'] ?? '') ?>"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <button type="submit" class="w-full py-3 px-4 btn-primary text-white font-semibold rounded-lg">
                    <i class="fas fa-paper-plane mr-2"></i> Enviar Solicitud
                </button>
            </form>
            <?php else: ?>
            <div class="p-4 bg-yellow-50 border border-yellow-200 text-yellow-700 rounded-lg text-sm">
                El formulario aún no tiene campos configurados.
            </div>
            <?php endif; ?>

            <div class="mt-4 text-center">
                <a href="<?= BASE_URL ?>/auth/login" class="text-blue-600 hover:text-blue-800 font-medium">
                    <i class="fas fa-arrow-left mr-1"></i> Regresar a Iniciar Sesión
                </a>
            </div>
        </div>

        <div class="text-center mt-4 text-blue-200 text-sm">
            <p><?= htmlspecialchars($textoCopyright) ?></p>
        </div>
    </div>
</div>
</body>
</html>
