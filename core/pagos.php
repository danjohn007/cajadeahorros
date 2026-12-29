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

/** Métodos de pago que admite pagos_credito.origen y se pueden elegir en ventanilla */
const ORIGENES_PAGO = ['efectivo', 'transferencia', 'spei', 'deposito', 'cheque', 'tarjeta_debito', 'tarjeta_credito', 'nomina', 'ventanilla'];

/** Bloquea el crédito hasta el fin de la transacción, para que dos operaciones no se pisen */
function bloquearCredito($db, $creditoId) {
    $db->query("UPDATE creditos SET saldo_actual = saldo_actual WHERE id = :id", ['id' => $creditoId]);
    $credito = $db->fetch("SELECT * FROM creditos WHERE id = :id", ['id' => $creditoId]);
    if (!$credito || !in_array($credito['estatus'], ['activo', 'formalizado'])) {
        throw new Exception('El crédito no existe o no está vigente');
    }
    return $credito;
}

/**
 * Lo que falta de las cuotas abiertas. El interés solo se cobra en las cuotas que ya
 * vencieron o vencen en la fecha indicada; el interés de cuotas futuras no se cobra.
 */
function situacionCredito($db, $creditoId, $hoy = null) {
    $hoy = $hoy ?: date('Y-m-d');
    $cuotas = $db->fetchAll(
        "SELECT * FROM amortizacion WHERE credito_id = :id AND estatus <> 'pagado' ORDER BY numero_pago",
        ['id' => $creditoId]
    );
    $s = ['cuotas' => [], 'capital' => 0, 'interes' => 0, 'interes_futuro' => 0, 'atrasadas' => 0];
    foreach ($cuotas as $c) {
        $pagado = round((float)$c['monto_pagado'], 2);
        // Igual que en los abonos: lo pagado de una cuota cubre primero su interés
        $c['interes_pagado'] = min(round((float)$c['monto_interes'], 2), $pagado);
        $c['capital_pendiente'] = round(max(0, $c['monto_capital'] - ($pagado - $c['interes_pagado'])), 2);
        $interesPendiente = round(max(0, $c['monto_interes'] - $c['interes_pagado']), 2);
        $exigible = $c['fecha_vencimiento'] <= $hoy;
        $c['interes_a_cobrar'] = $exigible ? $interesPendiente : 0.0;

        $s['capital'] = round($s['capital'] + $c['capital_pendiente'], 2);
        $s['interes'] = round($s['interes'] + $c['interes_a_cobrar'], 2);
        if (!$exigible) $s['interes_futuro'] = round($s['interes_futuro'] + $interesPendiente, 2);
        if ($exigible || $pagado > 0) $s['atrasadas']++;
        $s['cuotas'][] = $c;
    }
    return $s;
}

/**
 * Liquida todo el crédito. Debe llamarse dentro de una transacción.
 *
 * @param array $datos origen, referencia, usuario_id, observaciones, fecha, total_esperado
 * @return array ['id' => liquidación, 'total' => cobrado, 'pagos' => ids de pagos_credito]
 */
