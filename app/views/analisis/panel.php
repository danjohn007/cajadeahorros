<?php
/**
 * Panel de analítica. Variables: $resultados (clave => datos), $generadoEn, $nombres, $error
 * Los datos los calcula PySpark (carpeta analytics/) y se publican en analytics_resultados.
 */
require_once __DIR__ . '/_modelo.php';

$r = fn($clave) => $resultados[$clave] ?? [];
$suma = fn($filas, $campo) => array_sum(array_map(fn($f) => (float)($f[$campo] ?? 0), $filas));
$hayDatos = !empty($resultados);

// ---- Indicadores principales
$tipoCred  = $r('mora_por_tipo_credito');
$cartera   = $suma($tipoCred, 'cartera');
$vencido   = $suma($tipoCred, 'saldo_vencido');
$morosidad = $cartera > 0 ? $vencido / $cartera * 100 : 0;
[$semCol, $semTxt, $semBadge] = an_semaforo_mora($morosidad);
$ahorroTot = $suma($r('socios_ahorro_por_unidad'), 'ahorro_total');

/** Variación del último mes COMPLETO contra el anterior (ignora el mes en curso). */
$variacion = function (array $filas, string $campo) {
    $mesActual = date('Y-m');
    $filas = array_values(array_filter($filas, fn($f) => ($f['mes'] ?? '') < $mesActual));
    $n = count($filas);
    if ($n === 0) return [null, null, null];
    $ult = (float)($filas[$n - 1][$campo] ?? 0);
    $prev = $n > 1 ? (float)($filas[$n - 2][$campo] ?? 0) : null;
    $delta = ($prev !== null && $prev != 0) ? ($ult - $prev) / abs($prev) * 100 : null;
    return [$ult, $delta, $filas[$n - 1]['mes']];
};
[$colocUlt, $colocDelta, $colocMes]   = $variacion($r('creditos_colocacion_mensual'), 'monto_colocado');
[$ingUlt, $ingDelta, $ingMes]         = $variacion($r('creditos_ingresos_mensuales'), 'intereses_cobrados');
[$flujoUlt, $flujoDelta, $flujoMes]   = $variacion($r('ahorro_evolucion_mensual'), 'flujo_neto');

$mesTxt = function ($ym) {
    if (!$ym) return '';
    $m = ['01'=>'ene','02'=>'feb','03'=>'mar','04'=>'abr','05'=>'may','06'=>'jun','07'=>'jul','08'=>'ago','09'=>'sep','10'=>'oct','11'=>'nov','12'=>'dic'];
    return ($m[substr($ym, 5, 2)] ?? '') . ' ' . substr($ym, 0, 4);
};
$deltaHtml = function ($delta) {
    if ($delta === null) return '<span class="text-gray-400">sin comparativo</span>';
    $sube = $delta >= 0;
    return '<span class="' . ($sube ? 'text-green-600' : 'text-red-600') . '"><i class="fas fa-arrow-' . ($sube ? 'up' : 'down')
        . ' mr-1"></i>' . number_format(abs($delta), 1) . '%</span> <span class="text-gray-400">vs mes previo</span>';
};

