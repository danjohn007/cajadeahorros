<?php
/**
 * Recordatorios de pago por correo.
 * Un correo por socio con sus cuotas por vencer (se avisa una vez) y vencidas (cada 7 días).
 * Los envíos quedan en recordatorios_enviados (database/update_v2.17.sql).
 */

const DIAS_ANTES_RECORDATORIO = 3;
const DIAS_ENTRE_AVISOS = 7;

/** Socios a los que toca avisar: [socio_id => ['email', 'nombre', 'cuotas' => [...]]] */
function recordatoriosPendientes($db, $hoy = null) {
    $hoy = $hoy ?: date('Y-m-d');
    $filas = $db->fetchAll(
        "SELECT s.id as socio_id, s.nombre, s.apellido_paterno, s.email, c.numero_credito,
                a.id as amortizacion_id, a.numero_pago, a.fecha_vencimiento,
                a.monto_total - COALESCE(a.monto_pagado, 0) as falta
         FROM amortizacion a
         JOIN creditos c ON a.credito_id = c.id
         JOIN socios s ON c.socio_id = s.id
         WHERE a.estatus <> 'pagado' AND c.estatus IN ('activo', 'formalizado')
           AND a.fecha_vencimiento <= :limite AND s.email <> ''
           AND NOT EXISTS (
                SELECT 1 FROM recordatorios_enviados r
                WHERE r.amortizacion_id = a.id
                  AND ((a.fecha_vencimiento >= :hoy1 AND r.tipo = 'por_vencer')
                    OR (a.fecha_vencimiento < :hoy2 AND r.tipo = 'vencida' AND r.enviado_en > :reciente))
           )
         ORDER BY s.id, a.fecha_vencimiento",
        [
            'limite' => date('Y-m-d', strtotime("$hoy +" . DIAS_ANTES_RECORDATORIO . ' days')),
            'hoy1' => $hoy,
            'hoy2' => $hoy,
            'reciente' => date('Y-m-d 23:59:59', strtotime("$hoy -" . DIAS_ENTRE_AVISOS . ' days'))
        ]
    );

    $socios = [];
    foreach ($filas as $f) {
        if ($f['falta'] <= 0 || !filter_var($f['email'], FILTER_VALIDATE_EMAIL)) continue;
        $f['tipo'] = $f['fecha_vencimiento'] < $hoy ? 'vencida' : 'por_vencer';
        $socios[$f['socio_id']]['email'] = $f['email'];
        $socios[$f['socio_id']]['nombre'] = trim($f['nombre'] . ' ' . $f['apellido_paterno']);
        $socios[$f['socio_id']]['cuotas'][] = $f;
    }
    return $socios;
}

/**
 * @param callable $enviar function($email, $asunto, $titulo, $html): true si se envió, texto si falló
 * @return array ['enviados' => int, 'fallidos' => int, 'error' => último error]
 */
function enviarRecordatorios($db, array $socios, $enviar) {
    $resultado = ['enviados' => 0, 'fallidos' => 0, 'error' => ''];
    $seguidos = 0;

    foreach ($socios as $socio) {
        $filas = '';
        foreach ($socio['cuotas'] as $c) {
            $filas .= '<li>Crédito ' . htmlspecialchars($c['numero_credito']) . ', cuota ' . (int)$c['numero_pago']
                . ': $' . number_format($c['falta'], 2)
                . ($c['tipo'] === 'vencida' ? ' (venció el ' : ' (vence el ')
                . date('d/m/Y', strtotime($c['fecha_vencimiento'])) . ')</li>';
        }
        $vencidas = in_array('vencida', array_column($socio['cuotas'], 'tipo'));
        $asunto = $vencidas ? 'Tienes pagos vencidos' : 'Tu pago está por vencer';
        $html = '<p>Hola ' . htmlspecialchars($socio['nombre']) . ',</p><p>Estas son tus cuotas pendientes:</p><ul>'
            . $filas . '</ul><p>Puedes pagar en nuestras oficinas. Si ya pagaste, ignora este mensaje.</p>';

        $envio = $enviar($socio['email'], $asunto, $asunto, $html);
        if ($envio !== true) {
            $resultado['fallidos']++;
            $resultado['error'] = (string)$envio;
            // Si el servidor de correo no responde, no insistir con toda la lista
            if (++$seguidos >= 3) break;
            continue;
        }
        $seguidos = 0;
        $resultado['enviados']++;
        foreach ($socio['cuotas'] as $c) {
            $db->insert('recordatorios_enviados', [
                'amortizacion_id' => $c['amortizacion_id'],
                'tipo' => $c['tipo'],
                'enviado_en' => date('Y-m-d H:i:s')
            ]);
        }
    }
    return $resultado;
}