function liquidarCredito($db, $creditoId, $descuento, array $datos) {
    bloquearCredito($db, $creditoId);
    $fecha = $datos['fecha'] ?? date('Y-m-d');
    $s = situacionCredito($db, $creditoId, $fecha);
    if (!$s['cuotas']) {
        throw new Exception('El crédito no tiene cuotas por pagar');
    }
    $deuda = round($s['capital'] + $s['interes'], 2);
    $descuento = round((float)$descuento, 2);
    if ($descuento < 0 || $descuento > $deuda) {
        throw new Exception('El descuento debe estar entre $0.00 y el adeudo');
    }
    $total = round($deuda - $descuento, 2);
    if (isset($datos['total_esperado']) && abs($total - round((float)$datos['total_esperado'], 2)) > 0.005) {
        throw new Exception('El importe cambió a $' . number_format($total, 2) . '. Revísalo y confirma de nuevo.');
    }

    // El descuento se aplica primero al interés y después al capital de las últimas cuotas
    $cuotas = $s['cuotas'];
    $quita = $descuento;
    foreach ($cuotas as $i => $c) {
        $q = min($quita, $c['interes_a_cobrar']);
        $cuotas[$i]['interes_a_cobrar'] = round($c['interes_a_cobrar'] - $q, 2);
        $quita = round($quita - $q, 2);
    }
    for ($i = count($cuotas) - 1; $i >= 0; $i--) {
        $q = min($quita, $cuotas[$i]['capital_pendiente']);
        $cuotas[$i]['capital_cobrado'] = round($cuotas[$i]['capital_pendiente'] - $q, 2);
        $quita = round($quita - $q, 2);
    }

    $momento = $fecha . ' ' . date('H:i:s');
    $pagos = [];
    foreach ($cuotas as $c) {
        $capital = $c['capital_cobrado'];
        $interes = $c['interes_a_cobrar'];
        $abono = round($capital + $interes, 2);
        $interesFinal = round($c['interes_pagado'] + $interes, 2);
        // La cuota queda con el interés realmente cobrado, sin saldos fantasma
        $db->update('amortizacion', [
            'monto_interes' => $interesFinal,
            'monto_total' => round($c['monto_capital'] + $interesFinal, 2),
            'monto_pagado' => round((float)$c['monto_pagado'] + $abono, 2),
            'fecha_pago' => $fecha,
            'estatus' => 'pagado'
        ], 'id = :id', ['id' => $c['id']]);

        if ($abono > 0) {
            $pagos[] = $db->insert('pagos_credito', [
                'credito_id' => $creditoId,
                'amortizacion_id' => $c['id'],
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
    }

    $credito = $db->fetch("SELECT pagos_realizados FROM creditos WHERE id = :id", ['id' => $creditoId]);
    $db->update('creditos', [
        'estatus' => 'liquidado',
        'saldo_actual' => 0,
        'pagos_realizados' => (int)$credito['pagos_realizados'] + count($cuotas),
        'fecha_ultimo_pago' => $fecha
    ], 'id = :id', ['id' => $creditoId]);

    $id = $db->insert('liquidaciones_credito', [
        'credito_id' => $creditoId,
        'tipo' => 'total',
        'fecha_liquidacion' => $fecha,
        'saldo_capital' => $s['capital'],
        'intereses_pendientes' => $s['interes'],
        'total_liquidado' => $total,
        'descuento' => $descuento,
        'usuario_id' => $datos['usuario_id'] ?? null,
        'observaciones' => $datos['observaciones'] ?? null
    ]);

    return ['id' => $id, 'total' => $total, 'pagos' => $pagos];
}

/**
 * Nueva tabla tras abonar a capital: misma cuota y mismas fechas, menos pagos.
 * La tasa por periodo se toma de la propia tabla, porque creditos.tasa_interes
 * no siempre está capturada como tasa mensual.
 */
function planTrasAbono(array $situacion, $monto) {
    if (!$situacion['cuotas']) {
        throw new Exception('El crédito no tiene cuotas por pagar');
    }
    if ($situacion['atrasadas'] > 0) {
        throw new Exception('Antes de abonar a capital hay que cubrir las cuotas vencidas o pagadas a medias');
    }
    $monto = round((float)$monto, 2);
    if ($monto <= 0) {
        throw new Exception('Captura un importe mayor a cero');
    }
    // Los centavos de redondeo no cuentan: debe quedar capital de verdad por pagar
    if ($monto > $situacion['capital'] - 1) {
        throw new Exception('El importe cubre todo el capital: usa la liquidación total');
    }

    $cuotas = $situacion['cuotas'];
    $capital = $situacion['capital'];
    $tasa = $cuotas[0]['monto_interes'] / $capital;
    if (count($cuotas) > 1) {
        // Solo se recalculan tablas de saldos insolutos (como las que genera el sistema)
        $esperado = ($capital - $cuotas[0]['monto_capital']) * $tasa;
        if (abs($esperado - $cuotas[1]['monto_interes']) > 1) {
            throw new Exception('La tabla de este crédito no es de saldos insolutos y no se puede recalcular automáticamente');
        }
    }

    $cuota = (float)$cuotas[0]['monto_total'];
    $saldo = round($capital - $monto, 2);
    $nuevas = [];
    $sobran = [];
    $interesNuevo = 0;
    $ultima = count($cuotas) - 1;
    foreach ($cuotas as $i => $c) {
        if ($saldo <= 0) {
            $sobran[] = $c['id'];
            continue;
        }
        $interes = round($saldo * $tasa, 2);
        $abono = round($cuota - $interes, 2);
        if ($abono >= $saldo || $i === $ultima) $abono = $saldo;
        $saldo = round($saldo - $abono, 2);
        $interesNuevo = round($interesNuevo + $interes, 2);
        $nuevas[] = ['id' => $c['id'], 'numero_pago' => $c['numero_pago'], 'fecha_vencimiento' => $c['fecha_vencimiento'],
                     'monto_capital' => $abono, 'monto_interes' => $interes,
                     'monto_total' => round($abono + $interes, 2), 'saldo_restante' => $saldo];
    }

    return [
        'monto' => $monto,
        'capital_antes' => $capital,
        'capital_despues' => round($capital - $monto, 2),
        'cuotas' => $nuevas,
        'eliminar' => $sobran,
        'ahorro_interes' => round($situacion['interes_futuro'] - $interesNuevo, 2)
    ];
}

/**
 * Abono anticipado a capital. Debe llamarse dentro de una transacción.
 *
 * @param array $datos origen, referencia, usuario_id, observaciones, fecha
 */
function abonarCapital($db, $creditoId, $monto, array $datos) {
    $credito = bloquearCredito($db, $creditoId);
    $fecha = $datos['fecha'] ?? date('Y-m-d');
    $situacion = situacionCredito($db, $creditoId, $fecha);
    // Si el capital ya no es el que se mostró (p. ej. se envió dos veces), no se aplica
    if (isset($datos['capital_esperado']) && abs($situacion['capital'] - (float)$datos['capital_esperado']) > 0.005) {
        throw new Exception('El saldo del crédito cambió. Revisa el cálculo y confirma de nuevo.');
    }
    $plan = planTrasAbono($situacion, $monto);

    foreach ($plan['cuotas'] as $c) {
        $db->update('amortizacion', [
            'monto_capital' => $c['monto_capital'],
            'monto_interes' => $c['monto_interes'],
            'monto_total' => $c['monto_total'],
            'saldo_restante' => $c['saldo_restante']
        ], 'id = :id', ['id' => $c['id']]);
    }
    foreach ($plan['eliminar'] as $cuotaId) {
        $db->delete('amortizacion', 'id = :id', ['id' => $cuotaId]);
    }

    $pago = $db->insert('pagos_credito', [
        'credito_id' => $creditoId,
        'amortizacion_id' => null,
        'monto' => $plan['monto'],
        'monto_capital' => $plan['monto'],
        'monto_interes' => 0,
        'fecha_pago' => $fecha . ' ' . date('H:i:s'),
        'origen' => $datos['origen'] ?? 'efectivo',
        'referencia' => $datos['referencia'] ?? null,
        'usuario_id' => $datos['usuario_id'] ?? null,
        'observaciones' => $datos['observaciones'] ?? null
    ]);

    $plazoAntes = (int)$credito['plazo_meses'];
    $plazo = $plazoAntes - count($plan['eliminar']);
    $db->update('creditos', [
        'saldo_actual' => max(0, round($credito['saldo_actual'] - $plan['monto'], 2)),
        'plazo_meses' => $plazo
    ], 'id = :id', ['id' => $creditoId]);

    $nota = trim(($datos['observaciones'] ?? '') . "\nAbono a capital. Plazo: {$plazoAntes} a {$plazo} pagos.");
    $id = $db->insert('liquidaciones_credito', [
        'credito_id' => $creditoId,
        'tipo' => 'parcial',
        'fecha_liquidacion' => $fecha,
        'saldo_capital' => $plan['capital_antes'],
        'intereses_pendientes' => 0,
        'total_liquidado' => $plan['monto'],
        'descuento' => 0,
        'usuario_id' => $datos['usuario_id'] ?? null,
        'observaciones' => $nota
    ]);

    return ['id' => $id, 'total' => $plan['monto'], 'pagos' => [$pago]];
}

/** Ejecuta el formulario de prepago o liquidación en una sola transacción */
function operarPrepago($db, array $post, $usuarioId, $puedeDescontar) {
    $creditoId = (int)($post['credito_id'] ?? 0);
    $origen = $post['origen'] ?? '';
    if (!$creditoId || !in_array($origen, ORIGENES_PAGO)) {
        throw new Exception('Elige el crédito y la forma de pago');
    }
    $datos = [
        'origen' => $origen,
        'referencia' => trim($post['referencia'] ?? '') ?: null,
        'observaciones' => trim($post['observaciones'] ?? '') ?: null,
        'usuario_id' => $usuarioId
    ];
    $db->beginTransaction();
    try {
        if (($post['operacion'] ?? '') === 'abono') {
            if (isset($post['capital_esperado'])) $datos['capital_esperado'] = $post['capital_esperado'];
            $r = abonarCapital($db, $creditoId, $post['monto'] ?? 0, $datos);
        } else {
            $descuento = $puedeDescontar ? ($post['descuento'] ?? 0) : 0;
            if ($puedeDescontar && (float)$descuento != 0 && !$datos['observaciones']) {
                throw new Exception('Escribe en observaciones el motivo del descuento');
            }
            if (isset($post['total_esperado'])) {
                // El total mostrado en pantalla es antes del descuento
                $datos['total_esperado'] = round((float)$post['total_esperado'] - (float)$descuento, 2);
            }
            $r = liquidarCredito($db, $creditoId, $descuento, $datos);
        }
        $db->commit();
    } catch (Exception $e) {
        $db->rollBack();
        throw $e;
    }
    return $r;
}

/** Crédito vigente por su número, con los datos del socio */
function buscarCreditoVigente($db, $numero) {
    return $db->fetch(
        "SELECT c.*, s.numero_socio, s.nombre, s.apellido_paterno, s.apellido_materno
         FROM creditos c
         JOIN socios s ON c.socio_id = s.id
         WHERE c.numero_credito = :numero AND c.estatus IN ('activo', 'formalizado')",
        ['numero' => trim((string)$numero)]
    );
}

/** Créditos vigentes para sugerir en el buscador */
function creditosVigentes($db) {
    return $db->fetchAll(
        "SELECT c.numero_credito, s.nombre, s.apellido_paterno
         FROM creditos c
         JOIN socios s ON c.socio_id = s.id
         WHERE c.estatus IN ('activo', 'formalizado')
         ORDER BY c.numero_credito
         LIMIT 1000"
    );
}

/** Cuotas vencidas de un crédito: cuánto se debe y los días de la más antigua */
function atrasoCredito($db, $creditoId, $hoy = null) {
    $hoy = $hoy ?: date('Y-m-d');
    $fila = $db->fetch(
        "SELECT COALESCE(SUM(monto_total - COALESCE(monto_pagado, 0)), 0) as saldo, MIN(fecha_vencimiento) as desde
         FROM amortizacion
         WHERE credito_id = :id AND estatus <> 'pagado' AND fecha_vencimiento < :hoy",
        ['id' => $creditoId, 'hoy' => $hoy]
    );
    return [
        'saldo' => round((float)$fila['saldo'], 2),
        'dias' => $fila['desde'] ? (int)round((strtotime($hoy) - strtotime($fila['desde'])) / 86400) : 0
    ];
}

/**
 * Pasa un crédito de la cartera vigente a la vencida o de regreso.
 * Debe llamarse dentro de una transacción.
 */
function traspasarCartera($db, $creditoId, $motivo, $usuarioId) {
    $credito = bloquearCredito($db, $creditoId);
    $motivo = trim((string)$motivo);
    if ($motivo === '') {
        throw new Exception('Escribe el motivo del traspaso');
    }
    $destino = ($credito['tipo_cartera'] ?? 'vigente') === 'vencida' ? 'vigente' : 'vencida';
    $tipo = $destino === 'vencida' ? 'vigente_a_vencida' : 'vencida_a_vigente';
    $atraso = atrasoCredito($db, $creditoId);

    $db->insert('traspasos_cartera', [
        'credito_id' => $creditoId,
        'tipo_traspaso' => $tipo,
        'fecha_traspaso' => date('Y-m-d'),
        'dias_mora' => $atraso['dias'],
        'saldo_vencido' => $atraso['saldo'],
        'motivo' => $motivo,
        'usuario_id' => $usuarioId
    ]);
    $db->update('creditos', ['tipo_cartera' => $destino], 'id = :id', ['id' => $creditoId]);
    return $destino;
}
