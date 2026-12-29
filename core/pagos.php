<?php
/**
 * Aplicación de abonos a las cuotas de un crédito.
 * Una sola regla para todos los caminos de cobro:
 *  - Se cubre la cuota más antigua; en cada cuota primero el interés y luego el capital.
 *  - Si no alcanza, la cuota queda 'parcial' hasta completarse.
 *  - El excedente pasa a la siguiente cuota.
 */

/** Importe que falta por pagar de las cuotas abiertas de un crédito */
function saldoCuotas($db, $creditoId) {
    $fila = $db->fetch(
        "SELECT COALESCE(SUM(monto_total - COALESCE(monto_pagado, 0)), 0) as total
         FROM amortizacion WHERE credito_id = :id AND estatus <> 'pagado'",
        ['id' => $creditoId]
    );
    return round((float)$fila['total'], 2);
}

/**
 * Debe llamarse dentro de una transacción.
 *
 * @param array      $datos   origen, referencia, usuario_id, observaciones, fecha (Y-m-d)
 * @param array|null $cuotas  ids de cuotas a cubrir primero (por defecto, en orden)
 * @return array ['aplicado' => float, 'sobrante' => float, 'pagos' => ids de pagos_credito]
 */
function aplicarPagoCredito($db, $creditoId, $monto, array $datos = [], $cuotas = null) {
    $credito = $db->fetch("SELECT * FROM creditos WHERE id = :id", ['id' => $creditoId]);
    if (!$credito) {
        throw new Exception('Crédito no encontrado');
    }

    $abiertas = $db->fetchAll(
        "SELECT * FROM amortizacion WHERE credito_id = :id AND estatus <> 'pagado' ORDER BY numero_pago",
        ['id' => $creditoId]
    );
    if (!$abiertas) {
        // Sin cuotas abiertas no hay nada que aplicar; quien cobra decide qué hacer con el sobrante
        return ['aplicado' => 0.0, 'sobrante' => round((float)$monto, 2), 'pagos' => []];
    }
    if ($cuotas !== null) {
        // Las cuotas indicadas primero; las demás conservan su orden
        $primero = array_filter($abiertas, function ($c) use ($cuotas) { return in_array($c['id'], $cuotas); });
        $resto = array_filter($abiertas, function ($c) use ($cuotas) { return !in_array($c['id'], $cuotas); });
        $abiertas = array_merge($primero, $resto);
    }

    $fecha = $datos['fecha'] ?? date('Y-m-d');
    $restante = round((float)$monto, 2);
    $capitalTotal = 0;
    $completadas = 0;
    $pagos = [];
    $momento = $fecha . ' ' . date('H:i:s');

    foreach ($abiertas as $cuota) {
        if ($restante <= 0) break;

        $pagadoAntes = round((float)$cuota['monto_pagado'], 2);
        $falta = round($cuota['monto_total'] - $pagadoAntes, 2);
        $abono = min($restante, max(0, $falta));
        $pagadoAhora = round($pagadoAntes + $abono, 2);
        $completa = $pagadoAhora >= round((float)$cuota['monto_total'], 2);

        $interes = round(max(0, min($cuota['monto_interes'], $pagadoAhora) - $pagadoAntes), 2);
        $capital = round($abono - $interes, 2);

        $db->update('amortizacion', [
            'monto_pagado' => $pagadoAhora,
            'fecha_pago' => $fecha,
            'estatus' => $completa ? 'pagado' : 'parcial'
        ], 'id = :id', ['id' => $cuota['id']]);

        if ($abono > 0) {
            $pagos[] = $db->insert('pagos_credito', [
                'credito_id' => $creditoId,
                'amortizacion_id' => $cuota['id'],
                'monto' => $abono,
                'monto_capital' => $capital,
                'monto_interes' => $interes,
                'fecha_pago' => $momento,
                'origen' => $datos['origen'] ?? 'efectivo',
                'referencia' => $datos['referencia'] ?? null,
                'usuario_id' => $datos['usuario_id'] ?? null,
                'observaciones' => $datos['observaciones'] ?? null
            ]);
        }

        $capitalTotal += $capital;
        $restante = round($restante - $abono, 2);
        if ($completa) $completadas++;
    }

    $liquidado = saldoCuotas($db, $creditoId) <= 0;
    $cambios = [
        'saldo_actual' => $liquidado ? 0 : max(0, round($credito['saldo_actual'] - $capitalTotal, 2)),
        'pagos_realizados' => (int)$credito['pagos_realizados'] + $completadas
    ];
    if ($liquidado) {
        $cambios['estatus'] = 'liquidado';
        $cambios['fecha_ultimo_pago'] = $fecha;
    }
    $db->update('creditos', $cambios, 'id = :id', ['id' => $creditoId]);

    return ['aplicado' => round($monto - $restante, 2), 'sobrante' => $restante, 'pagos' => $pagos];
}
