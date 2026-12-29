<?php
/**
 * Documentos PDF para el socio: recibo de pago y estado de cuenta.
 * Quien llama debe comprobar antes que el usuario puede ver ese socio.
 */
require_once CORE_PATH . '/SimplePdf.php';

function dineroPdf($v) {
    return '$' . number_format((float)$v, 2);
}

/** Datos de un pago; un abono que cubrió varias cuotas se junta en un solo recibo */
function datosRecibo($db, $pagoId) {
    $pago = $db->fetch(
        "SELECT p.*, c.numero_credito, c.socio_id, c.saldo_actual, s.numero_socio, s.nombre,
                s.apellido_paterno, s.apellido_materno, u.nombre as cajero
         FROM pagos_credito p
         JOIN creditos c ON p.credito_id = c.id
         JOIN socios s ON c.socio_id = s.id
         LEFT JOIN usuarios u ON p.usuario_id = u.id
         WHERE p.id = :id",
        ['id' => $pagoId]
    );
    if (!$pago) return null;

    $partes = $db->fetchAll(
        "SELECT p.*, a.numero_pago, a.estatus as cuota_estatus
         FROM pagos_credito p
         LEFT JOIN amortizacion a ON p.amortizacion_id = a.id
         WHERE p.credito_id = :credito AND p.fecha_pago = :fecha AND p.origen = :origen
               AND COALESCE(p.referencia, '') = :referencia
         ORDER BY p.id",
        ['credito' => $pago['credito_id'], 'fecha' => $pago['fecha_pago'], 'origen' => $pago['origen'],
         'referencia' => (string)$pago['referencia']]
    );

    // Saldo que quedó después de este pago: el actual más el capital abonado más tarde
    $posterior = $db->fetch(
        "SELECT COALESCE(SUM(CASE WHEN amortizacion_id IS NULL THEN monto ELSE monto_capital END), 0) as t
         FROM pagos_credito WHERE credito_id = :credito AND id > :ultimo",
        ['credito' => $pago['credito_id'], 'ultimo' => end($partes)['id']]
    );

    return [
        'pago' => $pago,
        'partes' => $partes,
        'folio' => 'R-' . str_pad($partes[0]['id'], 6, '0', STR_PAD_LEFT),
        'total' => array_sum(array_column($partes, 'monto')),
        'capital' => array_sum(array_column($partes, 'monto_capital')),
        'interes' => array_sum(array_column($partes, 'monto_interes')),
        'saldo' => $pago['saldo_actual'] + $posterior['t']
    ];
}

function pdfRecibo(array $r, $sitio, $color) {
    $p = $r['pago'];
    $pdf = new SimplePdf($sitio . ' · Recibo ' . $r['folio']);
    $pdf->encabezado('Recibo de pago', $sitio . ' · Folio ' . $r['folio'], $color);

    $pdf->seccion('Datos del pago');
    $pdf->tabla([['Concepto', 0.35], ['Detalle', 0.65]], [
        ['Socio', trim($p['nombre'] . ' ' . $p['apellido_paterno'] . ' ' . $p['apellido_materno'])],
        ['Número de socio', $p['numero_socio']],
        ['Crédito', $p['numero_credito']],
        ['Fecha y hora', date('d/m/Y H:i', strtotime($p['fecha_pago']))],
        ['Forma de pago', ucfirst(str_replace('_', ' ', $p['origen']))],
        ['Referencia', $p['referencia'] ?: 'Sin referencia'],
        ['Recibió', $p['cajero'] ?: 'Sistema']
    ]);

    $pdf->seccion('Aplicación del pago');
    $pdf->tabla([['Cuota', 0.25], ['Capital', 0.25, 'der'], ['Interés', 0.25, 'der'], ['Importe', 0.25, 'der']],
        array_map(function ($x) {
            return [$x['numero_pago'] ? 'No. ' . $x['numero_pago'] : 'A saldo', dineroPdf($x['monto_capital']),
                    dineroPdf($x['monto_interes']), dineroPdf($x['monto'])];
        }, $r['partes']));

    $pdf->indicadores([
        'Total pagado' => dineroPdf($r['total']),
        'A capital / a interés' => dineroPdf($r['capital']) . ' / ' . dineroPdf($r['interes']),
        'Saldo de capital después del pago' => dineroPdf($r['saldo'])
    ]);
    return $pdf->salida();
}

