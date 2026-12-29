<?php
/**
 * Contenido del informe CRM en PDF.
 * Recibe las mismas variables que la vista crm/index, más $financiero y $hayMetricas.
 */
$n = function ($v) { return number_format((float)$v); };
$m = function ($v) { return '$' . number_format((float)$v, 2); };
$sinMetricas = 'Sin datos';

$pdf = new SimplePdf($sitio . ' · Informe CRM · Documento confidencial');
$pdf->encabezado('Informe CRM', $sitio . ' · Generado el ' . date('d/m/Y H:i') . ' por ' . $usuario, $color);

$pdf->seccion('Resumen de clientes');
$pdf->indicadores([
    'Socios activos' => $n($stats['total_clientes']),
    'Nuevos este mes' => $n($actividadReciente['clientes_nuevos_mes']),
    'Bajas este mes' => $n($analisisRetencion['bajas_mes']),
    'Retención' => $analisisRetencion['tasa_retencion'] . '%',
    'Con actividad en 30 días' => $hayMetricas ? $n($stats['clientes_activos']) : $sinMetricas,
    'Valor de vida (LTV) promedio' => $hayMetricas ? $m($stats['ltv_promedio']) : $sinMetricas,
    'En riesgo alto' => $hayMetricas ? $n($stats['en_riesgo']) : $sinMetricas,
    'Clientes VIP' => $hayMetricas ? $n($stats['vip']) : $sinMetricas,
]);
if (!$hayMetricas) {
    $pdf->parrafo('Las métricas por cliente (actividad, LTV, riesgo y VIP) todavía no se han calculado. Use «Actualizar métricas» en el Informe CRM; requiere socios con aportaciones o pagos.', 9, '#92400e');
}

$pdf->seccion('Ahorro y cartera');
$pdf->indicadores([
    'Saldo total de ahorro' => $m($financiero['ahorro']),
    'Cuentas de ahorro activas' => $n($financiero['cuentas']),
    'Créditos activos' => $n($financiero['creditos']),
    'Saldo de cartera' => $m($financiero['cartera']),
    'Cartera vencida' => $m($financiero['vencido']),
    'Ticket promedio de crédito' => $m($analisisVentas['ticket_promedio']),
]);

$pdf->seccion('Movimientos de los últimos 30 días');
$pdf->tabla([['Tipo', 0.5], ['Operaciones', 0.2, 'der'], ['Importe', 0.3, 'der']],
    array_map(function ($f) use ($n, $m) { return [$f['tipo'], $n($f['cantidad']), $m($f['total'])]; }, $actividadReciente['por_tipo']));

$pdf->seccion('Créditos formalizados por mes (6 meses)');
$pdf->tabla([['Mes', 0.5], ['Créditos', 0.2, 'der'], ['Monto autorizado', 0.3, 'der']],
    array_map(function ($f) use ($n, $m) { return [$f['mes'], $n($f['cantidad']), $m($f['total'])]; }, $analisisVentas['creditos_por_mes']),
    'No hay créditos formalizados en los últimos 6 meses.');

$pdf->seccion('Productos de crédito con mayor colocación');
$pdf->tabla([['Producto', 0.5], ['Créditos', 0.2, 'der'], ['Monto autorizado', 0.3, 'der']],
    array_map(function ($f) use ($n, $m) { return [$f['nombre'], $n($f['cantidad']), $m($f['total'])]; }, $analisisVentas['top_tipos_credito']));

$pdf->seccion('Embudo de créditos');
$nombres = ['solicitudes' => 'En solicitud o revisión', 'autorizados' => 'Autorizados', 'formalizados' => 'Formalizados',
    'activos' => 'Activos', 'liquidados' => 'Liquidados', 'rechazados' => 'Rechazados'];
$barras = [];
foreach ($nombres as $k => $nombre) $barras[] = [$nombre, (int)$embudoConversion['embudo'][$k]];
$pdf->barras($barras);
$pdf->parrafo('Tasa de conversión (formalizados, activos y liquidados sobre todas las solicitudes): ' . $embudoConversion['tasa_conversion'] . '%.');

$pdf->seccion('Antigüedad de los socios activos');
$pdf->barras(array_map(function ($f) { return [$f['antiguedad'], (int)$f['cantidad']]; }, $analisisRetencion['por_antiguedad']),
    'Ningún socio activo tiene fecha de alta registrada.');

$pdf->seccion('Segmentos');
$pdf->barras(array_map(function ($f) { return [$f['nombre'], (int)$f['cantidad'], $f['color']]; }, $segmentacion),
    'No hay segmentos configurados.');
$pdf->tabla([['Segmento', 0.4], ['LTV total', 0.3, 'der'], ['LTV promedio', 0.3, 'der']],
    $hayMetricas ? array_map(function ($f) use ($m) { return [$f['nombre'], $m($f['ingresos_totales']), $m($f['promedio'])]; }, $rendimientoPorSegmento) : [],
    'El rendimiento por segmento requiere las métricas por cliente.');

$pdf->seccion('Clientes en riesgo');
$pdf->tabla([['No. socio', 0.14], ['Nombre', 0.34], ['Contacto', 0.28], ['Días inact.', 0.12, 'der'], ['LTV', 0.12, 'der']],
    array_map(function ($c) use ($n, $m) {
        return [$c['numero_socio'], $c['nombre'], $c['celular'] ?: $c['email'], $n($c['dias_sin_actividad']), $m($c['ltv'])];
    }, $clientesRiesgo),
    $hayMetricas ? 'Ningún cliente está en riesgo alto.' : 'Requiere las métricas por cliente.');

$pdf->seccion('Clientes VIP');
$pdf->tabla([['No. socio', 0.18], ['Nombre', 0.46], ['Transacciones', 0.16, 'der'], ['LTV', 0.2, 'der']],
    array_map(function ($c) use ($n, $m) { return [$c['numero_socio'], $c['nombre'], $n($c['frecuencia_transacciones']), $m($c['ltv'])]; }, $clientesVip),
    $hayMetricas ? 'No hay clientes marcados como VIP.' : 'Requiere las métricas por cliente.');

return $pdf->salida();