// ---- Resumen ejecutivo (frases generadas con los datos)
$hallazgos = [];
if ($cartera > 0) {
    $hallazgos[] = [$semCol === 'verde' ? 'green' : ($semCol === 'ambar' ? 'yellow' : 'red'), 'fa-heart-pulse',
        'La morosidad de la cartera es <strong>' . number_format($morosidad, 1) . '%</strong> (' . mb_strtolower($semTxt) . '): '
        . an_money($vencido) . ' vencidos de ' . an_money($cartera) . '.'];
}
$rangos = $r('mora_antiguedad_saldos');
$totVenc = $suma($rangos, 'saldo_vencido');
foreach ($rangos as $g) {
    if ($g['rango_mora'] === '90+' && $totVenc > 0) {
        $p = $g['saldo_vencido'] / $totVenc * 100;
        $hallazgos[] = [$p >= 50 ? 'red' : 'yellow', 'fa-hourglass-half',
            'El <strong>' . number_format($p, 0) . '%</strong> del saldo vencido lleva más de 90 días sin pagarse' . ($p >= 50 ? ': conviene priorizar su cobranza.' : '.')];
    }
}
if (count($tipoCred) > 1) {
    $peor = $tipoCred[0];
    $hallazgos[] = ['blue', 'fa-layer-group', 'El tipo de crédito con mayor morosidad es <strong>' . an_e($peor['tipo_credito'] ?? 'Sin tipo')
        . '</strong> (' . number_format($peor['indice_morosidad_pct'], 1) . '%).'];
}
$unidades = $r('mora_por_unidad_trabajo');
if (count($unidades) > 1 && ($unidades[0]['indice_morosidad_pct'] ?? 0) > 0) {
    $hallazgos[] = ['blue', 'fa-building', 'La unidad de trabajo con más morosidad es <strong>' . an_e($unidades[0]['unidad_trabajo'])
        . '</strong> (' . number_format($unidades[0]['indice_morosidad_pct'], 1) . '%).'];
}
if ($flujoUlt !== null) {
    $hallazgos[] = [$flujoUlt >= 0 ? 'green' : 'red', 'fa-piggy-bank',
        'El ahorro tuvo un flujo neto de <strong>' . an_money($flujoUlt) . '</strong> en ' . $mesTxt($flujoMes) . '.'];
}
$riesgoAlto = count(array_filter($r('modelo_prediccion_morosidad')['socios_en_riesgo'] ?? [], fn($s) => $s['indice_riesgo'] >= 0.7));
if ($riesgoAlto > 0) {
    $hallazgos[] = ['red', 'fa-triangle-exclamation', '<strong>' . $riesgoAlto . '</strong> crédito' . ($riesgoAlto > 1 ? 's' : '')
        . ' con riesgo alto de caer o seguir en mora (índice desde 70%). Revisa la pestaña Diagnóstico.'];
}
$hallazgos = array_slice($hallazgos, 0, 6);
$tonos = ['green' => 'bg-green-50 text-green-800', 'yellow' => 'bg-yellow-50 text-yellow-800', 'red' => 'bg-red-50 text-red-800', 'blue' => 'bg-blue-50 text-blue-800'];

// ---- Tabla genérica
$tabla = function (array $filas, array $cols, $limite = 15) {
    if (!$filas) return '<p class="text-sm text-gray-500 p-4">Sin datos.</p>';
    $fmtCelda = function ($v, $tipo) {
        if ($v === null || $v === '') return '—';
        switch ($tipo) {
            case 'money': return an_money($v, 2);
            case 'pct':   return an_num($v, 2) . '%';
            case 'int':   return an_num($v);
            case 'num':   return an_num($v, 2);
            case 'mora':  [$c, $t, $b] = an_semaforo_mora((float)$v); return '<span class="px-2 py-0.5 rounded-full text-xs font-medium ' . $b . '">' . an_num($v, 1) . '%</span>';
            default:      return an_e($v);
        }
    };
    $h = '<div class="overflow-x-auto"><table class="min-w-full text-sm"><thead class="bg-gray-50"><tr>';
    foreach ($cols as [$et, $tipo]) {
        $h .= '<th class="px-3 py-2 ' . ($tipo === 'text' ? 'text-left' : 'text-right') . ' font-medium text-gray-600">' . an_e($et) . '</th>';
    }
    $h .= '</tr></thead><tbody class="divide-y divide-gray-100">';
    foreach (array_slice($filas, 0, $limite) as $f) {
        $h .= '<tr class="hover:bg-gray-50">';
        foreach ($cols as $campo => [$et, $tipo]) {
            $h .= '<td class="px-3 py-2 ' . ($tipo === 'text' ? 'text-left' : 'text-right') . '">' . $fmtCelda($f[$campo] ?? null, $tipo) . '</td>';
        }
        $h .= '</tr>';
    }
    $h .= '</tbody></table></div>';
    if (count($filas) > $limite) $h .= '<p class="text-xs text-gray-400 px-3 py-2">Mostrando ' . $limite . ' de ' . count($filas) . '.</p>';
    return $h;
};