function pdfEstadoCuenta($db, $socio, $mes, $anio, $sitio, $color) {
    $desde = sprintf('%04d-%02d-01 00:00:00', $anio, $mes);
    $hasta = date('Y-m-t 23:59:59', strtotime($desde));
    $meses = [1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    $periodo = ucfirst($meses[$mes]) . ' ' . $anio;
    $nombre = trim($socio['nombre'] . ' ' . $socio['apellido_paterno'] . ' ' . $socio['apellido_materno']);

    $pdf = new SimplePdf($sitio . ' · Estado de cuenta ' . $periodo . ' · ' . $socio['numero_socio']);
    $pdf->encabezado('Estado de cuenta', $sitio . ' · ' . $periodo, $color);
    $pdf->parrafo($nombre . ' · Socio ' . $socio['numero_socio'] . ' · Emitido el ' . date('d/m/Y'));

    $pdf->seccion('Ahorro');
    $cuenta = $db->fetch("SELECT * FROM cuentas_ahorro WHERE socio_id = :id", ['id' => $socio['id']]);
    if ($cuenta) {
        $movimientos = $db->fetchAll(
            "SELECT * FROM movimientos_ahorro WHERE cuenta_id = :cuenta AND fecha BETWEEN :desde AND :hasta ORDER BY fecha, id",
            ['cuenta' => $cuenta['id'], 'desde' => $desde, 'hasta' => $hasta]
        );
        $pdf->parrafo('Cuenta ' . $cuenta['numero_cuenta'] . ' · Saldo al día de emisión: ' . dineroPdf($cuenta['saldo']));
        $pdf->tabla([['Fecha', 0.14], ['Movimiento', 0.16], ['Concepto', 0.34], ['Importe', 0.18, 'der'], ['Saldo', 0.18, 'der']],
            array_map(function ($m) {
                return [date('d/m/Y', strtotime($m['fecha'])), ucfirst($m['tipo']), $m['concepto'],
                        ($m['tipo'] === 'retiro' ? '-' : '') . dineroPdf($m['monto']), dineroPdf($m['saldo_nuevo'])];
            }, $movimientos), 'Sin movimientos en el periodo.');
    } else {
        $pdf->parrafo('El socio no tiene cuenta de ahorro.');
    }

    $pdf->seccion('Créditos vigentes');
    $creditos = $db->fetchAll(
        "SELECT c.*, tc.nombre as tipo,
                (SELECT COALESCE(SUM(a.monto_total - COALESCE(a.monto_pagado, 0)), 0) FROM amortizacion a
                  WHERE a.credito_id = c.id AND a.estatus <> 'pagado' AND a.fecha_vencimiento < :hoy) as vencido,
                (SELECT MIN(a2.fecha_vencimiento) FROM amortizacion a2
                  WHERE a2.credito_id = c.id AND a2.estatus <> 'pagado') as proximo
         FROM creditos c
         JOIN tipos_credito tc ON c.tipo_credito_id = tc.id
         WHERE c.socio_id = :id AND c.estatus IN ('activo', 'formalizado')
         ORDER BY c.id",
        ['id' => $socio['id'], 'hoy' => date('Y-m-d')]
    );
    $pdf->tabla([['Crédito', 0.18], ['Tipo', 0.28], ['Saldo capital', 0.18, 'der'], ['Vencido', 0.18, 'der'], ['Cuota más antigua', 0.18, 'der']],
        array_map(function ($c) {
            return [$c['numero_credito'], $c['tipo'], dineroPdf($c['saldo_actual']), dineroPdf($c['vencido']),
                    $c['proximo'] ? date('d/m/Y', strtotime($c['proximo'])) : '-'];
        }, $creditos), 'Sin créditos vigentes.');

    $pdf->seccion('Pagos de crédito del periodo');
    $pagos = $db->fetchAll(
        "SELECT p.fecha_pago, p.monto, p.monto_capital, p.monto_interes, c.numero_credito, a.numero_pago
         FROM pagos_credito p
         JOIN creditos c ON p.credito_id = c.id
         LEFT JOIN amortizacion a ON p.amortizacion_id = a.id
         WHERE c.socio_id = :id AND p.fecha_pago BETWEEN :desde AND :hasta
         ORDER BY p.fecha_pago, p.id",
        ['id' => $socio['id'], 'desde' => $desde, 'hasta' => $hasta]
    );
    $pdf->tabla([['Fecha', 0.16], ['Crédito', 0.2], ['Cuota', 0.1], ['Capital', 0.18, 'der'], ['Interés', 0.18, 'der'], ['Total', 0.18, 'der']],
        array_map(function ($p) {
            return [date('d/m/Y', strtotime($p['fecha_pago'])), $p['numero_credito'], $p['numero_pago'],
                    dineroPdf($p['monto_capital']), dineroPdf($p['monto_interes']), dineroPdf($p['monto'])];
        }, $pagos), 'Sin pagos en el periodo.');

    return $pdf->salida();
}

/** Envía el PDF como descarga y termina la petición */
function descargarPdf($contenido, $archivo) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . preg_replace('/[^A-Za-z0-9._-]/', '_', $archivo) . '"');
    header('Content-Length: ' . strlen($contenido));
    header('Cache-Control: private, no-store');
    echo $contenido;
    exit;
}
