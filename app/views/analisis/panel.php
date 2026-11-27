<?php
/**
 * Panel de analítica. Variables: $resultados (clave => filas), $generadoEn, $error
 * Los datos los calcula PySpark (carpeta analytics/) y se publican en analytics_resultados.
 */

$r = function ($clave) use ($resultados) {
    return $resultados[$clave] ?? [];
};
$suma = function ($filas, $campo) {
    return array_sum(array_map(fn($f) => (float)($f[$campo] ?? 0), $filas));
};

$fmt = function ($valor, $tipo) {
    if ($valor === null || $valor === '') {
        return '—';
    }
    switch ($tipo) {
        case 'money': return '$' . number_format((float)$valor, 2);
        case 'pct':   return number_format((float)$valor, 2) . '%';
        case 'int':   return number_format((float)$valor, 0);
        case 'num':   return number_format((float)$valor, 2);
        default:      return htmlspecialchars((string)$valor);
    }
};

// $cols: campo => [etiqueta, tipo]
$tabla = function (array $filas, array $cols, $limite = 15) use ($fmt) {
    if (!$filas) {
        return '<p class="text-sm text-gray-500 p-4">Sin datos.</p>';
    }
    $html = '<div class="overflow-x-auto"><table class="min-w-full text-sm"><thead class="bg-gray-50"><tr>';
    foreach ($cols as [$etiqueta, $tipo]) {
        $alin = $tipo === 'text' ? 'text-left' : 'text-right';
        $html .= '<th class="px-3 py-2 ' . $alin . ' font-medium text-gray-600">' . htmlspecialchars($etiqueta) . '</th>';
    }
    $html .= '</tr></thead><tbody class="divide-y divide-gray-100">';
    foreach (array_slice($filas, 0, $limite) as $fila) {
        $html .= '<tr>';
        foreach ($cols as $campo => [$etiqueta, $tipo]) {
            $alin = $tipo === 'text' ? 'text-left' : 'text-right';
            $html .= '<td class="px-3 py-2 ' . $alin . '">' . $fmt($fila[$campo] ?? null, $tipo) . '</td>';
        }
        $html .= '</tr>';
    }
    $html .= '</tbody></table></div>';
    if (count($filas) > $limite) {
        $html .= '<p class="text-xs text-gray-400 px-3 py-2">Mostrando ' . $limite . ' de ' . count($filas) . '.</p>';
    }
    return $html;
};

$tipoCred   = $r('mora_por_tipo_credito');
$cartera    = $suma($tipoCred, 'cartera');
$vencido    = $suma($tipoCred, 'saldo_vencido');
$morosidad  = $cartera > 0 ? $vencido / $cartera * 100 : 0;
$ahorroTot  = $suma($r('socios_ahorro_por_unidad'), 'ahorro_total');
$hayDatos   = !empty($resultados);

