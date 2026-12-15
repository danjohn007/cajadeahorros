<?php
/**
 * Panel de analítica. Variables: $resultados (clave => datos), $generadoEn, $nombres, $error
 *
 * Los datos los calcula analytics/ejecutar.php (SQL y PHP, por cron) y se publican en analytics_resultados.
 * Aquí se entregan al navegador los "cubos" (detalle por mes x tipo de crédito x unidad de trabajo) y el
 * propio navegador filtra y vuelve a dibujar las gráficas: no hay consultas al cambiar un filtro.
 */
require_once __DIR__ . '/_modelo.php';

$r = fn($clave) => $resultados[$clave] ?? [];
$hayDatos = !empty($resultados);
$cubosNecesarios = ['cubo_cartera', 'cubo_colocacion', 'cubo_cobranza', 'cubo_ahorro', 'cubo_ahorro_cuentas', 'cubo_cuotas_futuras', 'cubo_puntualidad'];
$faltanCubos = array_filter($cubosNecesarios, fn($k) => !isset($resultados[$k]));

$datosJs = [
    'hoy' => date('Y-m'),
    'cartera' => $r('cubo_cartera'),
    'colocacion' => $r('cubo_colocacion'),
    'cobranza' => $r('cubo_cobranza'),
    'ahorro' => $r('cubo_ahorro'),
    'cuentas' => $r('cubo_ahorro_cuentas'),
    'riesgo' => $r('mora_top_riesgo'),
    'futuras' => $r('cubo_cuotas_futuras'),
    'puntualidad' => $r('cubo_puntualidad'),
    'prediccion' => $r('modelo_prediccion_morosidad')['socios_en_riesgo'] ?? [],
    'factores' => $r('modelo_prediccion_morosidad')['factores_riesgo'] ?? (object)[],
    'segmentos' => $r('modelo_segmentacion_socios')['clusters'] ?? [],
    'nombres' => (object)$nombres,
];
?>
<style>
    .vz-card { background: #fff; border: 1px solid #e7e7e7; border-radius: 12px; }
    .vz-seg { display: inline-flex; background: #f1f1f1; border-radius: 8px; padding: 2px; }
    .vz-seg button { padding: 4px 12px; font-size: 13px; border-radius: 6px; color: #666; }
    .vz-seg button:hover { color: #191919; }
    .vz-seg button[aria-pressed="true"] { background: #fff; color: #191919; font-weight: 500; box-shadow: 0 0 0 1px #e7e7e7; }
    .vz-sel { font-size: 13px; padding: 5px 28px 5px 10px; border: 1px solid #d4d4d4; border-radius: 8px; background-color: #fff; max-width: 220px; }
    .vz-sel.vz-activo { border-color: #257de0; box-shadow: 0 0 0 1px #257de0; }
    .vz-tab { padding: 10px 4px; margin-right: 24px; font-size: 14px; color: #666; border-bottom: 2px solid transparent; }
    .vz-tab:hover { color: #191919; }
    .vz-tab[aria-selected="true"] { color: #191919; font-weight: 500; border-bottom-color: #257de0; }
    .vz-num { font-variant-numeric: tabular-nums; }
    .vz-vacio { display: flex; align-items: center; justify-content: center; min-height: 160px; text-align: center; font-size: 13px; color: #666; padding: 0 24px; }
    .vz-vacio.hidden { display: none; }
    .vz-det summary { cursor: pointer; font-size: 13px; color: #666; list-style: none; padding: 8px 0 0; }
    .vz-det summary:hover { color: #191919; }
    .vz-det summary::before { content: "▸ "; }
    .vz-det[open] summary::before { content: "▾ "; }
    .vz-tabla { width: 100%; font-size: 13px; margin-top: 8px; }
    .vz-tabla th { text-align: right; font-weight: 500; color: #666; padding: 6px 10px; border-bottom: 1px solid #e7e7e7; }
    .vz-tabla td { text-align: right; padding: 6px 10px; border-bottom: 1px solid #f1f1f1; font-variant-numeric: tabular-nums; }
    .vz-tabla th:first-child, .vz-tabla td:first-child { text-align: left; }
    .apexcharts-tooltip { background: transparent !important; border: 0 !important; box-shadow: none !important; }
    .vz-tip { background: #fff; border: 1px solid #e0e0e0; border-radius: 8px; padding: 8px 10px; box-shadow: 0 4px 12px rgba(0,0,0,.08); font-size: 12px; min-width: 150px; }
    .vz-tip-t { color: #666; margin-bottom: 4px; }
    .vz-tip-r { display: flex; align-items: center; gap: 8px; padding: 1px 0; }
    .vz-tip-k { width: 10px; height: 3px; border-radius: 2px; flex: none; }
    .vz-tip-v { font-weight: 600; color: #191919; font-variant-numeric: tabular-nums; }
    .vz-tip-n { color: #666; }
</style>

<div class="mb-5 flex flex-wrap items-end justify-between gap-3">
    <div>
        <h2 class="text-2xl font-semibold text-gray-900">Panel de analítica</h2>
        <p class="text-sm text-gray-500">
            Datos reales de la base de datos<?php if ($generadoEn): ?> · actualizado el <?= an_e(date('d/m/Y H:i', strtotime($generadoEn))) ?><?php endif; ?>
        </p>
    </div>
    <a href="<?= BASE_URL ?>/analisis" class="text-sm text-blue-600 hover:underline"><i class="fas fa-arrow-left mr-1"></i>Módulo de análisis</a>
</div>

<?php if ($error): ?>
<div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg"><?= an_e($error) ?></div>
<?php elseif (!$hayDatos): ?>
<div class="vz-card p-6">
    <p class="font-medium text-gray-900">Todavía no hay resultados publicados.</p>
    <p class="text-sm text-gray-600 mt-1">Ejecuta en el servidor (o programa en el cron de cPanel):</p>
    <pre class="mt-3 p-3 bg-gray-50 border border-gray-200 rounded text-sm overflow-x-auto">php analytics/ejecutar.php</pre>
    <p class="text-sm text-gray-500 mt-3">Más detalles en <code>analytics/README.md</code>.</p>
</div>
<?php elseif ($faltanCubos): ?>
<div class="vz-card p-6">
    <p class="font-medium text-gray-900">Faltan los datos detallados que usa el panel nuevo.</p>
    <p class="text-sm text-gray-600 mt-1">Con ellos las gráficas se pueden filtrar por periodo, tipo de crédito y unidad de trabajo. Genéralos con:</p>
    <pre class="mt-3 p-3 bg-gray-50 border border-gray-200 rounded text-sm overflow-x-auto">php analytics/ejecutar.php cubos</pre>
    <p class="text-sm text-gray-500 mt-3">Si ya tienes el cron programado, se generarán solos en la siguiente corrida.</p>
</div>
<?php else: ?>

<!-- Filtros: una sola fila que acota todo lo que hay debajo -->
<div id="vz-filtros" class="vz-card px-4 py-3 mb-5 flex flex-wrap items-center gap-x-5 gap-y-2 sticky z-10" style="top:78px">
    <div class="flex items-center gap-2">
        <span class="text-xs text-gray-500">Periodo</span>
        <div class="vz-seg" id="vz-periodo" role="group" aria-label="Periodo">
            <button type="button" data-p="3" aria-pressed="false">3 meses</button>
            <button type="button" data-p="6" aria-pressed="false">6 meses</button>
            <button type="button" data-p="12" aria-pressed="true">12 meses</button>
            <button type="button" data-p="0" aria-pressed="false">Todo</button>
        </div>
    </div>
    <div class="flex items-center gap-2">
        <label for="vz-tipo" class="text-xs text-gray-500">Tipo de crédito</label>
        <select id="vz-tipo" class="vz-sel"></select>
    </div>
    <div class="flex items-center gap-2">
        <label for="vz-unidad" class="text-xs text-gray-500">Unidad de trabajo</label>
        <select id="vz-unidad" class="vz-sel"></select>
    </div>
    <button type="button" id="vz-limpiar" class="hidden text-sm text-blue-600 hover:underline">Limpiar filtros</button>
    <p class="ml-auto text-xs text-gray-400 hidden lg:block">Haz clic en una barra o sector para filtrar</p>
</div>

<!-- Indicadores -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
    <div class="vz-card p-5">
        <p class="text-xs text-gray-500">Cartera vigente</p>
        <p id="k1-v" class="text-3xl font-semibold text-gray-900 tracking-tight mt-1">—</p>
        <p id="k1-s" class="text-xs text-gray-500 mt-2"></p>
    </div>
    <div class="vz-card p-5">
        <p class="text-xs text-gray-500">Morosidad</p>
        <div class="flex items-center gap-3 mt-1">
            <p id="k2-v" class="text-3xl font-semibold text-gray-900 tracking-tight">—</p>
            <span id="k2-p" class="px-2 py-0.5 rounded-full text-xs font-medium"></span>
        </div>
        <p id="k2-s" class="text-xs text-gray-500 mt-2"></p>
    </div>
    <div class="vz-card p-5">
        <div class="flex justify-between gap-2">
            <div class="min-w-0">
                <p class="text-xs text-gray-500">Colocación del periodo</p>
                <p id="k3-v" class="text-3xl font-semibold text-gray-900 tracking-tight mt-1">—</p>
            </div>
            <div class="w-24 flex-none"><div id="sp3"></div></div>
        </div>
        <p id="k3-s" class="text-xs text-gray-500 mt-2"></p>
    </div>
    <div class="vz-card p-5">
        <div class="flex justify-between gap-2">
            <div class="min-w-0">
                <p class="text-xs text-gray-500">Cobranza del periodo</p>
                <p id="k4-v" class="text-3xl font-semibold text-gray-900 tracking-tight mt-1">—</p>
            </div>
            <div class="w-24 flex-none"><div id="sp4"></div></div>
        </div>
        <p id="k4-s" class="text-xs text-gray-500 mt-2"></p>
    </div>
</div>

<!-- Lo más importante (se recalcula con los filtros) -->
<div id="vz-insights" class="vz-card px-5 py-4 mb-5 hidden">
    <p class="text-xs font-medium text-gray-500 mb-2">Lo más importante</p>
    <div id="vz-insights-l" class="grid grid-cols-1 lg:grid-cols-3 gap-4 text-sm text-gray-700"></div>
</div>

<!-- Secciones -->
<div class="border-b border-gray-200 mb-5 flex flex-wrap" role="tablist">
    <button type="button" class="vz-tab" role="tab" data-tab="resumen" aria-selected="true">Resumen</button>
    <button type="button" class="vz-tab" role="tab" data-tab="cartera" aria-selected="false">Cartera y mora</button>
    <button type="button" class="vz-tab" role="tab" data-tab="ahorro" aria-selected="false">Ahorro y socios</button>
    <button type="button" class="vz-tab" role="tab" data-tab="proyeccion" aria-selected="false">Proyección</button>
    <button type="button" class="vz-tab" role="tab" data-tab="diagnostico" aria-selected="false">Diagnóstico</button>
</div>

<!-- ===== RESUMEN ===== -->
<div data-panel="resumen" class="space-y-5">
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">
        <div class="vz-card p-5 xl:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                <div>
                    <h3 id="main-t" class="font-semibold text-gray-900"></h3>
                    <p id="main-s" class="text-xs text-gray-500 mt-0.5"></p>
                </div>
                <div class="vz-seg" id="vz-metrica" role="group" aria-label="Métrica">
                    <button type="button" data-m="colocacion" aria-pressed="true">Colocación</button>
                    <button type="button" data-m="cobranza" aria-pressed="false">Cobranza</button>
                    <button type="button" data-m="ahorro" aria-pressed="false">Ahorro</button>
                </div>
            </div>
            <div id="chMain" role="img" aria-label="Evolución mensual"></div>
            <div id="chMain-vacio" class="vz-vacio hidden"></div>
            <details class="vz-det"><summary>Ver tabla</summary><div id="tb-main" class="overflow-x-auto"></div></details>
        </div>
        <div class="flex flex-col gap-5">
            <div class="vz-card p-5">
                <h3 class="font-semibold text-gray-900">Morosidad por tipo de crédito</h3>
                <p class="text-xs text-gray-500 mt-0.5 mb-2">Saldo vencido sobre cartera vigente</p>
                <div id="chMoraTipo" role="img" aria-label="Morosidad por tipo de crédito"></div>
                <div id="chMoraTipo-vacio" class="vz-vacio hidden">No hay cartera vigente con estos filtros.</div>
            </div>
            <div class="vz-card p-5 flex-1">
                <h3 class="font-semibold text-gray-900">Antigüedad del saldo vencido</h3>
                <p class="text-xs text-gray-500 mt-0.5 mb-2">Días transcurridos desde el vencimiento</p>
                <div id="chRangos" role="img" aria-label="Antigüedad del saldo vencido"></div>
                <div id="chRangos-vacio" class="vz-vacio hidden">No hay saldo vencido con estos filtros.</div>
            </div>
        </div>
    </div>
    <div class="vz-card p-5">
        <div class="flex items-baseline justify-between mb-2">
            <h3 class="font-semibold text-gray-900">Créditos a vigilar</h3>
            <button type="button" data-ir="cartera" class="text-xs text-blue-600 hover:underline">Ver más</button>
        </div>
        <div id="ls-corta"></div>
    </div>
</div>

<!-- ===== CARTERA Y MORA ===== -->
<div data-panel="cartera" class="space-y-5 hidden">
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">
        <div class="vz-card p-5">
            <h3 class="font-semibold text-gray-900">Cartera por tipo de crédito</h3>
            <p class="text-xs text-gray-500 mt-0.5 mb-2">Saldo vigente</p>
            <div id="chCarteraTipo" role="img" aria-label="Cartera por tipo de crédito"></div>
            <div id="chCarteraTipo-vacio" class="vz-vacio hidden">No hay cartera vigente con estos filtros.</div>
            <details class="vz-det"><summary>Ver tabla</summary><div id="tb-tipo" class="overflow-x-auto"></div></details>
        </div>
        <div class="vz-card p-5">
            <h3 class="font-semibold text-gray-900">Morosidad por unidad de trabajo</h3>
            <p class="text-xs text-gray-500 mt-0.5 mb-3">Saldo vencido sobre cartera vigente</p>
            <div id="chMoraUnidad" role="img" aria-label="Morosidad por unidad de trabajo"></div>
            <div id="chMoraUnidad-vacio" class="vz-vacio hidden">No hay cartera vigente con estos filtros.</div>
            <details class="vz-det"><summary>Ver tabla</summary><div id="tb-unidad" class="overflow-x-auto"></div></details>
        </div>
        <div class="vz-card p-5">
            <h3 class="font-semibold text-gray-900">Cartera por plazo</h3>
            <p class="text-xs text-gray-500 mt-0.5 mb-3">Saldo vigente según el plazo del crédito</p>
            <div id="chPlazo" role="img" aria-label="Cartera por plazo"></div>
            <div id="chPlazo-vacio" class="vz-vacio hidden">No hay cartera vigente con estos filtros.</div>
        </div>
    </div>
    <div class="vz-card p-5">
        <h3 class="font-semibold text-gray-900">Créditos de mayor riesgo</h3>
        <p class="text-xs text-gray-500 mt-0.5 mb-3">Puntaje de 0 a 100: 50 por días de mora, 30 por peso del saldo vencido y 20 por carga cuota/salario.</p>
        <div id="ls-larga"></div>
    </div>
</div>

<!-- ===== AHORRO Y SOCIOS ===== -->
<div data-panel="ahorro" class="space-y-5 hidden">
    <p id="ah-nota" class="hidden text-xs text-gray-500">El filtro de tipo de crédito no aplica al ahorro.</p>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="vz-card p-5">
            <p class="text-xs text-gray-500">Ahorro total</p>
            <p id="a1-v" class="text-2xl font-semibold text-gray-900 tracking-tight mt-1">—</p>
            <p id="a1-s" class="text-xs text-gray-500 mt-1"></p>
        </div>
        <div class="vz-card p-5">
            <p class="text-xs text-gray-500">Flujo neto del periodo</p>
            <p id="a2-v" class="text-2xl font-semibold text-gray-900 tracking-tight mt-1">—</p>
            <p id="a2-s" class="text-xs text-gray-500 mt-1"></p>
        </div>
        <div class="vz-card p-5">
            <p class="text-xs text-gray-500">Cuentas con aportación reciente</p>
            <p id="a3-v" class="text-2xl font-semibold text-gray-900 tracking-tight mt-1">—</p>
            <p id="a3-s" class="text-xs text-gray-500 mt-1"></p>
        </div>
    </div>
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">
        <div class="vz-card p-5 xl:col-span-2">
            <h3 class="font-semibold text-gray-900">¿Entra más ahorro del que sale?</h3>
            <p class="text-xs text-gray-500 mt-0.5 mb-3">Aportaciones, retiros y flujo neto por mes</p>
            <div id="chAhorroMes" role="img" aria-label="Flujo mensual de ahorro"></div>
            <div id="chAhorroMes-vacio" class="vz-vacio hidden">No hubo movimientos de ahorro en este periodo.</div>
            <details class="vz-det"><summary>Ver tabla</summary><div id="tb-ahorro" class="overflow-x-auto"></div></details>
        </div>
        <div class="vz-card p-5">
            <h3 class="font-semibold text-gray-900">Origen de las aportaciones</h3>
            <p class="text-xs text-gray-500 mt-0.5 mb-2">Monto aportado en el periodo</p>
            <div id="chOrigen" role="img" aria-label="Origen de las aportaciones"></div>
            <div id="chOrigen-vacio" class="vz-vacio hidden">No hubo aportaciones en este periodo.</div>
        </div>
    </div>
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">
        <div class="vz-card p-5">
            <h3 class="font-semibold text-gray-900">Ahorro por unidad de trabajo</h3>
            <p class="text-xs text-gray-500 mt-0.5 mb-3">Saldo actual de las cuentas</p>
            <div id="chAhorroUnidad" role="img" aria-label="Ahorro por unidad de trabajo"></div>
            <div id="chAhorroUnidad-vacio" class="vz-vacio hidden">No hay cuentas con estos filtros.</div>
        </div>
        <div class="vz-card p-5">
            <h3 class="font-semibold text-gray-900">Actividad de las cuentas</h3>
            <p class="text-xs text-gray-500 mt-0.5 mb-2">Aportaciones en los últimos 6 meses</p>
            <div id="chActividad" role="img" aria-label="Actividad de las cuentas"></div>
            <div id="chActividad-vacio" class="vz-vacio hidden">No hay cuentas con estos filtros.</div>
        </div>
    </div>
    <?php $perfil = $r('socios_perfil_demografico'); if ($perfil): ?>
    <div class="vz-card p-5">
        <h3 class="font-semibold text-gray-900">Perfil de los socios</h3>
        <p class="text-xs text-gray-500 mt-0.5">Todos los socios; este cuadro no cambia con los filtros.</p>
        <details class="vz-det"><summary>Ver tabla</summary>
            <div class="overflow-x-auto">
            <table class="vz-tabla">
                <thead><tr><th>Edad</th><th>Género</th><th>Socios</th><th>Salario promedio</th></tr></thead>
                <tbody>
                <?php foreach ($perfil as $p): ?>
                    <tr><td><?= an_e($p['grupo_edad']) ?></td><td><?= an_e($p['genero'] ?? '—') ?></td>
                        <td><?= an_num($p['socios']) ?></td><td><?= an_money($p['salario_promedio']) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </details>
    </div>
    <?php endif; ?>
</div>

<!-- ===== PROYECCION ===== -->
<div data-panel="proyeccion" class="space-y-5 hidden">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-gray-600 max-w-3xl">Cuánto de lo programado se espera cobrar, según cómo se pagaron las cuotas en los últimos 24 meses. Respeta los filtros de tipo de crédito y unidad de trabajo; el periodo no aplica.</p>
        <div class="flex items-center gap-2">
            <span class="text-xs text-gray-500">Horizonte</span>
            <div class="vz-seg" id="vz-horizonte" role="group" aria-label="Horizonte de la proyección">
                <button type="button" data-h="3" aria-pressed="false">3 meses</button>
                <button type="button" data-h="6" aria-pressed="false">6 meses</button>
                <button type="button" data-h="12" aria-pressed="true">12 meses</button>
            </div>
        </div>
    </div>
    <p id="pr-aviso" class="hidden text-sm bg-yellow-50 text-yellow-900 rounded-lg px-4 py-3"></p>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="vz-card p-5">
            <p class="text-xs text-gray-500">Programado por cobrar</p>
            <p id="pr1-v" class="text-2xl font-semibold text-gray-900 tracking-tight mt-1">—</p>
            <p id="pr1-s" class="text-xs text-gray-500 mt-1"></p>
        </div>
        <div class="vz-card p-5">
            <p class="text-xs text-gray-500">Se espera cobrar</p>
            <p id="pr2-v" class="text-2xl font-semibold text-gray-900 tracking-tight mt-1">—</p>
            <p id="pr2-s" class="text-xs text-gray-500 mt-1"></p>
        </div>
        <div class="vz-card p-5">
            <p class="text-xs text-gray-500">En riesgo de no cobrarse</p>
            <p id="pr3-v" class="text-2xl font-semibold text-gray-900 tracking-tight mt-1">—</p>
            <p id="pr3-s" class="text-xs text-gray-500 mt-1"></p>
        </div>
    </div>
    <div class="vz-card p-5">
        <h3 class="font-semibold text-gray-900">¿Cuánto de lo programado entrará, y cuándo?</h3>
        <p id="pr-sub" class="text-xs text-gray-500 mt-0.5 mb-3"></p>
        <div id="chProy" role="img" aria-label="Cobranza esperada por mes"></div>
        <div id="chProy-vacio" class="vz-vacio hidden">No hay cuotas por vencer con estos filtros.</div>
        <details class="vz-det"><summary>Ver tabla</summary><div id="tb-proy" class="overflow-x-auto"></div></details>
    </div>
    <div class="vz-card p-5">
        <h3 class="font-semibold text-gray-900">¿Cómo crecería el saldo vencido si no se recupera nada?</h3>
        <p id="pr-sub2" class="text-xs text-gray-500 mt-0.5 mb-3"></p>
        <div id="chProyMora" role="img" aria-label="Saldo vencido acumulado esperado"></div>
        <div id="chProyMora-vacio" class="vz-vacio hidden">No hay cuotas por vencer con estos filtros.</div>
    </div>
    <p class="text-xs text-gray-500">Es una estimación: supone que las cuotas por vencer se pagarán con la misma puntualidad que las de los últimos 24 meses, calculada sobre el monto de cada cuota. No es una garantía ni considera cambios en la cobranza.</p>
</div>

<!-- ===== DIAGNOSTICO ===== -->
<div data-panel="diagnostico" class="space-y-5 hidden">
    <div class="vz-card p-5">
        <h3 class="font-semibold text-gray-900">¿Se están pagando a tiempo las cuotas?</h3>
        <p id="dg-sub" class="text-xs text-gray-500 mt-0.5 mb-4"></p>
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div><p class="text-xs text-gray-500">A tiempo</p><p id="dg-p" class="text-2xl font-semibold tracking-tight vz-num">—</p></div>
            <div><p class="text-xs text-gray-500">Con atraso de 1 a 30 días</p><p id="dg-a" class="text-2xl font-semibold tracking-tight vz-num">—</p></div>
            <div><p class="text-xs text-gray-500">Con más de 30 días o sin pagar</p><p id="dg-m" class="text-2xl font-semibold tracking-tight vz-num">—</p></div>
        </div>
        <div id="chPagos" role="img" aria-label="Puntualidad de pago por mes"></div>
        <div id="chPagos-vacio" class="vz-vacio hidden">No hay cuotas exigibles en este periodo con estos filtros.</div>
    </div>
    <div class="vz-card p-5">
        <div class="flex flex-wrap items-baseline justify-between gap-2">
            <h3 class="font-semibold text-gray-900">¿Qué créditos pueden caer en mora?</h3>
            <p id="dg-riesgo-n" class="text-xs text-gray-500"></p>
        </div>
        <p id="dg-riesgo-s" class="text-xs text-gray-500 mt-0.5 mb-2"></p>
        <div id="ls-indice"></div>
    </div>
    <div class="vz-card p-5">
        <h3 class="font-semibold text-gray-900">¿Cómo se reparten los socios?</h3>
        <p class="text-xs text-gray-500 mt-0.5 mb-3">Cada socio cae en un solo grupo. Incluye a todos los socios; no cambia con los filtros.</p>
        <div id="ls-segmentos"></div>
    </div>
</div>

<div id="vz-sin-lib" class="hidden vz-card p-6 text-sm text-red-700">No se pudo cargar la librería de gráficas (ApexCharts). Revisa la conexión a internet.</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.1/dist/apexcharts.min.js"></script>
<script>
(function () {
    'use strict';
    if (typeof ApexCharts === 'undefined') { document.getElementById('vz-sin-lib').classList.remove('hidden'); return; }

    const D = <?= an_js($datosJs) ?>;

    /* ------------------------------------------------------------------ utilidades */
    const MESES = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    // Paleta categórica validada (ver skill dataviz). Cada tipo de crédito conserva SU color con cualquier filtro.
    const PALETA = ['#257de0', '#f47230', '#00b894', '#f2a600', '#ee7fac', '#008a17', '#6a4ce2', '#ec4647'];
    const OTRO = '#9c9c9c', INK = '#191919', INK2 = '#666666', GRID = '#e7e7e7', AXIS = '#c2c2c2';
    const RAMPA = ['#84b9f3', '#338ced', '#1b64be', '#0e3d7e'];            // rangos de mora: ordinal, un solo tono
    const ESTADO = { bien: '#0aac23', aviso: '#fbb315', mal: '#dc3c3d' };    // colores de estado, siempre con icono y texto
    const nf = new Intl.NumberFormat('es-MX', { maximumFractionDigits: 0 });
    const money = v => (v < 0 ? '-' : '') + '$' + nf.format(Math.abs(v));
    const compact = v => {
        const a = Math.abs(v), s = v < 0 ? '-' : '';
        if (a >= 1e6) return s + '$' + (a / 1e6).toFixed(a >= 1e7 ? 0 : 1).replace(/\.0$/, '') + ' M';
        if (a >= 1e3) return s + '$' + Math.round(a / 1e3) + ' mil';
        return s + '$' + Math.round(a);
    };
    const pct = v => (Math.round(v * 10) / 10).toLocaleString('es-MX') + '%';
    const sum = (rows, k) => rows.reduce((a, r) => a + (+r[k] || 0), 0);
    const mesIdx = m => (+m.slice(0, 4)) * 12 + (+m.slice(5, 7) - 1);
    const idxMes = i => Math.floor(i / 12) + '-' + String(i % 12 + 1).padStart(2, '0');
    const mesCorto = m => MESES[+m.slice(5, 7) - 1] + ' ' + m.slice(2, 4);
    const rango = (a, b) => { const o = []; for (let i = a; i <= b; i++) o.push(idxMes(i)); return o; };
    const uniq = a => [...new Set(a)];
    const cap = s => s.charAt(0).toUpperCase() + s.slice(1);

    function h(tag, cls, kids) {
        const e = document.createElement(tag);
        if (cls) e.className = cls;
        (Array.isArray(kids) ? kids : [kids]).forEach(k => { if (k != null) e.append(k); });
        return e;
    }
    const $ = id => document.getElementById(id);
    function fijar(id, v) { $(id).textContent = v; }

    function deepMerge(a, b) {
        if (b === undefined) return a;
        if (a && b && typeof a === 'object' && typeof b === 'object' && !Array.isArray(a) && !Array.isArray(b)) {
            const o = { ...a };
            Object.keys(b).forEach(k => { o[k] = deepMerge(a[k], b[k]); });
            return o;
        }
        return b;
    }

    /* ------------------------------------------------------------------ estado y filtros */
    const S = { periodo: 12, tipo: '', unidad: '', metrica: 'colocacion', tab: 'resumen', horizonte: 12 };
    const TIPOS = uniq([].concat(D.cartera, D.colocacion, D.cobranza, D.riesgo).map(r => r.tipo_credito).filter(Boolean)).sort();
    const UNIDADES = uniq([].concat(D.cartera, D.colocacion, D.cobranza, D.ahorro, D.cuentas, D.riesgo).map(r => r.unidad_trabajo).filter(Boolean)).sort();
    const colorTipo = t => PALETA[TIPOS.indexOf(t)] || OTRO;
    const cur = mesIdx(D.hoy);

    // Filtra por tipo y/o unidad. Un gráfico que permite elegir una dimensión se calcula SIN esa dimensión,
    // para que el resto de las opciones sigan visibles mientras una está seleccionada.
    const f = (rows, o) => {
        o = Object.assign({ tipo: true, unidad: true }, o || {});
        return rows.filter(r => (!o.tipo || !S.tipo || r.tipo_credito === S.tipo) && (!o.unidad || !S.unidad || r.unidad_trabajo === S.unidad));
    };
    const SIN_TIPO = { tipo: false }, SIN_UNIDAD = { unidad: false }, SOLO_UNIDAD = { tipo: false }, NINGUNO = { tipo: false, unidad: false };

    function ventana(rows) {
        if (S.periodo > 0) return rango(cur - S.periodo + 1, cur);
        const ms = rows.map(r => mesIdx(r.mes));
        return ms.length ? rango(Math.min(...ms), Math.max(cur, ...ms)) : [];
    }
    function porMes(rows, campos, meses) {
        const m = new Map(meses.map(x => [x, Object.fromEntries(campos.map(c => [c, 0]))]));
        rows.forEach(r => { const o = m.get(r.mes); if (o) campos.forEach(c => { o[c] += +r[c] || 0; }); });
        return meses.map(x => Object.assign({ mes: x }, m.get(x)));
    }
    function totalesPeriodo(rows, campo) {
        if (S.periodo <= 0) return { act: sum(rows, campo), prev: null };
        const a = cur - S.periodo + 1, pa = a - S.periodo;
        let act = 0, prev = 0;
        rows.forEach(r => {
            const i = mesIdx(r.mes), v = +r[campo] || 0;
            if (i >= a && i <= cur) act += v; else if (i >= pa && i < a) prev += v;
        });
        return { act, prev };
    }
    const etqPeriodo = () => S.periodo > 0 ? 'últimos ' + S.periodo + ' meses' : 'todo el historial';
    const etqFiltros = () => [S.tipo, S.unidad].filter(Boolean).join(' · ') || 'Toda la caja';

    function toggle(dim, valor) {
        S[dim] = S[dim] === valor ? '' : valor;
        render();
    }

    /* ------------------------------------------------------------------ gráficas */
    const charts = {};
    function destruirTodo() { Object.keys(charts).forEach(k => { charts[k].inst.destroy(); delete charts[k]; }); }

    function dibujar(id, clave, opts, hayDatos) {
        const el = $(id), vacio = $(id + '-vacio');
        if (!el) return;
        if (hayDatos === false) {
            if (charts[id]) { charts[id].inst.destroy(); delete charts[id]; }
            el.classList.add('hidden');
            if (vacio) vacio.classList.remove('hidden');
            return;
        }
        el.classList.remove('hidden');
        if (vacio) vacio.classList.add('hidden');
        if (charts[id] && charts[id].clave === clave) {
            charts[id].inst.updateOptions(opts, false, true);
        } else {
            if (charts[id]) charts[id].inst.destroy();
            const inst = new ApexCharts(el, opts);
            inst.render();
            charts[id] = { inst, clave };
        }
    }

    function base(extra) {
        return deepMerge({
            chart: { fontFamily: 'inherit', toolbar: { show: false }, zoom: { enabled: false }, foreColor: INK2,
                     animations: { enabled: true, speed: 300 }, parentHeightOffset: 0 },
            grid: { borderColor: GRID, strokeDashArray: 0, padding: { left: 4, right: 8 } },
            dataLabels: { enabled: false },
            legend: { show: false, fontSize: '12px', labels: { colors: INK2 }, markers: { width: 10, height: 10, radius: 2 }, itemMargin: { horizontal: 8 } },
            states: { hover: { filter: { type: 'lighten', value: 0.06 } }, active: { filter: { type: 'none' } } },
            xaxis: { axisBorder: { color: AXIS }, axisTicks: { show: false }, labels: { style: { fontSize: '12px', colors: INK2 } } },
            yaxis: { labels: { style: { fontSize: '12px', colors: INK2 } } },
            tooltip: { shared: false, intersect: true },
        }, extra);
    }

    // Tooltip: el valor manda, el nombre acompaña. Todo se inserta como texto (los nombres vienen de la base de datos).
    function tip(titulo, filas) {
        const caja = h('div', 'vz-tip', [h('div', 'vz-tip-t', titulo)]);
        filas.forEach(x => {
            const k = h('span', 'vz-tip-k'); k.style.background = x.color;
            caja.append(h('div', 'vz-tip-r', [k, h('span', 'vz-tip-v', x.valor), h('span', 'vz-tip-n', x.nombre)]));
        });
        return caja.outerHTML;
    }

    const tenue = c => c + '40';
    const colorSel = (colores, nombres, sel) => colores.map((c, i) => sel && nombres[i] !== sel ? tenue(c) : c);

    // Barras horizontales por categoría; el clic activa o quita el filtro de esa categoría.
    function barrasH(id, nombres, valores, colores, fmt, extraTip, dim, seleccion) {
        const n = nombres.length;
        dibujar(id, 'bh', base({
            chart: { type: 'bar', height: Math.max(130, n * 44 + 24),
                     events: { dataPointSelection: (e, c, cfg) => toggle(dim, nombres[cfg.dataPointIndex]) } },
            series: [{ name: 'Valor', data: valores }],
            colors: colorSel(colores, nombres, seleccion),
            plotOptions: { bar: { horizontal: true, distributed: true, borderRadius: 4, barHeight: '56%', dataLabels: { position: 'top' } } },
            dataLabels: { enabled: true, formatter: fmt, textAnchor: 'start', offsetX: 6, style: { fontSize: '12px', fontWeight: 500, colors: [INK] }, background: { enabled: false } },
            xaxis: { categories: nombres, min: 0, max: Math.max(...valores) * 1.3 || 1, labels: { show: false }, axisBorder: { show: false } },
            yaxis: { labels: { maxWidth: 150, style: { fontSize: '12px', colors: INK } } },
            grid: { show: false, padding: { right: 76 } },
            legend: { show: false },
            tooltip: { custom: ({ dataPointIndex: i }) => tip(nombres[i], [{ color: colores[i], valor: fmt(valores[i]), nombre: extraTip(i) }]) },
        }));
    }

    function dona(id, nombres, valores, colores, fmtTotal, fmtVal, dim, seleccion, unidadNombre) {
        dibujar(id, 'dona', base({
            chart: { type: 'donut', height: 270,
                     events: dim ? { dataPointSelection: (e, c, cfg) => toggle(dim, nombres[cfg.dataPointIndex]) } : {} },
            series: valores, labels: nombres,
            colors: dim ? colorSel(colores, nombres, seleccion) : colores,
            stroke: { width: 2, colors: ['#ffffff'] },
            plotOptions: { pie: { donut: { size: '66%', labels: { show: true,
                name: { show: false },
                value: { show: true, fontSize: '22px', fontWeight: 600, color: INK, offsetY: 8, formatter: () => fmtTotal() },
                total: { show: true, showAlways: true, label: '', formatter: () => fmtTotal() } } } } },
            legend: { show: true, position: 'bottom', fontSize: '12px', labels: { colors: INK2 } },
            tooltip: { custom: ({ seriesIndex: i }) => tip(nombres[i], [{ color: colores[i], valor: fmtVal(valores[i]), nombre: unidadNombre ? unidadNombre(i) : '' }]) },
        }));
    }

    /* ------------------------------------------------------------------ tablas y listas */
    function tabla(id, cols, filas) {
        const el = $(id); if (!el) return;
        const t = h('table', 'vz-tabla'), tr = h('tr');
        cols.forEach(c => tr.append(h('th', null, c.t)));
        t.append(h('thead', null, tr));
        const tb = h('tbody');
        filas.forEach(r => { const row = h('tr'); cols.forEach(c => row.append(h('td', null, c.f ? c.f(r[c.k], r) : (r[c.k] ?? '—')))); tb.append(row); });
        t.append(tb);
        el.replaceChildren(filas.length ? t : h('p', 'text-sm text-gray-500 py-2', 'Sin datos.'));
    }

    function nivelMora(p) {
        if (p < 5) return { txt: 'Sana', icono: 'fa-circle-check', cls: 'bg-green-50 text-green-800' };
        if (p < 10) return { txt: 'Atención', icono: 'fa-triangle-exclamation', cls: 'bg-yellow-50 text-yellow-800' };
        return { txt: 'Crítica', icono: 'fa-circle-exclamation', cls: 'bg-red-50 text-red-800' };
    }
    function nivelRiesgo(p) {
        if (p >= 70) return { txt: 'Alto', icono: 'fa-circle-exclamation', color: ESTADO.mal, cls: 'text-red-800' };
        if (p >= 40) return { txt: 'Medio', icono: 'fa-triangle-exclamation', color: ESTADO.aviso, cls: 'text-yellow-800' };
        return { txt: 'Bajo', icono: 'fa-circle-check', color: ESTADO.bien, cls: 'text-green-800' };
    }

    function listaRiesgo(id, n) {
        const el = $(id), rows = f(D.riesgo).slice(0, n);
        el.replaceChildren();
        if (!rows.length) {
            el.append(h('p', 'text-sm text-gray-500 py-6', D.riesgo.length ? 'Ningún crédito en mora con estos filtros.' : 'No hay créditos en mora.'));
            return;
        }
        rows.forEach(r => {
            const nv = nivelRiesgo(+r.puntaje_riesgo), nom = D.nombres[r.numero_socio] || r.numero_socio;
            const barra = h('div', 'h-1.5 rounded-full bg-gray-100'), rel = h('div', 'h-1.5 rounded-full');
            rel.style.width = Math.min(100, +r.puntaje_riesgo) + '%'; rel.style.background = nv.color;
            barra.append(rel);
            const sw = h('span', 'inline-block w-2.5 h-2.5 rounded-sm mr-1.5 align-middle'); sw.style.background = colorTipo(r.tipo_credito);
            el.append(h('div', 'flex flex-wrap items-center gap-x-6 gap-y-2 py-3 border-t border-gray-100 first:border-t-0', [
                h('div', 'flex-1 min-w-[190px]', [
                    h('p', 'text-sm font-medium text-gray-900', nom),
                    h('p', 'text-xs text-gray-500 mt-0.5', [sw, r.tipo_credito + ' · ' + r.numero_credito]),
                ]),
                h('div', 'w-36', [
                    h('div', 'flex justify-between text-xs mb-1', [
                        h('span', 'font-medium ' + nv.cls, [h('i', 'fas ' + nv.icono + ' mr-1'), nv.txt]),
                        h('span', 'text-gray-700 vz-num', Math.round(+r.puntaje_riesgo) + '/100'),
                    ]),
                    barra,
                ]),
                h('div', 'text-right w-20', [h('p', 'text-xs text-gray-500', 'Días de mora'), h('p', 'text-sm font-medium vz-num', nf.format(r.dias_mora_max))]),
                h('div', 'text-right w-28', [h('p', 'text-xs text-gray-500', 'Saldo vencido'), h('p', 'text-sm font-semibold vz-num', money(+r.saldo_vencido))]),
            ]));
        });
    }

    /* ------------------------------------------------------------------ indicadores */
    function delta(el, act, prev) {
        el.replaceChildren();
        if (prev === null) { el.append(todoTexto()); return; }
        if (!(prev > 0)) { el.append(h('span', 'text-gray-400', act > 0 ? 'Sin periodo anterior para comparar' : 'Sin movimiento en el periodo')); return; }
        const d = (act - prev) / prev * 100, sube = d >= 0;
        el.append(
            h('span', sube ? 'text-green-700 font-medium' : 'text-red-700 font-medium', [h('i', 'fas fa-arrow-' + (sube ? 'up' : 'down') + ' mr-1'), pct(Math.abs(d))]),
            ' vs periodo anterior'
        );
    }
    const todoTexto = () => document.createTextNode('Todo el historial');

    function spark(id, serie, color, nombre) {
        const tieneDatos = serie.some(x => x.v > 0);
        dibujar(id, 'sp', base({
            chart: { type: 'area', height: 44, sparkline: { enabled: true }, animations: { enabled: true, speed: 300 } },
            series: [{ name: nombre, data: serie.map(x => x.v) }],
            colors: [color], stroke: { width: 2, curve: 'smooth' },
            xaxis: { labels: { show: false }, axisBorder: { show: false }, axisTicks: { show: false }, tooltip: { enabled: false } },
            yaxis: { show: false }, grid: { show: false },
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.28, opacityTo: 0.02, stops: [0, 100] } },
            tooltip: { fixed: { enabled: false }, x: { show: false }, marker: { show: false }, custom: ({ dataPointIndex: i }) => tip(mesCorto(serie[i].mes), [{ color, valor: money(serie[i].v), nombre }]) },
        }), tieneDatos);
    }

    function kpis() {
        const c = f(D.cartera), cart = sum(c, 'cartera'), venc = sum(c, 'saldo_vencido'), mora = sum(c, 'creditos_en_mora'), vig = sum(c, 'creditos_vigentes');
        fijar('k1-v', money(cart));
        fijar('k1-s', nf.format(vig) + ' créditos vigentes · hoy');
        const m = cart > 0 ? venc / cart * 100 : 0, nv = nivelMora(m), pill = $('k2-p');
        fijar('k2-v', cart > 0 ? pct(m) : '—');
        pill.className = 'px-2 py-0.5 rounded-full text-xs font-medium ' + (cart > 0 ? nv.cls : 'hidden');
        pill.replaceChildren(h('i', 'fas ' + nv.icono + ' mr-1'), nv.txt);
        fijar('k2-s', nf.format(mora) + ' créditos en mora · ' + money(venc) + ' vencidos');

        const col = f(D.colocacion), t3 = totalesPeriodo(col, 'monto_colocado');
        fijar('k3-v', money(t3.act));
        delta($('k3-s'), t3.act, t3.prev);
        spark('sp3', porMes(col, ['monto_colocado'], ventana(D.colocacion)).map(x => ({ mes: x.mes, v: x.monto_colocado })), PALETA[0], 'Colocación');

        const cob = f(D.cobranza), t4 = totalesPeriodo(cob, 'total_cobrado');
        fijar('k4-v', money(t4.act));
        delta($('k4-s'), t4.act, t4.prev);
        spark('sp4', porMes(cob, ['total_cobrado'], ventana(D.cobranza)).map(x => ({ mes: x.mes, v: x.total_cobrado })), PALETA[2], 'Cobranza');
    }

    function insights() {
        const c = f(D.cartera), cart = sum(c, 'cartera'), venc = sum(c, 'saldo_vencido'), items = [];
        if (cart > 0) {
            const m = venc / cart * 100;
            items.push(h('p', null, ['La morosidad es ', h('strong', null, pct(m)), ' (' + nivelMora(m).txt.toLowerCase() + '): ' + money(venc) + ' vencidos de ' + money(cart) + '.']));
            if (venc > 0) {
                const p90 = sum(c, 'saldo_90_mas') / venc * 100;
                items.push(h('p', null, ['El ', h('strong', null, Math.round(p90) + '%'), ' del saldo vencido lleva más de 90 días sin pagarse' + (p90 >= 50 ? ': conviene priorizar su cobranza.' : '.')]));
            }
            const grupo = (rows, dim) => {
                const g = new Map();
                rows.forEach(r => { const o = g.get(r[dim]) || { c: 0, v: 0 }; o.c += +r.cartera; o.v += +r.saldo_vencido; g.set(r[dim], o); });
                return [...g].filter(([, o]) => o.c > 0).map(([n, o]) => ({ n, p: o.v / o.c * 100 })).sort((a, b) => b.p - a.p);
            };
            const porTipo = !S.tipo ? grupo(f(D.cartera, SIN_TIPO), 'tipo_credito') : [];
            const porUnidad = !S.unidad ? grupo(f(D.cartera, SIN_UNIDAD), 'unidad_trabajo') : [];
            if (porTipo.length > 1 && porTipo[0].p > 0) items.push(h('p', null, ['El tipo de crédito con más morosidad es ', h('strong', null, porTipo[0].n), ' (' + pct(porTipo[0].p) + ').']));
            else if (porUnidad.length > 1 && porUnidad[0].p > 0) items.push(h('p', null, ['La unidad de trabajo con más morosidad es ', h('strong', null, porUnidad[0].n), ' (' + pct(porUnidad[0].p) + ').']));
        }
        const box = $('vz-insights');
        box.classList.toggle('hidden', !items.length);
        $('vz-insights-l').replaceChildren(...items.slice(0, 3));
    }

    /* ------------------------------------------------------------------ resumen */
    function principal() {
        const m = S.metrica, ejeX = (meses, extra) => deepMerge({
            categories: meses.map(mesCorto), tickAmount: meses.length > 14 ? 12 : undefined,
            labels: { rotate: 0, hideOverlappingLabels: true, style: { fontSize: '12px', colors: INK2 } },
        }, extra);
        const ancho = n => n <= 3 ? '14%' : (n <= 8 ? '38%' : '62%');
        let titulo, sub, clave, opts, hay, tablaCols, tablaFilas;

        if (m === 'colocacion') {
            const rows = f(D.colocacion), meses = ventana(D.colocacion), s = porMes(rows, ['monto_colocado', 'creditos'], meses);
            titulo = '¿Cuánto se colocó cada mes?'; sub = 'Monto de créditos otorgados · ' + etqFiltros();
            hay = s.some(x => x.monto_colocado > 0);
            opts = base({
                chart: { type: 'bar', height: 430 },
                series: [{ name: 'Monto colocado', data: s.map(x => x.monto_colocado) }], colors: [PALETA[0]],
                plotOptions: { bar: { borderRadius: 4, borderRadiusApplication: 'end', columnWidth: ancho(s.length) } },
                xaxis: ejeX(meses), yaxis: { labels: { formatter: compact, style: { fontSize: '12px', colors: INK2 } } },
                tooltip: { shared: true, intersect: false, custom: ({ dataPointIndex: i }) => tip(mesCorto(s[i].mes), [
                    { color: PALETA[0], valor: money(s[i].monto_colocado), nombre: 'Monto colocado' },
                    { color: AXIS, valor: nf.format(s[i].creditos), nombre: 'Créditos' }]) },
            });
            tablaCols = [{ k: 'mes', t: 'Mes', f: mesCorto }, { k: 'creditos', t: 'Créditos', f: v => nf.format(v) }, { k: 'monto_colocado', t: 'Monto colocado', f: money }];
            tablaFilas = s;
        } else if (m === 'cobranza') {
            const rows = f(D.cobranza), meses = ventana(D.cobranza), s = porMes(rows, ['capital_cobrado', 'intereses_cobrados', 'mora_cobrada'], meses);
            const ser = [['Capital', 'capital_cobrado', PALETA[0]], ['Intereses', 'intereses_cobrados', PALETA[2]], ['Mora', 'mora_cobrada', PALETA[1]]];
            titulo = '¿Cuánto se cobró y de qué?'; sub = 'Pagos recibidos por mes · ' + etqFiltros();
            hay = s.some(x => x.capital_cobrado + x.intereses_cobrados + x.mora_cobrada > 0);
            opts = base({
                chart: { type: 'bar', height: 430, stacked: true },
                series: ser.map(([n, k]) => ({ name: n, data: s.map(x => x[k]) })), colors: ser.map(x => x[2]),
                plotOptions: { bar: { borderRadius: 3, borderRadiusApplication: 'end', columnWidth: ancho(s.length) } },
                stroke: { width: 2, colors: ['#ffffff'] },
                legend: { show: true, position: 'top', horizontalAlign: 'left' },
                xaxis: ejeX(meses), yaxis: { labels: { formatter: compact, style: { fontSize: '12px', colors: INK2 } } },
                tooltip: { shared: true, intersect: false, custom: ({ dataPointIndex: i }) => tip(mesCorto(s[i].mes),
                    ser.map(([n, k, c]) => ({ color: c, valor: money(s[i][k]), nombre: n })).concat([{ color: AXIS, valor: money(ser.reduce((a, [, k]) => a + s[i][k], 0)), nombre: 'Total' }])) },
            });
            tablaCols = [{ k: 'mes', t: 'Mes', f: mesCorto }, { k: 'capital_cobrado', t: 'Capital', f: money }, { k: 'intereses_cobrados', t: 'Intereses', f: money }, { k: 'mora_cobrada', t: 'Mora', f: money }];
            tablaFilas = s;
        } else {
            const rows = f(D.ahorro, SOLO_UNIDAD), meses = ventana(D.ahorro);
            const s = meses.map(x => ({ mes: x, aportacion: 0, retiro: 0, interes: 0, ajuste: 0 }));
            const ix = new Map(s.map(o => [o.mes, o]));
            rows.forEach(r => { const o = ix.get(r.mes); if (o && r.tipo in o) o[r.tipo] += +r.monto || 0; });
            s.forEach(o => { o.neto = o.aportacion + o.interes - o.retiro; });
            titulo = '¿Entra más ahorro del que sale?'; sub = 'Aportaciones, retiros y flujo neto por mes · ' + (S.unidad || 'Toda la caja');
            hay = s.some(x => x.aportacion + x.retiro + x.interes > 0);
            opts = base({
                chart: { type: 'line', height: 430, stacked: true },
                series: [{ name: 'Aportaciones', type: 'column', data: s.map(x => x.aportacion) },
                         { name: 'Retiros', type: 'column', data: s.map(x => -x.retiro) },
                         { name: 'Flujo neto', type: 'line', data: s.map(x => x.neto) }],
                colors: [PALETA[0], PALETA[1], INK],
                plotOptions: { bar: { borderRadius: 3, columnWidth: ancho(s.length) } },
                stroke: { width: [2, 2, 2], colors: ['#ffffff', '#ffffff', INK], curve: 'straight' },
                markers: { size: [0, 0, 3], strokeColors: '#ffffff', strokeWidth: 2 },
                legend: { show: true, position: 'top', horizontalAlign: 'left' },
                xaxis: ejeX(meses), yaxis: { labels: { formatter: compact, style: { fontSize: '12px', colors: INK2 } } },
                tooltip: { shared: true, intersect: false, custom: ({ dataPointIndex: i }) => tip(mesCorto(s[i].mes), [
                    { color: PALETA[0], valor: money(s[i].aportacion), nombre: 'Aportaciones' },
                    { color: AXIS, valor: money(s[i].interes), nombre: 'Intereses' },
                    { color: PALETA[1], valor: money(s[i].retiro), nombre: 'Retiros' },
                    { color: INK, valor: money(s[i].neto), nombre: 'Flujo neto' }]) },
            });
            tablaCols = [{ k: 'mes', t: 'Mes', f: mesCorto }, { k: 'aportacion', t: 'Aportaciones', f: money }, { k: 'interes', t: 'Intereses', f: money }, { k: 'retiro', t: 'Retiros', f: money }, { k: 'neto', t: 'Flujo neto', f: money }];
            tablaFilas = s;
        }
        fijar('main-t', titulo);
        fijar('main-s', sub + ' · ' + etqPeriodo() + (m === 'ahorro' && S.tipo ? ' · el tipo de crédito no aplica' : ''));
        $('chMain-vacio').textContent = 'No hay datos de ' + { colocacion: 'colocación', cobranza: 'cobranza', ahorro: 'ahorro' }[m] + ' en este periodo con estos filtros. Prueba otro periodo o limpia los filtros.';
        dibujar('chMain', 'main-' + m, opts, hay);
        tabla('tb-main', tablaCols, tablaFilas);
    }

    function agrupar(rows, dim) {
        const g = new Map();
        rows.forEach(r => {
            const o = g.get(r[dim]) || { n: r[dim], cartera: 0, vencido: 0, creditos: 0, enMora: 0 };
            o.cartera += +r.cartera; o.vencido += +r.saldo_vencido; o.creditos += +r.creditos_vigentes; o.enMora += +r.creditos_en_mora;
            g.set(r[dim], o);
        });
        return [...g.values()].filter(o => o.cartera > 0).map(o => Object.assign(o, { p: o.vencido / o.cartera * 100 })).sort((a, b) => b.p - a.p);
    }

    function moraTipo() {
        const g = agrupar(f(D.cartera, SIN_TIPO), 'tipo_credito');
        if (!g.length) return dibujar('chMoraTipo', 'bh', {}, false);
        barrasH('chMoraTipo', g.map(x => x.n), g.map(x => Math.round(x.p * 10) / 10), g.map(x => colorTipo(x.n)), pct,
            i => money(g[i].vencido) + ' vencidos de ' + money(g[i].cartera), 'tipo', S.tipo);
    }

    function rangos() {
        const c = f(D.cartera), v = [sum(c, 'saldo_1_30'), sum(c, 'saldo_31_60'), sum(c, 'saldo_61_90'), sum(c, 'saldo_90_mas')];
        const nombres = ['1-30 días', '31-60 días', '61-90 días', 'Más de 90 días'];
        dibujar('chRangos', 'rg', base({
            chart: { type: 'bar', height: 210 },
            series: [{ name: 'Saldo vencido', data: v }], colors: RAMPA,
            plotOptions: { bar: { distributed: true, borderRadius: 4, borderRadiusApplication: 'end', columnWidth: '56%', dataLabels: { position: 'top' } } },
            dataLabels: { enabled: true, formatter: compact, offsetY: -20, style: { fontSize: '12px', fontWeight: 500, colors: [INK] } },
            xaxis: { categories: ['1-30', '31-60', '61-90', '90+'], labels: { style: { fontSize: '12px', colors: INK2 } } },
            yaxis: { show: false }, grid: { show: false, padding: { top: 20 } }, legend: { show: false },
            tooltip: { custom: ({ dataPointIndex: i }) => tip(nombres[i], [{ color: RAMPA[i], valor: money(v[i]), nombre: 'Saldo vencido' }]) },
        }), v.some(x => x > 0));
    }

    /* ------------------------------------------------------------------ cartera y mora */
    function carteraTipo() {
        const g = agrupar(f(D.cartera, SIN_TIPO), 'tipo_credito').sort((a, b) => b.cartera - a.cartera);
        const tot = sum(f(D.cartera, SIN_TIPO), 'cartera');
        if (!g.length) { dibujar('chCarteraTipo', 'dona', {}, false); }
        else dona('chCarteraTipo', g.map(x => x.n), g.map(x => x.cartera), g.map(x => colorTipo(x.n)), () => compact(S.tipo ? (g.find(x => x.n === S.tipo) || { cartera: 0 }).cartera : tot),
            money, 'tipo', S.tipo, i => pct(g[i].cartera / tot * 100) + ' de la cartera · morosidad ' + pct(g[i].p));
        tabla('tb-tipo', [{ k: 'n', t: 'Tipo' }, { k: 'creditos', t: 'Créditos', f: v => nf.format(v) }, { k: 'cartera', t: 'Cartera', f: money },
            { k: 'enMora', t: 'En mora', f: v => nf.format(v) }, { k: 'vencido', t: 'Saldo vencido', f: money }, { k: 'p', t: 'Morosidad', f: pct }], g);
    }

    function moraUnidad() {
        const g = agrupar(f(D.cartera, SIN_UNIDAD), 'unidad_trabajo');
        if (!g.length) { dibujar('chMoraUnidad', 'bh', {}, false); }
        else barrasH('chMoraUnidad', g.map(x => x.n), g.map(x => Math.round(x.p * 10) / 10), g.map(() => PALETA[0]), pct,
            i => money(g[i].vencido) + ' vencidos de ' + money(g[i].cartera), 'unidad', S.unidad);
        tabla('tb-unidad', [{ k: 'n', t: 'Unidad' }, { k: 'creditos', t: 'Créditos', f: v => nf.format(v) }, { k: 'cartera', t: 'Cartera', f: money },
            { k: 'vencido', t: 'Saldo vencido', f: money }, { k: 'p', t: 'Morosidad', f: pct }], g);
    }

    /* ------------------------------------------------------------------ ahorro */
    function ahorro() {
        $('ah-nota').classList.toggle('hidden', !S.tipo);
        const cu = f(D.cuentas, SOLO_UNIDAD), saldo = sum(cu, 'saldo'), ctas = sum(cu, 'cuentas');
        fijar('a1-v', money(saldo)); fijar('a1-s', nf.format(ctas) + ' cuentas · ' + (S.unidad || 'toda la caja'));
        const mv = f(D.ahorro, SOLO_UNIDAD).map(r => ({ mes: r.mes, neto: (r.tipo === 'retiro' ? -1 : (r.tipo === 'ajuste' ? 0 : 1)) * (+r.monto || 0) }));
        const t = totalesPeriodo(mv, 'neto');
        fijar('a2-v', money(t.act)); delta($('a2-s'), t.act, t.prev);
        const act = sum(cu.filter(r => r.actividad === 'activo_6m'), 'cuentas');
        fijar('a3-v', ctas ? Math.round(act / ctas * 100) + '%' : '—');
        fijar('a3-s', nf.format(act) + ' de ' + nf.format(ctas) + ' cuentas aportaron en 6 meses');

        // Flujo mensual (mismo gráfico que el resumen, con la métrica de ahorro)
        const meses = ventana(D.ahorro), rows = f(D.ahorro, SOLO_UNIDAD);
        const s = meses.map(x => ({ mes: x, aportacion: 0, retiro: 0, interes: 0 })), ix = new Map(s.map(o => [o.mes, o]));
        rows.forEach(r => { const o = ix.get(r.mes); if (o && r.tipo in o) o[r.tipo] += +r.monto || 0; });
        s.forEach(o => { o.neto = o.aportacion + o.interes - o.retiro; });
        const n = s.length, ancho = n <= 3 ? '14%' : (n <= 8 ? '38%' : '62%');
        dibujar('chAhorroMes', 'ah-mes', base({
            chart: { type: 'line', height: 300, stacked: true },
            series: [{ name: 'Aportaciones', type: 'column', data: s.map(x => x.aportacion) }, { name: 'Retiros', type: 'column', data: s.map(x => -x.retiro) },
                     { name: 'Flujo neto', type: 'line', data: s.map(x => x.neto) }],
            colors: [PALETA[0], PALETA[1], INK],
            plotOptions: { bar: { borderRadius: 3, columnWidth: ancho } },
            stroke: { width: [2, 2, 2], colors: ['#ffffff', '#ffffff', INK], curve: 'straight' },
            markers: { size: [0, 0, 3], strokeColors: '#ffffff', strokeWidth: 2 },
            legend: { show: true, position: 'top', horizontalAlign: 'left' },
            xaxis: { categories: meses.map(mesCorto), tickAmount: n > 14 ? 12 : undefined, labels: { rotate: 0, hideOverlappingLabels: true, style: { fontSize: '12px', colors: INK2 } } },
            yaxis: { labels: { formatter: compact, style: { fontSize: '12px', colors: INK2 } } },
            tooltip: { shared: true, intersect: false, custom: ({ dataPointIndex: i }) => tip(mesCorto(s[i].mes), [
                { color: PALETA[0], valor: money(s[i].aportacion), nombre: 'Aportaciones' }, { color: AXIS, valor: money(s[i].interes), nombre: 'Intereses' },
                { color: PALETA[1], valor: money(s[i].retiro), nombre: 'Retiros' }, { color: INK, valor: money(s[i].neto), nombre: 'Flujo neto' }]) },
        }), s.some(x => x.aportacion + x.retiro + x.interes > 0));
        tabla('tb-ahorro', [{ k: 'mes', t: 'Mes', f: mesCorto }, { k: 'aportacion', t: 'Aportaciones', f: money }, { k: 'interes', t: 'Intereses', f: money },
            { k: 'retiro', t: 'Retiros', f: money }, { k: 'neto', t: 'Flujo neto', f: money }], s);

        // Origen de las aportaciones en el periodo
        const mesesOk = new Set(meses), og = new Map();
        rows.filter(r => r.tipo === 'aportacion' && mesesOk.has(r.mes)).forEach(r => og.set(r.origen, (og.get(r.origen) || 0) + (+r.monto || 0)));
        const ORIGENES = ['ventanilla', 'nomina', 'transferencia', 'sistema'];
        const lista = [...og].filter(([, v]) => v > 0).sort((a, b) => ORIGENES.indexOf(a[0]) - ORIGENES.indexOf(b[0]));
        const totO = lista.reduce((a, [, v]) => a + v, 0);
        if (!lista.length) dibujar('chOrigen', 'dona', {}, false);
        else dona('chOrigen', lista.map(([k]) => cap(k)), lista.map(([, v]) => v), lista.map(([k]) => PALETA[Math.max(0, ORIGENES.indexOf(k))]),
            () => compact(totO), money, null, '', i => pct(lista[i][1] / totO * 100) + ' de lo aportado');

        // Ahorro por unidad (clic = filtra)
        const gu = new Map();
        f(D.cuentas, NINGUNO).forEach(r => gu.set(r.unidad_trabajo, (gu.get(r.unidad_trabajo) || 0) + (+r.saldo || 0)));
        const lu = [...gu].filter(([, v]) => v > 0).sort((a, b) => b[1] - a[1]);
        if (!lu.length) dibujar('chAhorroUnidad', 'bh', {}, false);
        else barrasH('chAhorroUnidad', lu.map(x => x[0]), lu.map(x => x[1]), lu.map(() => PALETA[0]), compact, i => 'Saldo actual de las cuentas', 'unidad', S.unidad);

        // Actividad de cuentas
        const ACT = [['activo_6m', 'Con aportación reciente', PALETA[0]], ['inactivo_6m_o_mas', 'Sin aportar hace 6+ meses', PALETA[3]], ['sin_aportaciones', 'Nunca han aportado', OTRO]];
        const va = ACT.map(([k]) => sum(cu.filter(r => r.actividad === k), 'cuentas'));
        if (!va.some(x => x > 0)) dibujar('chActividad', 'dona', {}, false);
        else dona('chActividad', ACT.map(a => a[1]), va, ACT.map(a => a[2]), () => nf.format(ctas) + ' cuentas', v => nf.format(v) + ' cuentas', null, '', i => pct(va[i] / ctas * 100));
    }


    /* ------------------------------------------------------------------ plazo (cartera) */
    function plazos() {
        const g = new Map();
        f(D.cartera).forEach(r => g.set(+r.plazo_meses, (g.get(+r.plazo_meses) || 0) + (+r.cartera || 0)));
        const l = [...g].filter(([, v]) => v > 0).sort((a, b) => a[0] - b[0]);
        dibujar('chPlazo', 'col', base({
            chart: { type: 'bar', height: 260 },
            series: [{ name: 'Saldo vigente', data: l.map(x => x[1]) }], colors: [PALETA[0]],
            plotOptions: { bar: { borderRadius: 4, borderRadiusApplication: 'end', columnWidth: '56%', dataLabels: { position: 'top' } } },
            dataLabels: { enabled: true, formatter: compact, offsetY: -20, style: { fontSize: '12px', fontWeight: 500, colors: [INK] } },
            xaxis: { categories: l.map(x => x[0] + ' meses'), labels: { style: { fontSize: '12px', colors: INK2 } } },
            yaxis: { show: false }, grid: { show: false, padding: { top: 20 } },
            tooltip: { custom: ({ dataPointIndex: i }) => tip(l[i][0] + ' meses', [{ color: PALETA[0], valor: money(l[i][1]), nombre: 'Saldo vigente' }]) },
        }), l.length > 0);
    }

    /* ------------------------------------------------------------------ proyección */
    const PAGO = { puntual: PALETA[0], atrasado: PALETA[2], muy: PALETA[1] };

    // Proporción del monto de las cuotas de los últimos 24 meses que se pagó a tiempo, con atraso o no se pagó en 30 días.
    function tasasHistoricas() {
        const desde = cur - 23;
        let rows = f(D.puntualidad).filter(r => mesIdx(r.mes) >= desde), global = false;
        if (!rows.length) { rows = D.puntualidad.filter(r => mesIdx(r.mes) >= desde); global = true; }
        const m = sum(rows, 'monto');
        return { global, n: sum(rows, 'cuotas'), tiene: m > 0,
                 p: m ? sum(rows, 'monto_puntual') / m : 0, a: m ? sum(rows, 'monto_atrasado') / m : 0, m: m ? sum(rows, 'monto_muy_atrasado') / m : 0 };
    }

    function proyeccion() {
        const H = S.horizonte, meses = rango(cur, cur + H - 1), t = tasasHistoricas();
        const prog = porMes(f(D.futuras), ['monto', 'cuotas'], meses);
        const total = sum(prog, 'monto'), cuotas = sum(prog, 'cuotas');
        const aviso = $('pr-aviso'); aviso.classList.add('hidden');
        const sinDatos = !t.tiene || total <= 0;

        if (!t.tiene) {
            aviso.textContent = 'Todavía no hay historial de cuotas vencidas en los últimos 24 meses para estimar la puntualidad de pago.'; aviso.classList.remove('hidden');
        } else if (t.global) {
            aviso.textContent = 'Con estos filtros no hay historial de pagos; la estimación usa el comportamiento de toda la caja.'; aviso.classList.remove('hidden');
        } else if (t.n < 30) {
            aviso.textContent = 'Hay pocas cuotas en el historial con estos filtros (' + nf.format(t.n) + '): la estimación puede no ser representativa.'; aviso.classList.remove('hidden');
        }

        fijar('pr1-v', money(total));
        fijar('pr1-s', nf.format(cuotas) + ' cuotas por vencer en los próximos ' + H + ' meses');
        if (!t.tiene) {
            ['pr2-v', 'pr3-v'].forEach(id => fijar(id, '—')); ['pr2-s', 'pr3-s'].forEach(id => fijar(id, ''));
        } else {
            fijar('pr2-v', money(total * (t.p + t.a)));
            fijar('pr2-s', pct(t.p * 100) + ' a tiempo + ' + pct(t.a * 100) + ' con atraso de hasta 30 días');
            fijar('pr3-v', money(total * t.m));
            fijar('pr3-s', pct(t.m * 100) + ' de lo programado, según ' + nf.format(t.n) + ' cuotas del historial');
        }
        fijar('pr-sub', 'Monto de las cuotas por vencer, repartido según la puntualidad histórica · ' + etqFiltros());

        const serie = prog.map(x => ({ mes: x.mes, prog: x.monto, p: x.monto * t.p, a: x.monto * t.a, m: x.monto * t.m }));
        const nombres = ['Entra a tiempo', 'Entra con atraso', 'En riesgo'], claves = ['p', 'a', 'm'], colores = [PAGO.puntual, PAGO.atrasado, PAGO.muy];
        dibujar('chProy', 'proy', base({
            chart: { type: 'bar', height: 340, stacked: true },
            series: nombres.map((n, i) => ({ name: n, data: serie.map(x => Math.round(x[claves[i]])) })), colors: colores,
            plotOptions: { bar: { borderRadius: 3, borderRadiusApplication: 'end', columnWidth: H <= 3 ? '30%' : (H <= 6 ? '48%' : '62%') } },
            stroke: { width: 2, colors: ['#ffffff'] },
            legend: { show: true, position: 'top', horizontalAlign: 'left' },
            xaxis: { categories: meses.map(mesCorto), labels: { rotate: 0, style: { fontSize: '12px', colors: INK2 } } },
            yaxis: { labels: { formatter: compact, style: { fontSize: '12px', colors: INK2 } } },
            tooltip: { shared: true, intersect: false, custom: ({ dataPointIndex: i }) => tip(mesCorto(serie[i].mes),
                nombres.map((n, k) => ({ color: colores[k], valor: money(serie[i][claves[k]]), nombre: n })).concat([{ color: AXIS, valor: money(serie[i].prog), nombre: 'Programado' }])) },
        }), !sinDatos);
        tabla('tb-proy', [{ k: 'mes', t: 'Mes', f: mesCorto }, { k: 'prog', t: 'Programado', f: money }, { k: 'p', t: 'A tiempo', f: money }, { k: 'a', t: 'Con atraso', f: money }, { k: 'm', t: 'En riesgo', f: money }], serie);

        // Saldo vencido acumulado si no se recupera nada de lo ya vencido
        const baseV = sum(f(D.cartera), 'saldo_vencido');
        let acum = baseV;
        const pts = [{ n: 'Hoy', v: baseV, d: 0 }].concat(serie.map(x => { acum += x.m; return { n: mesCorto(x.mes), v: acum, d: x.m }; }));
        fijar('pr-sub2', 'Parte de los ' + money(baseV) + ' vencidos hoy y suma cada mes lo que históricamente no se cobra en 30 días. Es el escenario sin acciones de cobranza.');
        dibujar('chProyMora', 'proy-mora', base({
            chart: { type: 'area', height: 260 },
            series: [{ name: 'Saldo vencido', data: pts.map(x => Math.round(x.v)) }], colors: [PAGO.muy],
            stroke: { width: 2, curve: 'straight' }, markers: { size: 4, strokeColors: '#ffffff', strokeWidth: 2 },
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.25, opacityTo: 0.02, stops: [0, 100] } },
            xaxis: { categories: pts.map(x => x.n), labels: { rotate: 0, style: { fontSize: '12px', colors: INK2 } } },
            yaxis: { min: 0, labels: { formatter: compact, style: { fontSize: '12px', colors: INK2 } } },
            tooltip: { shared: true, intersect: false, custom: ({ dataPointIndex: i }) => tip(pts[i].n,
                [{ color: PAGO.muy, valor: money(pts[i].v), nombre: 'Saldo vencido' }].concat(i ? [{ color: AXIS, valor: '+' + money(pts[i].d), nombre: 'Este mes' }] : [])) },
        }), !sinDatos);
    }

    /* ------------------------------------------------------------------ diagnóstico */
    function diagnostico() {
        const rows = f(D.puntualidad), meses = ventana(D.puntualidad);
        const s = meses.map(m => ({ mes: m, cuotas: 0, n_puntual: 0, n_atrasado: 0, n_muy_atrasado: 0 })), ix = new Map(s.map(o => [o.mes, o]));
        rows.forEach(r => { const o = ix.get(r.mes); if (o) ['cuotas', 'n_puntual', 'n_atrasado', 'n_muy_atrasado'].forEach(k => { o[k] += +r[k] || 0; }); });
        const c = sum(s, 'cuotas'), p = v => c ? pct(v / c * 100) : '—';
        fijar('dg-p', p(sum(s, 'n_puntual'))); fijar('dg-a', p(sum(s, 'n_atrasado'))); fijar('dg-m', p(sum(s, 'n_muy_atrasado')));
        fijar('dg-sub', nf.format(c) + ' cuotas exigibles · ' + etqFiltros() + ' · ' + etqPeriodo());
        const nombres = ['A tiempo', 'Atraso de 1 a 30 días', 'Más de 30 días o sin pagar'], campos = ['n_puntual', 'n_atrasado', 'n_muy_atrasado'], colores = [PAGO.puntual, PAGO.atrasado, PAGO.muy];
        dibujar('chPagos', 'pagos', base({
            chart: { type: 'bar', height: 300, stacked: true },
            series: nombres.map((n, i) => ({ name: n, data: s.map(x => x.cuotas ? Math.round(x[campos[i]] / x.cuotas * 1000) / 10 : 0) })), colors: colores,
            plotOptions: { bar: { borderRadius: 3, borderRadiusApplication: 'end', columnWidth: s.length <= 3 ? '14%' : (s.length <= 8 ? '38%' : '62%') } },
            stroke: { width: 2, colors: ['#ffffff'] },
            legend: { show: true, position: 'top', horizontalAlign: 'left' },
            xaxis: { categories: meses.map(mesCorto), tickAmount: meses.length > 14 ? 12 : undefined, labels: { rotate: 0, hideOverlappingLabels: true, style: { fontSize: '12px', colors: INK2 } } },
            yaxis: { min: 0, max: 100, tickAmount: 4, labels: { formatter: v => v + '%', style: { fontSize: '12px', colors: INK2 } } },
            tooltip: { shared: true, intersect: false, custom: ({ dataPointIndex: i }) => tip(mesCorto(s[i].mes), s[i].cuotas
                ? nombres.map((n, k) => ({ color: colores[k], valor: pct(s[i][campos[k]] / s[i].cuotas * 100) + ' (' + s[i][campos[k]] + ')', nombre: n }))
                : [{ color: AXIS, valor: '0', nombre: 'Sin cuotas exigibles' }]) },
        }), c > 0);

        // Riesgo de mora por crédito
        const lista = f(D.prediccion), alto = lista.filter(r => r.indice_riesgo >= 0.7).length, medio = lista.filter(r => r.indice_riesgo >= 0.4 && r.indice_riesgo < 0.7).length;
        const trunc = D.prediccion.length >= 100 ? '+' : '';
        fijar('dg-riesgo-n', alto + trunc + ' con riesgo alto · ' + medio + trunc + ' con riesgo medio');
        const w = D.factores || {};
        fijar('dg-riesgo-s', 'Índice de 0 a 100%: ' + Math.round((w.dias_mora_actual || 0) * 100) + '% por días de mora actual, ' + Math.round((w.historial_atrasos || 0) * 100)
            + '% por pagos pasados con atraso y ' + Math.round((w.carga_cuota_salario || 0) * 100) + '% por carga cuota/salario. Se muestran los 100 créditos de mayor riesgo.');
        const el = $('ls-indice'); el.replaceChildren();
        if (!lista.length) el.append(h('p', 'text-sm text-gray-500 py-6', 'Ningún crédito vigente con estos filtros.'));
        lista.slice(0, 10).forEach(r => {
            const v = Math.round(r.indice_riesgo * 100), nv = nivelRiesgo(v), nom = D.nombres[r.numero_socio] || r.numero_socio;
            const barra = h('div', 'h-1.5 rounded-full bg-gray-100'), rel = h('div', 'h-1.5 rounded-full'); rel.style.width = v + '%'; rel.style.background = nv.color; barra.append(rel);
            const sw = h('span', 'inline-block w-2.5 h-2.5 rounded-sm mr-1.5 align-middle'); sw.style.background = colorTipo(r.tipo_credito);
            el.append(h('div', 'flex flex-wrap items-center gap-x-6 gap-y-2 py-3 border-t border-gray-100 first:border-t-0', [
                h('div', 'flex-1 min-w-[190px]', [h('p', 'text-sm font-medium text-gray-900', nom), h('p', 'text-xs text-gray-500 mt-0.5', [sw, r.tipo_credito + ' · ' + r.numero_credito])]),
                h('div', 'w-36', [h('div', 'flex justify-between text-xs mb-1', [h('span', 'font-medium ' + nv.cls, [h('i', 'fas ' + nv.icono + ' mr-1'), nv.txt]), h('span', 'text-gray-700 vz-num', v + '%')]), barra]),
                h('div', 'text-xs text-gray-500 w-44', [h('p', null, 'Mora actual: ' + nf.format(r.dias_mora_actual) + ' días'), h('p', null, 'Pagos con atraso: ' + pct(r.historial_atrasos * 100)),
                    h('p', null, 'Cuota/salario: ' + (r.carga_cuota_salario === null ? '—' : pct(r.carga_cuota_salario * 100)))]),
                h('div', 'text-right w-28', [h('p', 'text-xs text-gray-500', 'Saldo del crédito'), h('p', 'text-sm font-semibold vz-num', r.monto_en_riesgo === null ? '—' : money(+r.monto_en_riesgo))]),
            ]));
        });

        // Segmentos de socios
        const seg = $('ls-segmentos'); seg.replaceChildren();
        const tot = D.segmentos.reduce((a, x) => a + x['tamaño'], 0), max = Math.max(1, ...D.segmentos.map(x => x['tamaño']));
        if (!D.segmentos.length) seg.append(h('p', 'text-sm text-gray-500 py-4', 'Todavía no hay segmentación publicada. Ejecuta php analytics/ejecutar.php modelos.'));
        D.segmentos.forEach(x => {
            const barra = h('div', 'h-2 rounded-full bg-gray-100'), rel = h('div', 'h-2 rounded-full'); rel.style.width = (x['tamaño'] / max * 100) + '%'; rel.style.background = PALETA[0]; barra.append(rel);
            seg.append(h('div', 'flex flex-wrap items-center gap-x-6 gap-y-1 py-3 border-t border-gray-100 first:border-t-0', [
                h('div', 'flex-1 min-w-[220px]', [h('p', 'text-sm font-medium text-gray-900', x.nombre), h('p', 'text-xs text-gray-500 mt-0.5', x.caracteristicas)]),
                h('div', 'w-48', [h('div', 'flex justify-between text-xs mb-1', [h('span', 'text-gray-700 vz-num', nf.format(x['tamaño']) + ' socios'), h('span', 'text-gray-500 vz-num', tot ? pct(x['tamaño'] / tot * 100) : '')]), barra]),
                h('div', 'text-right w-32', [h('p', 'text-xs text-gray-500', 'Ahorro promedio'), h('p', 'text-sm font-medium vz-num', x.saldo_promedio === null ? '—' : money(+x.saldo_promedio))]),
            ]));
        });
    }

    /* ------------------------------------------------------------------ control general */
    function llenarSelect(sel, valores, todos) {
        sel.replaceChildren(h('option', null, todos), ...valores.map(v => { const o = h('option', null, v); o.value = v; return o; }));
        sel.firstChild.value = '';
    }
    function sincronizar() {
        $('vz-periodo').querySelectorAll('button').forEach(b => b.setAttribute('aria-pressed', String(+b.dataset.p === S.periodo)));
        $('vz-horizonte').querySelectorAll('button').forEach(b => b.setAttribute('aria-pressed', String(+b.dataset.h === S.horizonte)));
        $('vz-metrica').querySelectorAll('button').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.m === S.metrica)));
        ['tipo', 'unidad'].forEach(d => { const s = $('vz-' + d); s.value = S[d]; s.classList.toggle('vz-activo', !!S[d]); });
        $('vz-limpiar').classList.toggle('hidden', !S.tipo && !S.unidad);
    }

    function render() {
        sincronizar();
        kpis();
        insights();
        if (S.tab === 'resumen') { principal(); moraTipo(); rangos(); listaRiesgo('ls-corta', 5); }
        if (S.tab === 'cartera') { carteraTipo(); moraUnidad(); plazos(); listaRiesgo('ls-larga', 15); }
        if (S.tab === 'ahorro') { ahorro(); }
        if (S.tab === 'proyeccion') { proyeccion(); }
        if (S.tab === 'diagnostico') { diagnostico(); }
    }

    function irA(tab) {
        S.tab = tab;
        document.querySelectorAll('[data-panel]').forEach(p => p.classList.toggle('hidden', p.dataset.panel !== tab));
        document.querySelectorAll('.vz-tab').forEach(b => b.setAttribute('aria-selected', String(b.dataset.tab === tab)));
        destruirTodo();       // los gráficos de una sección oculta no miden bien: se dibujan al mostrarla
        render();
    }

    llenarSelect($('vz-tipo'), TIPOS, 'Todos');
    llenarSelect($('vz-unidad'), UNIDADES, 'Todas');
    $('vz-periodo').addEventListener('click', e => { const b = e.target.closest('button'); if (b) { S.periodo = +b.dataset.p; render(); } });
    $('vz-metrica').addEventListener('click', e => { const b = e.target.closest('button'); if (b) { S.metrica = b.dataset.m; render(); } });
    $('vz-horizonte').addEventListener('click', e => { const b = e.target.closest('button'); if (b) { S.horizonte = +b.dataset.h; render(); } });
    $('vz-tipo').addEventListener('change', e => { S.tipo = e.target.value; render(); });
    $('vz-unidad').addEventListener('change', e => { S.unidad = e.target.value; render(); });
    $('vz-limpiar').addEventListener('click', () => { S.tipo = ''; S.unidad = ''; render(); });
    document.querySelectorAll('.vz-tab').forEach(b => b.addEventListener('click', () => irA(b.dataset.tab)));
    document.querySelectorAll('[data-ir]').forEach(b => b.addEventListener('click', () => irA(b.dataset.ir)));
    render();
})();
</script>
<?php endif; ?>