$kpi = function ($icono, $color, $titulo, $valor, $pie) {
    return '<div class="bg-white rounded-xl shadow-sm p-5 flex items-start gap-4"><div class="w-11 h-11 rounded-full flex items-center justify-center '
        . $color . '"><i class="fas ' . $icono . '"></i></div><div class="min-w-0"><p class="text-xs uppercase tracking-wide text-gray-500">'
        . an_e($titulo) . '</p><p class="text-2xl font-bold text-gray-900 truncate">' . $valor . '</p><p class="text-xs mt-1">' . $pie . '</p></div></div>';
};
?>
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Panel de Analítica</h2>
        <p class="text-gray-600">
            Datos reales calculados con PySpark
            <?php if ($generadoEn): ?> · actualizado el <?= an_e(date('d/m/Y H:i', strtotime($generadoEn))) ?><?php endif; ?>
        </p>
    </div>
    <div class="flex items-center gap-3">
        <?php if ($hayDatos && !$error): ?>
        <label class="text-sm text-gray-600" for="periodo">Periodo de las gráficas</label>
        <select id="periodo" class="px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
            <option value="6">Últimos 6 meses</option>
            <option value="12" selected>Últimos 12 meses</option>
            <option value="0">Todo el historial</option>
        </select>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/analisis" class="text-sm text-blue-600 hover:underline"><i class="fas fa-arrow-left mr-1"></i>Módulo de análisis</a>
    </div>
</div>

<?php if ($error): ?>
<div class="mb-6 p-4 bg-red-100 border border-red-200 text-red-700 rounded-lg"><?= an_e($error) ?></div>
<?php elseif (!$hayDatos): ?>
<div class="mb-6 p-6 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-lg">
    <p class="font-medium">Todavía no hay resultados publicados.</p>
    <p class="text-sm mt-1">Ejecuta en el equipo donde corre PySpark:</p>
    <pre class="mt-2 p-3 bg-white rounded text-sm overflow-x-auto">cd analytics
python run_all.py --publicar</pre>
    <p class="text-sm mt-2">Más detalles en <code>analytics/README.md</code>.</p>
</div>
<?php else: ?>

<!-- Resumen ejecutivo -->
<?php if ($hallazgos): ?>
<div class="bg-white rounded-xl shadow-sm p-5 mb-6">
    <h3 class="font-semibold text-gray-800 mb-3"><i class="fas fa-lightbulb text-yellow-500 mr-2"></i>Lo más importante</h3>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
        <?php foreach ($hallazgos as [$tono, $ico, $texto]): ?>
        <div class="flex items-start gap-3 rounded-lg px-4 py-3 text-sm <?= $tonos[$tono] ?>">
            <i class="fas <?= $ico ?> mt-0.5"></i><p><?= $texto ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Indicadores -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">
    <?= $kpi('fa-sack-dollar', 'bg-blue-100 text-blue-600', 'Cartera vigente', an_money($cartera), '<span class="text-gray-400">Saldo de créditos activos</span>') ?>
    <?= $kpi('fa-triangle-exclamation', 'bg-red-100 text-red-600', 'Saldo vencido', an_money($vencido),
        '<span class="px-2 py-0.5 rounded-full font-medium ' . $semBadge . '">' . number_format($morosidad, 1) . '% · ' . $semTxt . '</span>') ?>
    <?= $kpi('fa-wallet', 'bg-green-100 text-green-600', 'Ahorro total', an_money($ahorroTot), '<span class="text-gray-400">Suma de saldos por unidad</span>') ?>
    <?= $kpi('fa-hand-holding-dollar', 'bg-purple-100 text-purple-600', 'Colocación ' . $mesTxt($colocMes), $colocUlt === null ? '—' : an_money($colocUlt), $deltaHtml($colocDelta)) ?>
    <?= $kpi('fa-percent', 'bg-yellow-100 text-yellow-600', 'Intereses cobrados ' . $mesTxt($ingMes), $ingUlt === null ? '—' : an_money($ingUlt), $deltaHtml($ingDelta)) ?>
    <?= $kpi('fa-piggy-bank', 'bg-cyan-100 text-cyan-600', 'Flujo neto de ahorro ' . $mesTxt($flujoMes), $flujoUlt === null ? '—' : an_money($flujoUlt), $deltaHtml($flujoDelta)) ?>