// Datos para las gráficas (se escapan para incrustarlos en <script>)
$js = fn($v) => json_encode($v, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
$col = fn($filas, $campo) => array_map(fn($f) => $f[$campo] ?? null, $filas);
?>
<div class="mb-6 flex flex-wrap items-center justify-between gap-2">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Panel de Analítica</h2>
        <p class="text-gray-600">
            Calculado con PySpark
            <?php if ($generadoEn): ?>
                · actualizado el <?= htmlspecialchars(date('d/m/Y H:i', strtotime($generadoEn))) ?>
            <?php endif; ?>
        </p>
    </div>
    <a href="<?= BASE_URL ?>/analisis" class="text-sm text-blue-600 hover:underline">
        <i class="fas fa-arrow-left mr-1"></i>Módulo de análisis
    </a>
</div>

<?php if ($error): ?>
<div class="mb-6 p-4 bg-red-100 border border-red-200 text-red-700 rounded-lg"><?= htmlspecialchars($error) ?></div>
<?php elseif (!$hayDatos): ?>
<div class="mb-6 p-6 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-lg">
    <p class="font-medium">Todavía no hay resultados publicados.</p>
    <p class="text-sm mt-1">Ejecuta en el servidor de análisis:</p>
    <pre class="mt-2 p-3 bg-white rounded text-sm overflow-x-auto">cd analytics
python run_all.py --publicar</pre>
    <p class="text-sm mt-2">Más detalles en <code>analytics/README.md</code>.</p>
</div>
<?php else: ?>

<!-- KPIs -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <p class="text-sm text-gray-500">Cartera vigente</p>
        <p class="text-2xl font-bold text-blue-600"><?= $fmt($cartera, 'money') ?></p>
    </div>
    <div class="bg-white rounded-lg shadow-sm p-6">
        <p class="text-sm text-gray-500">Saldo vencido</p>
        <p class="text-2xl font-bold text-red-600"><?= $fmt($vencido, 'money') ?></p>
    </div>
    <div class="bg-white rounded-lg shadow-sm p-6">
        <p class="text-sm text-gray-500">Índice de morosidad</p>
        <p class="text-2xl font-bold text-orange-600"><?= $fmt($morosidad, 'pct') ?></p>
    </div>
    <div class="bg-white rounded-lg shadow-sm p-6">
        <p class="text-sm text-gray-500">Ahorro total</p>
        <p class="text-2xl font-bold text-green-600"><?= $fmt($ahorroTot, 'money') ?></p>
    </div>
</div>

<div x-data="{ tab: 'mora' }">
    <div class="flex gap-2 mb-4 border-b border-gray-200">
        <?php foreach (['mora' => 'Mora y riesgo', 'ahorro' => 'Ahorro y socios', 'creditos' => 'Créditos y rentabilidad'] as $k => $t): ?>
        <button type="button" @click="tab = '<?= $k ?>'"
                :class="tab === '<?= $k ?>' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                class="px-4 py-2 font-medium"><?= $t ?></button>
        <?php endforeach; ?>
    </div>

    <!-- ===== MORA ===== -->
    <div x-show="tab === 'mora'" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Antigüedad de saldos vencidos</h3>
                <canvas id="chMoraRangos" height="200"></canvas>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Morosidad por tipo de crédito</h3>
                <canvas id="chMoraTipo" height="200"></canvas>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm">
            <h3 class="font-semibold text-gray-800 p-6 pb-2">Detalle por tipo de crédito</h3>
            <?= $tabla($tipoCred, [
                'tipo_credito' => ['Tipo', 'text'], 'creditos_vigentes' => ['Créditos', 'int'],
                'cartera' => ['Cartera', 'money'], 'creditos_en_mora' => ['En mora', 'int'],
                'saldo_vencido' => ['Saldo vencido', 'money'], 'indice_morosidad_pct' => ['Morosidad', 'pct'],
            ]) ?>
        </div>
        <div class="bg-white rounded-lg shadow-sm">
            <h3 class="font-semibold text-gray-800 p-6 pb-2">Morosidad por unidad de trabajo</h3>
            <?= $tabla($r('mora_por_unidad_trabajo'), [
                'unidad_trabajo' => ['Unidad', 'text'], 'creditos_vigentes' => ['Créditos', 'int'],
                'cartera' => ['Cartera', 'money'], 'saldo_vencido' => ['Saldo vencido', 'money'],
                'indice_morosidad_pct' => ['Morosidad', 'pct'],
            ]) ?>
        </div>
        <div class="bg-white rounded-lg shadow-sm">
            <h3 class="font-semibold text-gray-800 p-6 pb-1">Créditos de mayor riesgo</h3>
            <p class="text-xs text-gray-500 px-6 pb-2">Puntaje 0-100: 50 por días de mora, 30 por peso del saldo vencido, 20 por carga cuota/salario.</p>
            <?= $tabla($r('mora_top_riesgo'), [
                'numero_socio' => ['Socio', 'text'], 'numero_credito' => ['Crédito', 'text'],
                'dias_mora_max' => ['Días de mora', 'int'], 'saldo_vencido' => ['Saldo vencido', 'money'],
                'saldo_actual' => ['Saldo actual', 'money'], 'cuota_salario' => ['Cuota/salario', 'num'],
                'puntaje_riesgo' => ['Puntaje', 'num'],
            ], 25) ?>
        </div>
    </div>

    <!-- ===== AHORRO ===== -->
    <div x-show="tab === 'ahorro'" x-cloak class="space-y-6">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Evolución mensual del ahorro</h3>
            <canvas id="chAhorroMes" height="110"></canvas>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Origen de las aportaciones</h3>
                <canvas id="chAhorroOrigen" height="200"></canvas>
            </div>
            <div class="bg-white rounded-lg shadow-sm">
                <h3 class="font-semibold text-gray-800 p-6 pb-2">Retención de cuentas</h3>
                <?= $tabla($r('ahorro_retencion'), [
                    'actividad' => ['Actividad', 'text'], 'cuentas' => ['Cuentas', 'int'], 'saldo_total' => ['Saldo', 'money'],
                ]) ?>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm">
            <h3 class="font-semibold text-gray-800 p-6 pb-2">Ahorro por unidad de trabajo</h3>
            <?= $tabla($r('socios_ahorro_por_unidad'), [
                'unidad_trabajo' => ['Unidad', 'text'], 'socios' => ['Socios', 'int'],
                'ahorro_total' => ['Ahorro total', 'money'], 'ahorro_promedio' => ['Promedio', 'money'],
            ]) ?>
        </div>
        <div class="bg-white rounded-lg shadow-sm">
            <h3 class="font-semibold text-gray-800 p-6 pb-2">Perfil de los socios</h3>
            <?= $tabla($r('socios_perfil_demografico'), [
                'grupo_edad' => ['Edad', 'text'], 'genero' => ['Género', 'text'],
                'socios' => ['Socios', 'int'], 'salario_promedio' => ['Salario promedio', 'money'],
            ], 30) ?>
        </div>
    </div>

    <!-- ===== CRÉDITOS ===== -->
    <div x-show="tab === 'creditos'" x-cloak class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Colocación mensual</h3>
                <canvas id="chColocacion" height="200"></canvas>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Ingresos por cobranza</h3>
                <canvas id="chIngresos" height="200"></canvas>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm">
            <h3 class="font-semibold text-gray-800 p-6 pb-2">Aprobación y rechazo por tipo</h3>
            <?= $tabla($r('creditos_aprobacion_por_tipo'), [
                'tipo_credito' => ['Tipo', 'text'], 'resueltas' => ['Resueltas', 'int'], 'rechazadas' => ['Rechazadas', 'int'],
                'tasa_rechazo_pct' => ['Rechazo', 'pct'], 'dias_promedio_resolucion' => ['Días de resolución', 'num'],
            ]) ?>
        </div>
        <div class="bg-white rounded-lg shadow-sm">
            <h3 class="font-semibold text-gray-800 p-6 pb-2">Cartera por tipo</h3>
            <?= $tabla($r('creditos_cartera_por_tipo'), [
                'tipo_credito' => ['Tipo', 'text'], 'creditos' => ['Créditos', 'int'], 'ticket_promedio' => ['Ticket promedio', 'money'],
                'saldo_vigente' => ['Saldo vigente', 'money'], 'castigados' => ['Castigados', 'int'], 'liquidados' => ['Liquidados', 'int'],
            ]) ?>
        </div>
    </div>
</div>

<script>
(function () {
    const money = v => '$' + Number(v).toLocaleString('es-MX', { maximumFractionDigits: 0 });
    const colores = ['#3b82f6', '#ef4444', '#22c55e', '#f59e0b', '#8b5cf6', '#06b6d4'];
    const ejeDinero = { beginAtZero: true, ticks: { callback: money } };

    function grafica(id, config) {
        const el = document.getElementById(id);
        if (el && typeof Chart !== 'undefined') { new Chart(el, config); }
    }

    const rangos = <?= $js($r('mora_antiguedad_saldos')) ?>;
    grafica('chMoraRangos', {
        type: 'bar',
        data: { labels: rangos.map(x => x.rango_mora + ' días'),
                datasets: [{ label: 'Saldo vencido', data: rangos.map(x => x.saldo_vencido), backgroundColor: '#ef4444' }] },
        options: { plugins: { legend: { display: false } }, scales: { y: ejeDinero } }
    });

    const tipos = <?= $js($tipoCred) ?>;
    grafica('chMoraTipo', {
        type: 'bar',
        data: { labels: tipos.map(x => x.tipo_credito || 'Sin tipo'),
                datasets: [{ label: 'Morosidad %', data: tipos.map(x => x.indice_morosidad_pct), backgroundColor: '#f59e0b' }] },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { callback: v => v + '%' } } } }
    });

    const mes = <?= $js($r('ahorro_evolucion_mensual')) ?>;
    grafica('chAhorroMes', {
        type: 'line',
        data: { labels: mes.map(x => x.mes), datasets: [
            { label: 'Aportaciones', data: mes.map(x => x.aportacion), borderColor: '#22c55e', tension: .3 },
            { label: 'Retiros', data: mes.map(x => x.retiro), borderColor: '#ef4444', tension: .3 },
            { label: 'Flujo neto', data: mes.map(x => x.flujo_neto), borderColor: '#3b82f6', borderDash: [5, 5], tension: .3 }
        ] },
        options: { plugins: { legend: { position: 'bottom' } }, scales: { y: ejeDinero } }
    });

    const origen = <?= $js($r('ahorro_origen_aportaciones')) ?>;
    grafica('chAhorroOrigen', {
        type: 'doughnut',
        data: { labels: origen.map(x => x.origen),
                datasets: [{ data: origen.map(x => x.monto), backgroundColor: colores }] },
        options: { plugins: { legend: { position: 'bottom' } } }
    });

    const col = <?= $js($r('creditos_colocacion_mensual')) ?>;
    grafica('chColocacion', {
        type: 'bar',
        data: { labels: col.map(x => x.mes),
                datasets: [{ label: 'Monto colocado', data: col.map(x => x.monto_colocado), backgroundColor: '#3b82f6' }] },
        options: { plugins: { legend: { display: false } }, scales: { y: ejeDinero } }
    });

    const ing = <?= $js($r('creditos_ingresos_mensuales')) ?>;
    grafica('chIngresos', {
        type: 'bar',
        data: { labels: ing.map(x => x.mes), datasets: [
            { label: 'Capital', data: ing.map(x => x.capital_cobrado), backgroundColor: '#3b82f6' },
            { label: 'Intereses', data: ing.map(x => x.intereses_cobrados), backgroundColor: '#22c55e' },
            { label: 'Mora', data: ing.map(x => x.mora_cobrada), backgroundColor: '#ef4444' }
        ] },
        options: { plugins: { legend: { position: 'bottom' } },
                   scales: { x: { stacked: true }, y: Object.assign({ stacked: true }, ejeDinero) } }
    });
})();
</script>
<?php endif; ?>
