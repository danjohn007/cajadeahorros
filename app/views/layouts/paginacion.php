<?php
/**
 * Paginación de listados. Recibe $pag (de Controller::paginar), $ruta y $filtros.
 */
if ($pag['total'] === 0) return;
$enlace = function ($n) use ($ruta, $filtros) {
    return htmlspecialchars(BASE_URL . '/' . $ruta . '?' . http_build_query(array_filter($filtros, 'strlen') + ['page' => $n]));
};
$desde = $pag['offset'] + 1;
$hasta = min($pag['total'], $pag['offset'] + $pag['porPagina']);
?>
<nav class="px-4 py-3 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-between gap-3" aria-label="Paginación">
    <p class="text-sm text-gray-600">Mostrando <?= $desde ?> a <?= $hasta ?> de <?= $pag['total'] ?></p>
    <?php if ($pag['paginas'] > 1): ?>
    <div class="flex gap-2">
        <?php if ($pag['page'] > 1): ?>
        <a href="<?= $enlace($pag['page'] - 1) ?>" class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50" aria-label="Página anterior"><i class="fas fa-chevron-left"></i></a>
        <?php endif; ?>
        <?php for ($i = max(1, $pag['page'] - 2); $i <= min($pag['paginas'], $pag['page'] + 2); $i++): ?>
        <a href="<?= $enlace($i) ?>" <?= $i === $pag['page'] ? 'aria-current="page"' : '' ?>
           class="px-3 py-2 border rounded-lg <?= $i === $pag['page'] ? 'bg-primary-800 text-white border-primary-800' : 'border-gray-300 hover:bg-gray-50' ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($pag['page'] < $pag['paginas']): ?>
        <a href="<?= $enlace($pag['page'] + 1) ?>" class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50" aria-label="Página siguiente"><i class="fas fa-chevron-right"></i></a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</nav>