</div>

<div x-data="{ tab: 'mora' }">
    <div class="flex flex-wrap gap-1 mb-4 border-b border-gray-200">
        <?php foreach (['mora' => 'Mora y riesgo', 'ahorro' => 'Ahorro y socios', 'creditos' => 'Créditos y rentabilidad', 'diagnostico' => 'Diagnóstico'] as $k => $t): ?>
        <button type="button" @click="tab = '<?= $k ?>'"
                :class="tab === '<?= $k ?>' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                class="px-4 py-2 font-medium"><?= $t ?></button>
        <?php endforeach; ?>
    </div>

    <!-- ===== MORA ===== -->
    <div x-show="tab === 'mora'" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Antigüedad del saldo vencido</h3>
                <div style="height:260px"><canvas id="chMoraRangos"></canvas></div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Morosidad por tipo de crédito</h3>
                <div style="height:260px"><canvas id="chMoraTipo"></canvas></div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Cartera por tipo</h3>
                <div style="height:260px"><canvas id="chCarteraTipo"></canvas></div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm">
            <h3 class="font-semibold text-gray-800 p-6 pb-2">Detalle por tipo de crédito</h3>
            <?= $tabla($tipoCred, [
                'tipo_credito' => ['Tipo', 'text'], 'creditos_vigentes' => ['Créditos', 'int'], 'cartera' => ['Cartera', 'money'],
                'creditos_en_mora' => ['En mora', 'int'], 'saldo_vencido' => ['Saldo vencido', 'money'], 'indice_morosidad_pct' => ['Morosidad', 'mora'],
            ]) ?>
        </div>
        <div class="bg-white rounded-xl shadow-sm">
            <h3 class="font-semibold text-gray-800 p-6 pb-2">Morosidad por unidad de trabajo</h3>
            <?= $tabla($unidades, [
                'unidad_trabajo' => ['Unidad', 'text'], 'creditos_vigentes' => ['Créditos', 'int'], 'cartera' => ['Cartera', 'money'],
                'saldo_vencido' => ['Saldo vencido', 'money'], 'indice_morosidad_pct' => ['Morosidad', 'mora'],
            ]) ?>
        </div>
        <div class="bg-white rounded-xl shadow-sm">
            <h3 class="font-semibold text-gray-800 p-6 pb-1">Créditos de mayor riesgo</h3>
            <p class="text-xs text-gray-500 px-6 pb-3">Puntaje 0-100: 50 por días de mora, 30 por peso del saldo vencido y 20 por carga cuota/salario.</p>
            <div class="px-6 pb-6 space-y-2">
            <?php foreach (array_slice($r('mora_top_riesgo'), 0, 15) as $f):
                [$nivel, $badge, $color] = an_nivel_riesgo($f['puntaje_riesgo'] / 100);
                $nom = $nombres[$f['numero_socio']] ?? ''; ?>
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 p-3 rounded-lg border border-gray-100 hover:bg-gray-50">
                    <div class="flex-1 min-w-[180px]">
                        <p class="font-medium text-gray-900"><?= an_e($nom !== '' ? $nom : $f['numero_socio']) ?></p>
                        <p class="text-xs text-gray-500"><?= an_e($f['numero_socio']) ?> · <?= an_e($f['numero_credito']) ?></p>
                    </div>
                    <div class="w-40">
                        <div class="flex justify-between text-xs mb-1"><span class="px-2 rounded-full <?= $badge ?>"><?= $nivel ?></span><span class="font-semibold"><?= an_num($f['puntaje_riesgo']) ?>/100</span></div>
                        <div class="h-2 bg-gray-200 rounded-full"><div class="h-2 rounded-full" style="width:<?= (float)$f['puntaje_riesgo'] ?>%;background:<?= $color ?>"></div></div>
                    </div>
                    <div class="text-right text-sm w-28"><p class="text-gray-500 text-xs">Días de mora</p><p class="font-medium"><?= an_num($f['dias_mora_max']) ?></p></div>
                    <div class="text-right text-sm w-32"><p class="text-gray-500 text-xs">Saldo vencido</p><p class="font-semibold"><?= an_money($f['saldo_vencido']) ?></p></div>
                </div>
            <?php endforeach; ?>
            <?php if (!$r('mora_top_riesgo')): ?><p class="text-sm text-gray-500">Sin créditos en mora.</p><?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ===== AHORRO ===== -->
    <div x-show="tab === 'ahorro'" x-cloak class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Evolución mensual del ahorro</h3>
            <div style="height:300px"><canvas id="chAhorroMes"></canvas></div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Origen de las aportaciones</h3>
                <div style="height:240px"><canvas id="chAhorroOrigen"></canvas></div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Actividad de las cuentas</h3>
                <div style="height:240px"><canvas id="chRetencion"></canvas></div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Ahorro por unidad de trabajo</h3>
                <div style="height:240px"><canvas id="chAhorroUnidad"></canvas></div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm">
            <h3 class="font-semibold text-gray-800 p-6 pb-2">Ahorro por unidad de trabajo</h3>
            <?= $tabla($r('socios_ahorro_por_unidad'), [
                'unidad_trabajo' => ['Unidad', 'text'], 'socios' => ['Socios', 'int'], 'ahorro_total' => ['Ahorro total', 'money'], 'ahorro_promedio' => ['Promedio', 'money'],
            ]) ?>
        </div>
        <div class="bg-white rounded-xl shadow-sm">
            <h3 class="font-semibold text-gray-800 p-6 pb-2">Perfil de los socios</h3>
            <?= $tabla($r('socios_perfil_demografico'), [
                'grupo_edad' => ['Edad', 'text'], 'genero' => ['Género', 'text'], 'socios' => ['Socios', 'int'], 'salario_promedio' => ['Salario promedio', 'money'],
            ], 30) ?>
        </div>
    </div>

    <!-- ===== CREDITOS ===== -->
    <div x-show="tab === 'creditos'" x-cloak class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Colocación mensual</h3>
                <div style="height:280px"><canvas id="chColocacion"></canvas></div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Ingresos por cobranza</h3>
                <div style="height:280px"><canvas id="chIngresos"></canvas></div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm">
            <h3 class="font-semibold text-gray-800 p-6 pb-2">Aprobación y rechazo por tipo</h3>
            <?= $tabla($r('creditos_aprobacion_por_tipo'), [
                'tipo_credito' => ['Tipo', 'text'], 'resueltas' => ['Resueltas', 'int'], 'rechazadas' => ['Rechazadas', 'int'],
                'tasa_rechazo_pct' => ['Rechazo', 'pct'], 'dias_promedio_resolucion' => ['Días de resolución', 'num'],
            ]) ?>
        </div>
        <div class="bg-white rounded-xl shadow-sm">
            <h3 class="font-semibold text-gray-800 p-6 pb-2">Cartera por tipo</h3>
            <?= $tabla($r('creditos_cartera_por_tipo'), [
                'tipo_credito' => ['Tipo', 'text'], 'creditos' => ['Créditos', 'int'], 'ticket_promedio' => ['Ticket promedio', 'money'],
                'saldo_vigente' => ['Saldo vigente', 'money'], 'castigados' => ['Castigados', 'int'], 'liquidados' => ['Liquidados', 'int'],
            ]) ?>
        </div>
    </div>

    <!-- ===== DIAGNOSTICO (los 4 análisis) ===== -->
    <div x-show="tab === 'diagnostico'" x-cloak class="space-y-6">
        <?php
        $modelos = [
            'analisis_cartera' => ['Estado de la cartera', 'fa-chart-pie'],
            'comportamiento_pago' => ['Comportamiento de pago', 'fa-calendar-check'],
            'prediccion_morosidad' => ['Créditos con riesgo de mora', 'fa-triangle-exclamation'],
            'segmentacion_socios' => ['Segmentación de socios', 'fa-layer-group'],
        ];
        $alguno = false;
        foreach ($modelos as $tipoM => [$tituloM, $icoM]):
            $datosM = $r('modelo_' . $tipoM);
            if (!$datosM) continue;
            $alguno = true; ?>
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-800"><i class="fas <?= $icoM ?> text-blue-500 mr-2"></i><?= $tituloM ?></h3>
            </div>
            <?php analisis_modelo($tipoM, $datosM, 'dg' . $tipoM, $nombres); ?>
        </div>
        <?php endforeach; ?>
        <?php if (!$alguno): ?>
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-lg p-6 text-sm">
            Aún no se han publicado los análisis de diagnóstico. Ejecuta <code>python run_all.py --publicar modelos</code>.
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
(function () {
    if (typeof Chart === 'undefined') return;
    const dinero = v => '$' + Number(v).toLocaleString('es-MX', { maximumFractionDigits: 0 });
    const ejeDinero = { beginAtZero: true, ticks: { callback: dinero } };
    const colores = ['#3b82f6', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4'];
    const colorMora = p => p < 5 ? '#22c55e' : (p < 10 ? '#f59e0b' : '#ef4444');
    const base = { responsive: true, maintainAspectRatio: false };

    function crear(id, config) {
        const el = document.getElementById(id);
        return el ? new Chart(el, config) : null;
    }

    // ---- Mora
    const rangos = <?= an_js($rangos) ?>;
    const escala = { '1-30': '#facc15', '31-60': '#fb923c', '61-90': '#f97316', '90+': '#ef4444' };
    crear('chMoraRangos', { type: 'bar',
        data: { labels: rangos.map(x => x.rango_mora + ' días'),
                datasets: [{ data: rangos.map(x => x.saldo_vencido), backgroundColor: rangos.map(x => escala[x.rango_mora] || '#ef4444') }] },
        options: { ...base, plugins: { legend: { display: false } }, scales: { y: ejeDinero } } });

    const tipos = <?= an_js($tipoCred) ?>;
    crear('chMoraTipo', { type: 'bar',
        data: { labels: tipos.map(x => x.tipo_credito || 'Sin tipo'),
                datasets: [{ data: tipos.map(x => x.indice_morosidad_pct), backgroundColor: tipos.map(x => colorMora(x.indice_morosidad_pct)) }] },
        options: { ...base, plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => c.parsed.y + '% de morosidad' } } },
                   scales: { y: { beginAtZero: true, ticks: { callback: v => v + '%' } } } } });
    crear('chCarteraTipo', { type: 'doughnut',
        data: { labels: tipos.map(x => x.tipo_credito || 'Sin tipo'), datasets: [{ data: tipos.map(x => x.cartera), backgroundColor: colores }] },
        options: { ...base, cutout: '62%', plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: c => c.label + ': ' + dinero(c.parsed) } } } } });

    // ---- Ahorro (no depende del periodo)
    const origen = <?= an_js($r('ahorro_origen_aportaciones')) ?>;
    crear('chAhorroOrigen', { type: 'doughnut',
        data: { labels: origen.map(x => x.origen), datasets: [{ data: origen.map(x => x.monto), backgroundColor: colores }] },
        options: { ...base, cutout: '62%', plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: c => c.label + ': ' + dinero(c.parsed) } } } } });

    const ret = <?= an_js($r('ahorro_retencion')) ?>;
    const etqRet = { activo_6m: 'Con aportaciones (6 meses)', inactivo_6m_o_mas: 'Sin aportar 6+ meses', sin_aportaciones: 'Nunca han aportado' };
    const colRet = { activo_6m: '#22c55e', inactivo_6m_o_mas: '#f59e0b', sin_aportaciones: '#9ca3af' };
    crear('chRetencion', { type: 'doughnut',
        data: { labels: ret.map(x => etqRet[x.actividad] || x.actividad), datasets: [{ data: ret.map(x => x.cuentas), backgroundColor: ret.map(x => colRet[x.actividad] || '#3b82f6') }] },
        options: { ...base, cutout: '62%', plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: c => c.label + ': ' + c.parsed + ' cuentas' } } } } });

    const uni = <?= an_js($r('socios_ahorro_por_unidad')) ?>;
    crear('chAhorroUnidad', { type: 'bar',
        data: { labels: uni.map(x => x.unidad_trabajo), datasets: [{ data: uni.map(x => x.ahorro_total), backgroundColor: '#3b82f6' }] },
        options: { ...base, indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: ejeDinero } } });

    // ---- Series de tiempo: se reajustan con el selector de periodo
    const series = [];
    function serie(id, filas, armar, tipo, opciones) {
        const ch = crear(id, { type: tipo, data: armar(filas), options: opciones });
        if (ch) series.push({ ch, filas, armar });
    }
    const flujo = <?= an_js($r('ahorro_evolucion_mensual')) ?>;
    serie('chAhorroMes', flujo, f => ({ labels: f.map(x => x.mes), datasets: [
        { type: 'bar', label: 'Aportaciones', data: f.map(x => x.aportacion), backgroundColor: '#86efac' },
        { type: 'bar', label: 'Retiros', data: f.map(x => -x.retiro), backgroundColor: '#fca5a5' },
        { type: 'line', label: 'Flujo neto', data: f.map(x => x.flujo_neto), borderColor: '#2563eb', backgroundColor: '#2563eb', tension: .3 } ] }),
        'bar', { ...base, plugins: { legend: { position: 'bottom' } }, scales: { y: { ticks: { callback: dinero } } } });

    const coloc = <?= an_js($r('creditos_colocacion_mensual')) ?>;
    serie('chColocacion', coloc, f => ({ labels: f.map(x => x.mes), datasets: [
        { type: 'bar', label: 'Monto colocado', data: f.map(x => x.monto_colocado), backgroundColor: '#3b82f6', yAxisID: 'y' },
        { type: 'line', label: 'Créditos', data: f.map(x => x.creditos), borderColor: '#f59e0b', backgroundColor: '#f59e0b', yAxisID: 'y2', tension: .3 } ] }),
        'bar', { ...base, plugins: { legend: { position: 'bottom' } },
                 scales: { y: ejeDinero, y2: { position: 'right', beginAtZero: true, grid: { drawOnChartArea: false }, ticks: { precision: 0 } } } });

    const ing = <?= an_js($r('creditos_ingresos_mensuales')) ?>;
    serie('chIngresos', ing, f => ({ labels: f.map(x => x.mes), datasets: [
        { label: 'Capital', data: f.map(x => x.capital_cobrado), backgroundColor: '#3b82f6' },
        { label: 'Intereses', data: f.map(x => x.intereses_cobrados), backgroundColor: '#22c55e' },
        { label: 'Mora', data: f.map(x => x.mora_cobrada), backgroundColor: '#ef4444' } ] }),
        'bar', { ...base, plugins: { legend: { position: 'bottom' } }, scales: { x: { stacked: true }, y: { stacked: true, ...ejeDinero } } });

    const selector = document.getElementById('periodo');
    function aplicarPeriodo() {
        const n = parseInt(selector.value, 10);
        series.forEach(s => {
            s.ch.data = s.armar(n > 0 ? s.filas.slice(-n) : s.filas);
            s.ch.update();
        });
    }
    if (selector) { selector.addEventListener('change', aplicarPeriodo); aplicarPeriodo(); }
})();
</script>
<?php endif; ?>
