<?php
/**
 * Componente compartido: dibuja el resultado de uno de los 4 análisis de datos.
 *
 *   analisis_modelo($tipo, $resultado, $prefijo, $nombres = [])
 *
 * $prefijo evita ids de canvas repetidos si se dibuja más de un análisis en la misma página.
 * Requiere Chart.js (lo carga el layout principal).
 */

if (!function_exists('an_money')) {
    function an_money($v, $dec = 0) { return $v === null ? '—' : '$' . number_format((float)$v, $dec); }
    function an_num($v, $dec = 0) { return $v === null ? '—' : number_format((float)$v, $dec); }
    function an_e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
    function an_js($v) {
        return json_encode($v, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    }

    /** Semáforo de morosidad (%): menos de 5 verde, menos de 10 ámbar, desde 10 rojo. */
    function an_semaforo_mora($pct) {
        if ($pct < 5)  return ['verde', 'Sana', 'bg-green-100 text-green-800'];
        if ($pct < 10) return ['ambar', 'Atención', 'bg-yellow-100 text-yellow-800'];
        return ['rojo', 'Crítica', 'bg-red-100 text-red-800'];
    }

    /** Nivel de riesgo a partir del índice 0-1: desde 0.7 alto, desde 0.4 medio. */
    function an_nivel_riesgo($indice) {
        if ($indice >= 0.7) return ['Alto', 'bg-red-100 text-red-800', '#ef4444'];
        if ($indice >= 0.4) return ['Medio', 'bg-yellow-100 text-yellow-800', '#f59e0b'];
        return ['Bajo', 'bg-green-100 text-green-800', '#22c55e'];
    }

    function an_kpi($titulo, $valor, $color = 'blue', $nota = '') {
        $tonos = [
            'blue' => 'bg-blue-50 text-blue-700', 'green' => 'bg-green-50 text-green-700',
            'amber' => 'bg-yellow-50 text-yellow-700', 'red' => 'bg-red-50 text-red-700',
            'gray' => 'bg-gray-50 text-gray-700', 'purple' => 'bg-purple-50 text-purple-700',
        ];
        $t = $tonos[$color] ?? $tonos['blue'];
        return '<div class="rounded-xl p-4 ' . $t . '"><p class="text-xs uppercase tracking-wide opacity-75">' . an_e($titulo)
            . '</p><p class="text-2xl font-bold mt-1">' . $valor . '</p>'
            . ($nota !== '' ? '<p class="text-xs mt-1 opacity-75">' . $nota . '</p>' : '') . '</div>';
    }

    function analisis_modelo($tipo, $r, $p, $nombres = []) {
        $colores = ['#3b82f6', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4'];

        if (!empty($r['generado_en'])) {
            echo '<p class="text-xs text-gray-500 mb-4"><i class="fas fa-microchip mr-1"></i>Calculado el '
                . an_e(date('d/m/Y H:i', strtotime($r['generado_en']))) . '</p>';
        }

        /* ===================== COMPORTAMIENTO DE PAGO ===================== */
        if ($tipo === 'comportamiento_pago') {
            $m = $r['metricas'] ?? [];
            $tend = $r['tendencias'] ?? [];
            $tipos = $r['por_tipo_credito'] ?? [];
            if (!$m || !$tend) { echo '<p class="text-gray-500">No hay cuotas vencidas para analizar.</p>'; return; }
            if (!empty($r['periodo'])) {
                echo '<p class="text-sm text-blue-700 bg-blue-50 rounded-lg px-3 py-2 mb-4">Periodo: '
                    . an_e(($r['periodo']['desde'] ?? 'inicio') . ' a ' . ($r['periodo']['hasta'] ?? 'hoy')) . '</p>';
            }
            echo '<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">';
            echo an_kpi('Pagos puntuales', an_num($m['tasa_pago_puntual'], 1) . '%', 'green', 'En o antes del vencimiento');
            echo an_kpi('Atrasados 1-30 días', an_num($m['tasa_pago_atrasado'], 1) . '%', 'amber');
            echo an_kpi('Muy atrasados', an_num($m['tasa_pago_muy_atrasado'], 1) . '%', 'red', 'Más de 30 días o sin pagar');
            echo an_kpi('Atraso promedio', $m['promedio_dias_atraso'] === null ? '—' : an_num($m['promedio_dias_atraso'], 0) . ' días', 'gray', 'Solo cuotas con atraso');
            echo '</div>';
            echo '<div class="mb-6"><h4 class="font-semibold text-gray-700 mb-3">Puntualidad por mes de vencimiento</h4>'
                . '<div style="height:300px"><canvas id="' . $p . 'Tend"></canvas></div></div>';
            if ($tipos) {
                echo '<h4 class="font-semibold text-gray-700 mb-3">Por tipo de crédito</h4><div class="space-y-3">';
                foreach ($tipos as $t) {
                    echo '<div><div class="flex justify-between text-sm mb-1"><span class="font-medium text-gray-800">' . an_e($t['tipo_credito'])
                        . '</span><span class="text-gray-500">' . an_num($t['cuotas']) . ' cuotas</span></div>'
                        . '<div class="flex h-5 rounded-full overflow-hidden bg-gray-100">'
                        . '<div class="bg-green-500" style="width:' . (float)$t['puntual'] . '%" title="Puntual ' . (float)$t['puntual'] . '%"></div>'
                        . '<div class="bg-yellow-400" style="width:' . (float)$t['atrasado'] . '%" title="Atrasado ' . (float)$t['atrasado'] . '%"></div>'
                        . '<div class="bg-red-500" style="width:' . (float)$t['muy_atrasado'] . '%" title="Muy atrasado ' . (float)$t['muy_atrasado'] . '%"></div>'
                        . '</div></div>';
                }
                echo '</div>';
            }
            echo '<p class="text-xs text-gray-400 mt-4">Se evalúan solo las cuotas con vencimiento anterior a hoy.</p>';
            ?>
            <script>
            (function () {
                const t = <?= an_js($tend) ?>;
                const el = document.getElementById('<?= $p ?>Tend');
                if (!el || typeof Chart === 'undefined') return;
                new Chart(el, { type: 'bar',
                    data: { labels: t.map(x => x.mes), datasets: [
                        { label: 'Puntual', data: t.map(x => x.puntual), backgroundColor: '#22c55e' },
                        { label: 'Atrasado', data: t.map(x => x.atrasado), backgroundColor: '#facc15' },
                        { label: 'Muy atrasado', data: t.map(x => x.muy_atrasado), backgroundColor: '#ef4444' } ] },
                    options: { responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: c => c.dataset.label + ': ' + c.parsed.y + '%' } } },
                        scales: { x: { stacked: true }, y: { stacked: true, max: 100, ticks: { callback: v => v + '%' } } } } });
            })();
            </script>
            <?php
            return;
        }

        /* ===================== PREDICCION DE MOROSIDAD ===================== */
        if ($tipo === 'prediccion_morosidad') {
            // Los analisis guardados antes de la version actual traen "probabilidad" en lugar de "indice_riesgo"
            $lista = array_map(function ($s) {
                $s['indice_riesgo'] = $s['indice_riesgo'] ?? $s['probabilidad'] ?? 0;
                return $s;
            }, $r['socios_en_riesgo'] ?? []);
            $factores = $r['factores_riesgo'] ?? [];
            $umbral = $r['umbral_riesgo'] ?? null;
            $alto = count(array_filter($lista, fn($s) => $s['indice_riesgo'] >= 0.7));
            $medio = count(array_filter($lista, fn($s) => $s['indice_riesgo'] >= 0.4 && $s['indice_riesgo'] < 0.7));
            $monto = $r['total_monto_riesgo'] ?? array_sum(array_column($lista, 'monto_en_riesgo'));

            echo '<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">';
            echo an_kpi('Créditos listados', an_num(count($lista)), 'blue', $umbral !== null ? 'Índice desde ' . an_num($umbral * 100) . '%' : '');
            echo an_kpi('Riesgo alto', an_num($alto), 'red', 'Índice desde 70%');
            echo an_kpi('Riesgo medio', an_num($medio), 'amber', 'Índice 40% a 69%');
            echo an_kpi('Saldo en riesgo', an_money($monto), 'purple');
            echo '</div>';

            if ($factores) {
                $etq = ['dias_mora_actual' => 'Días de mora actual', 'historial_atrasos' => 'Historial de atrasos', 'carga_cuota_salario' => 'Carga cuota / salario'];
                echo '<div class="bg-gray-50 rounded-xl p-4 mb-6"><p class="text-sm font-medium text-gray-700 mb-3">Qué pesa en el índice</p><div class="grid grid-cols-1 md:grid-cols-3 gap-4">';
                foreach ($factores as $k => $peso) {
                    echo '<div><div class="flex justify-between text-sm mb-1"><span>' . an_e($etq[$k] ?? $k) . '</span><span class="font-medium">'
                        . an_num($peso * 100) . '%</span></div><div class="h-2 bg-gray-200 rounded-full"><div class="h-2 bg-blue-500 rounded-full" style="width:'
                        . (float)($peso * 100) . '%"></div></div></div>';
                }
                echo '</div></div>';
            }

            if (!$lista) { echo '<p class="text-gray-500 py-6 text-center">Ningún crédito alcanza ese índice de riesgo.</p>'; return; }
            echo '<div class="space-y-2">';
            foreach ($lista as $s) {
                [$nivel, $badge, $color] = an_nivel_riesgo($s['indice_riesgo']);
                $nombre = $nombres[$s['numero_socio']] ?? ($s['nombre'] ?? '');
                echo '<div class="flex flex-wrap items-center gap-x-6 gap-y-2 p-3 rounded-lg border border-gray-100 hover:bg-gray-50">'
                    . '<div class="flex-1 min-w-[180px]"><p class="font-medium text-gray-900">' . an_e($nombre !== '' ? $nombre : $s['numero_socio']) . '</p>'
                    . '<p class="text-xs text-gray-500">' . an_e($s['numero_socio']) . ' · ' . an_e($s['numero_credito']) . '</p></div>'
                    . '<div class="w-40"><div class="flex justify-between text-xs mb-1"><span class="px-2 rounded-full ' . $badge . '">' . $nivel . '</span><span class="font-semibold">'
                    . an_num($s['indice_riesgo'] * 100) . '%</span></div><div class="h-2 bg-gray-200 rounded-full"><div class="h-2 rounded-full" style="width:'
                    . (float)($s['indice_riesgo'] * 100) . '%;background:' . $color . '"></div></div></div>'
                    . '<div class="text-right text-sm w-28"><p class="text-gray-500 text-xs">Mora actual</p><p class="font-medium">'
                    . ((int)$s['dias_mora_actual'] > 0 ? an_num($s['dias_mora_actual']) . ' días' : 'Al corriente') . '</p></div>'
                    . '<div class="text-right text-sm w-32"><p class="text-gray-500 text-xs">Saldo</p><p class="font-semibold">' . an_money($s['monto_en_riesgo']) . '</p></div></div>';
            }
            echo '</div><p class="text-xs text-gray-400 mt-4">El índice es una regla explicable sobre el historial de pagos, no una probabilidad estadística.</p>';
            return;
        }

        /* ===================== SEGMENTACION DE SOCIOS ===================== */
        if ($tipo === 'segmentacion_socios') {
            $cl = $r['clusters'] ?? [];
            if (!$cl) { echo '<p class="text-gray-500">No hay socios para segmentar.</p>'; return; }
            $total = array_sum(array_column($cl, 'tamaño'));
            echo '<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">';
            echo '<div class="lg:col-span-1"><div style="height:260px"><canvas id="' . $p . 'Seg"></canvas></div></div>';
            echo '<div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">';
            foreach ($cl as $i => $c) {
                $color = $colores[$i % count($colores)];
                $pct = $total > 0 ? $c['tamaño'] / $total * 100 : 0;
                echo '<div class="rounded-xl border border-gray-100 p-4" style="border-left:4px solid ' . $color . '">'
                    . '<div class="flex justify-between items-start"><h5 class="font-semibold text-gray-900">' . an_e($c['nombre']) . '</h5>'
                    . '<span class="text-xs text-gray-500">' . an_num($pct, 1) . '%</span></div>'
                    . '<p class="text-xs text-gray-500 mb-3">' . an_e($c['caracteristicas']) . '</p>'
                    . '<p class="text-2xl font-bold" style="color:' . $color . '">' . an_num($c['tamaño']) . '<span class="text-sm font-normal text-gray-500"> socios</span></p>'
                    . '<p class="text-xs text-gray-600 mt-1">Ahorro promedio: <strong>' . an_money($c['saldo_promedio']) . '</strong></p></div>';
            }
            echo '</div></div><p class="text-xs text-gray-400 mt-4">Cada socio pertenece a un solo segmento, asignado por reglas en este orden de prioridad.</p>';
            ?>
            <script>
            (function () {
                const c = <?= an_js($cl) ?>, col = <?= an_js($colores) ?>;
                const el = document.getElementById('<?= $p ?>Seg');
                if (!el || typeof Chart === 'undefined') return;
                new Chart(el, { type: 'doughnut',
                    data: { labels: c.map(x => x.nombre), datasets: [{ data: c.map(x => x['tamaño']), backgroundColor: col }] },
                    options: { responsive: true, maintainAspectRatio: false, cutout: '62%', plugins: { legend: { position: 'bottom' } } } });
            })();
            </script>
            <?php
            return;
        }

        /* ===================== ANALISIS DE CARTERA ===================== */
        if ($tipo === 'analisis_cartera') {
            $s = $r['resumen'] ?? [];
            $plazos = $r['distribucion_plazos'] ?? [];
            if (!$s) { echo '<p class="text-gray-500">No hay cartera vigente.</p>'; return; }
            [$sem, $semTxt, $semBadge] = an_semaforo_mora((float)$s['indice_morosidad']);
            echo '<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">';
            echo an_kpi('Cartera total', an_money($s['cartera_total']), 'blue');
            echo an_kpi('Cartera al corriente', an_money($s['cartera_vigente']), 'green');
            echo an_kpi('Cartera vencida', an_money($s['cartera_vencida']), 'red');
            echo an_kpi('Morosidad', an_num($s['indice_morosidad'], 2) . '%', $sem === 'verde' ? 'green' : ($sem === 'ambar' ? 'amber' : 'red'), $semTxt);
            echo an_kpi('Tasa promedio', an_num($s['promedio_tasa_interes'], 2) . '%', 'gray', 'Mensual');
            echo '</div>';
            echo '<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">'
                . '<div><h4 class="font-semibold text-gray-700 mb-3">Estado de la cartera</h4><div style="height:240px"><canvas id="' . $p . 'Est"></canvas></div></div>'
                . '<div class="lg:col-span-2"><h4 class="font-semibold text-gray-700 mb-3">Saldo por plazo</h4><div style="height:240px"><canvas id="' . $p . 'Plz"></canvas></div></div></div>';
            echo '<p class="text-xs text-gray-400 mt-4">Cartera vencida: cuotas exigibles sin pagar de los créditos vigentes. Semáforo: sana menos de 5%, atención de 5% a 10%, crítica desde 10%.</p>';
            ?>
            <script>
            (function () {
                if (typeof Chart === 'undefined') return;
                const s = <?= an_js($s) ?>, plazos = <?= an_js($plazos) ?>;
                const dinero = v => '$' + Number(v).toLocaleString('es-MX', { maximumFractionDigits: 0 });
                const e1 = document.getElementById('<?= $p ?>Est');
                if (e1) new Chart(e1, { type: 'doughnut',
                    data: { labels: ['Al corriente', 'Vencida'], datasets: [{ data: [s.cartera_vigente, s.cartera_vencida], backgroundColor: ['#22c55e', '#ef4444'] }] },
                    options: { responsive: true, maintainAspectRatio: false, cutout: '62%', plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: c => c.label + ': ' + dinero(c.parsed) } } } } });
                const e2 = document.getElementById('<?= $p ?>Plz');
                if (e2) new Chart(e2, { type: 'bar',
                    data: { labels: plazos.map(x => x.plazo), datasets: [{ label: 'Saldo', data: plazos.map(x => x.monto), backgroundColor: '#3b82f6' }] },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false },
                        tooltip: { callbacks: { label: c => dinero(c.parsed.y) + ' · ' + plazos[c.dataIndex].cantidad + ' créditos' } } },
                        scales: { y: { beginAtZero: true, ticks: { callback: dinero } } } } });
            })();
            </script>
            <?php
            return;
        }

        echo '<pre class="bg-gray-50 p-4 rounded-lg overflow-x-auto text-sm">' . an_e(json_encode($r, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) . '</pre>';
    }
}
