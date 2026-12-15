<?php
/**
 * Analítica de la caja de ahorros calculada con SQL de MySQL y PHP.
 *
 * Reemplaza a los scripts de PySpark. Lee las tablas del sistema (solo SELECT) y deja un
 * registro JSON por reporte en la tabla analytics_resultados, que es lo que muestran
 * "Análisis de Datos" y el "Panel de analítica".
 *
 * Compatible con MySQL 5.7+ y MariaDB 10.x (sin funciones de ventana ni CTE) y PHP 7.4+.
 * Se ejecuta por línea de comandos: php analytics/ejecutar.php [mora] [ahorro] [creditos] [modelos] [cubos]
 */
class Analytics
{
    // Peso de cada factor en el índice de riesgo de "predicción de morosidad" (suman 1.0)
    const PESOS_RIESGO = ['dias_mora_actual' => 0.45, 'historial_atrasos' => 0.35, 'carga_cuota_salario' => 0.20];
    const LIMITE_MORA_DIAS = 90;   // a partir de aquí el factor de mora ya pesa al máximo
    const LIMITE_CARGA = 0.40;     // cuota/salario a partir del cual la carga pesa al máximo
    const LIMITE_ATRASADO = 30;    // más de 30 días de atraso = "muy atrasado"

    const SEGMENTOS = [
        ['Socios en mora', 'Tienen cuotas vencidas sin pagar'],
        ['Socios nuevos', 'Dados de alta en los ultimos 6 meses'],
        ['Deudores responsables', 'Credito vigente y al corriente'],
        ['Ahorradores activos', 'Sin credito vigente, con aportaciones en los ultimos 6 meses'],
        ['Socios inactivos', 'Sin credito vigente ni aportaciones en 6 meses'],
    ];

    const MODULOS = ['mora', 'ahorro', 'creditos', 'modelos', 'cubos'];

    private $db;
    private $hoy;        // 'Y-m-d' en la zona horaria de la aplicación (no la del servidor MySQL)
    private $publicados = 0;

    public function __construct(Database $db, $hoy = null)
    {
        $this->db = $db;
        $this->hoy = $hoy ?: date('Y-m-d');
    }

    /** Ejecuta los módulos pedidos. Devuelve [modulo => null|mensaje de error]. */
    public function ejecutar(array $modulos = [])
    {
        $modulos = $modulos ?: self::MODULOS;
        $resultado = [];
        foreach ($modulos as $modulo) {
            if (!in_array($modulo, self::MODULOS, true)) {
                throw new InvalidArgumentException('Módulo desconocido: ' . $modulo . '. Opciones: ' . implode(', ', self::MODULOS));
            }
            echo "[$modulo]\n";
            try {
                $this->$modulo();
                $resultado[$modulo] = null;
            } catch (Throwable $e) {
                // Un módulo que falla no impide que los demás se publiquen
                $resultado[$modulo] = $e->getMessage();
                echo "  ERROR: " . $e->getMessage() . "\n";
            }
        }
        return $resultado;
    }

    // =====================================================================
    // Utilidades
    // =====================================================================

    private function filas($sql)
    {
        return $this->db->fetchAll($sql);
    }

    private function vigente($alias = 'c')
    {
        return "$alias.estatus IN ('activo','formalizado')";
    }

    /** Cuota vencida: marcada vencido, o con fecha pasada sin pagar (los estatus varían según el reporte). */
    private function cuotaVencida(array $estatusPendientes, $alias = 'a')
    {
        $lista = "'" . implode("','", $estatusPendientes) . "'";
        return "($alias.estatus = 'vencido' OR ($alias.estatus IN ($lista) AND $alias.fecha_vencimiento < '{$this->hoy}'))";
    }

    private function f($v, $dec = 2)
    {
        return $v === null ? null : round((float)$v, $dec);
    }

    private function i($v)
    {
        return $v === null ? null : (int)$v;
    }

    /** Convierte columnas numéricas (PDO entrega los DECIMAL como texto). */
    private function tipar(array $filas, array $enteros, array $decimales = [])
    {
        foreach ($filas as &$fila) {
            foreach ($enteros as $c) {
                $fila[$c] = $this->i($fila[$c]);
            }
            foreach ($decimales as $c => $dec) {
                $fila[$c] = $this->f($fila[$c], $dec);
            }
        }
        unset($fila);
        return $filas;
    }

    private function pct($parte, $total, $dec = 1)
    {
        return $total ? round($parte / $total * 100, $dec) : 0.0;
    }

    private function publicar($clave, $datos, $filas)
    {
        $json = json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR);
        if ($json === false) {
            throw new RuntimeException("No se pudo codificar $clave como JSON: " . json_last_error_msg());
        }
        $this->db->execute(
            'INSERT INTO analytics_resultados (clave, datos, filas, generado_en) VALUES (?, ?, ?, ?) '
            . 'ON DUPLICATE KEY UPDATE datos = VALUES(datos), filas = VALUES(filas), generado_en = VALUES(generado_en)',
            [$clave, $json, $filas, date('Y-m-d H:i:s')]
        );
        $this->publicados++;
        echo "  -> $clave ($filas filas)\n";
    }

    /** Publica un reporte tabular (lista de filas). */
    private function publicarTabla($clave, array $filas)
    {
        $this->publicar($clave, $filas, count($filas));
    }

    // =====================================================================
    // MORA Y RIESGO DE CARTERA
    // =====================================================================

    /** Cuotas vencidas de créditos vigentes (incluye las parciales ya vencidas), con días de mora y saldo pendiente. */
    private function sqlVencidas()
    {
        return "SELECT a.credito_id,
                       a.monto_total - COALESCE(a.monto_pagado, 0) AS saldo_vencido,
                       DATEDIFF('{$this->hoy}', a.fecha_vencimiento) AS dias_mora
                FROM amortizacion a
                JOIN creditos c ON c.id = a.credito_id
                WHERE " . $this->vigente() . ' AND ' . $this->cuotaVencida(['pendiente', 'parcial']);
    }

    private function mora()
    {
        $vencidas = $this->sqlVencidas();

        // 1. Antigüedad de saldos vencidos
        $filas = $this->filas("
            SELECT rango_mora,
                   COUNT(DISTINCT credito_id) AS creditos,
                   COUNT(*) AS cuotas,
                   ROUND(SUM(saldo_vencido), 2) AS saldo_vencido
            FROM (SELECT credito_id, saldo_vencido,
                         CASE WHEN dias_mora <= 30 THEN '1-30' WHEN dias_mora <= 60 THEN '31-60'
                              WHEN dias_mora <= 90 THEN '61-90' ELSE '90+' END AS rango_mora
                  FROM ($vencidas) v) t
            GROUP BY rango_mora
            ORDER BY FIELD(rango_mora, '1-30', '31-60', '61-90', '90+')");
        $this->publicarTabla('mora_antiguedad_saldos', $this->tipar($filas, ['creditos', 'cuotas'], ['saldo_vencido' => 2]));

        // Créditos vigentes con su saldo vencido y su mayor atraso
        $base = "SELECT c.id, c.numero_credito, c.socio_id, c.tipo_credito_id, c.saldo_actual, c.monto_cuota,
                        COALESCE(v.saldo_vencido, 0) AS saldo_vencido, v.dias_mora_max
                 FROM creditos c
                 LEFT JOIN (SELECT credito_id, SUM(saldo_vencido) AS saldo_vencido, MAX(dias_mora) AS dias_mora_max
                            FROM ($vencidas) q GROUP BY credito_id) v ON v.credito_id = c.id
                 WHERE " . $this->vigente();

        // 2. Morosidad por tipo de crédito (índice = saldo vencido / saldo de cartera)
        $filas = $this->filas("
            SELECT t.nombre AS tipo_credito,
                   COUNT(*) AS creditos_vigentes,
                   ROUND(SUM(b.saldo_actual), 2) AS cartera,
                   SUM(b.saldo_vencido > 0) AS creditos_en_mora,
                   ROUND(SUM(b.saldo_vencido), 2) AS saldo_vencido
            FROM ($base) b
            LEFT JOIN tipos_credito t ON t.id = b.tipo_credito_id
            GROUP BY t.nombre");
        $this->publicarTabla('mora_por_tipo_credito', $this->conIndiceMorosidad($filas, ['creditos_vigentes', 'creditos_en_mora']));

        // 3. Morosidad por unidad de trabajo
        $filas = $this->filas("
            SELECT COALESCE(u.nombre, 'Sin unidad') AS unidad_trabajo,
                   COUNT(*) AS creditos_vigentes,
                   ROUND(SUM(b.saldo_actual), 2) AS cartera,
                   ROUND(SUM(b.saldo_vencido), 2) AS saldo_vencido
            FROM ($base) b
            LEFT JOIN socios s ON s.id = b.socio_id
            LEFT JOIN unidades_trabajo u ON u.id = s.unidad_trabajo_id
            GROUP BY COALESCE(u.nombre, 'Sin unidad')");
        $this->publicarTabla('mora_por_unidad_trabajo', $this->conIndiceMorosidad($filas, ['creditos_vigentes']));

        // 4. Créditos de mayor riesgo: puntaje simple y explicable (0-100).
        //    50 pts por días de mora (tope 90), 30 por peso del saldo vencido sobre el saldo,
        //    20 por carga cuota/salario (tope 40%).
        $filas = $this->filas("
            SELECT x.numero_socio, x.numero_credito, x.tipo_credito, x.unidad_trabajo, x.dias_mora_max,
                   ROUND(x.saldo_vencido, 2) AS saldo_vencido,
                   ROUND(x.saldo_actual, 2) AS saldo_actual,
                   ROUND(x.cuota_salario, 3) AS cuota_salario,
                   ROUND(LEAST(x.dias_mora_max / 90, 1) * 50
                         + IF(x.saldo_actual > 0, LEAST(1e0 * x.saldo_vencido / x.saldo_actual, 1), 1) * 30
                         + LEAST(COALESCE(x.cuota_salario, 0) / 0.4, 1) * 20, 1) AS puntaje_riesgo
            FROM (SELECT s.numero_socio, b.numero_credito, b.dias_mora_max, b.saldo_vencido, b.saldo_actual,
                         t.nombre AS tipo_credito, COALESCE(u.nombre, 'Sin unidad') AS unidad_trabajo,
                         IF(s.salario_mensual > 0, 1e0 * b.monto_cuota / s.salario_mensual, NULL) AS cuota_salario
                  FROM ($base) b
                  LEFT JOIN socios s ON s.id = b.socio_id
                  LEFT JOIN tipos_credito t ON t.id = b.tipo_credito_id
                  LEFT JOIN unidades_trabajo u ON u.id = s.unidad_trabajo_id
                  WHERE b.saldo_vencido > 0) x
            ORDER BY puntaje_riesgo DESC, saldo_vencido DESC, numero_credito
            LIMIT 100");
        $this->publicarTabla('mora_top_riesgo', $this->tipar(
            $filas, ['dias_mora_max'], ['saldo_vencido' => 2, 'saldo_actual' => 2, 'cuota_salario' => 3, 'puntaje_riesgo' => 1]
        ));
    }

    /** Agrega indice_morosidad_pct (saldo vencido / cartera) y ordena de mayor a menor. */
    private function conIndiceMorosidad(array $filas, array $enteros)
    {
        $filas = $this->tipar($filas, $enteros, ['cartera' => 2, 'saldo_vencido' => 2]);
        foreach ($filas as &$fila) {
            $fila['indice_morosidad_pct'] = $fila['cartera']
                ? round($fila['saldo_vencido'] / $fila['cartera'] * 100, 2)
                : null;
        }
        unset($fila);
        usort($filas, function ($a, $b) {
            return ($b['indice_morosidad_pct'] ?? -INF) <=> ($a['indice_morosidad_pct'] ?? -INF);
        });
        return $filas;
    }

    // =====================================================================
    // AHORRO Y PERFIL DE SOCIOS
    // =====================================================================

    /** Una fila por cuenta con su actividad: aportó en los últimos 6 meses, antes, o nunca. */
    private function sqlEstadoCuentas()
    {
        $hace6m = "DATE_SUB('{$this->hoy}', INTERVAL 6 MONTH)";
        return "SELECT ca.id AS cuenta_id, ca.socio_id, ca.saldo, s.unidad_trabajo_id,
                       CASE WHEN u.ultima >= $hace6m THEN 'activo_6m'
                            WHEN u.ultima IS NOT NULL THEN 'inactivo_6m_o_mas'
                            ELSE 'sin_aportaciones' END AS actividad
                FROM cuentas_ahorro ca
                LEFT JOIN (SELECT cuenta_id, MAX(fecha) AS ultima FROM movimientos_ahorro
                           WHERE tipo = 'aportacion' GROUP BY cuenta_id) u ON u.cuenta_id = ca.id
                JOIN socios s ON s.id = ca.socio_id";
    }

    private function ahorro()
    {
        $hoy = $this->hoy;

        // 1. Evolución mensual: aportaciones, retiros, intereses y flujo neto
        $filas = $this->filas("
            SELECT DATE_FORMAT(fecha, '%Y-%m') AS mes,
                   ROUND(COALESCE(SUM(CASE WHEN tipo = 'aportacion' THEN monto END), 0), 2) AS aportacion,
                   ROUND(COALESCE(SUM(CASE WHEN tipo = 'retiro' THEN monto END), 0), 2) AS retiro,
                   ROUND(COALESCE(SUM(CASE WHEN tipo = 'interes' THEN monto END), 0), 2) AS interes,
                   ROUND(COALESCE(SUM(CASE WHEN tipo = 'ajuste' THEN monto END), 0), 2) AS ajuste
            FROM movimientos_ahorro
            GROUP BY DATE_FORMAT(fecha, '%Y-%m')
            ORDER BY mes");
        $filas = $this->tipar($filas, [], ['aportacion' => 2, 'retiro' => 2, 'interes' => 2, 'ajuste' => 2]);
        foreach ($filas as &$fila) {
            $fila['flujo_neto'] = round($fila['aportacion'] + $fila['interes'] - $fila['retiro'], 2);
        }
        unset($fila);
        $this->publicarTabla('ahorro_evolucion_mensual', $filas);

        // 2. Origen de las aportaciones
        $filas = $this->filas("
            SELECT origen, COUNT(*) AS movimientos, ROUND(SUM(monto), 2) AS monto
            FROM movimientos_ahorro
            WHERE tipo = 'aportacion'
            GROUP BY origen
            ORDER BY SUM(monto) DESC");
        $this->publicarTabla('ahorro_origen_aportaciones', $this->tipar($filas, ['movimientos'], ['monto' => 2]));

        $estado = $this->sqlEstadoCuentas();

        // 3. Retención
        $filas = $this->filas("
            SELECT actividad, COUNT(*) AS cuentas, ROUND(SUM(saldo), 2) AS saldo_total
            FROM ($estado) e
            GROUP BY actividad
            ORDER BY actividad");
        $this->publicarTabla('ahorro_retencion', $this->tipar($filas, ['cuentas'], ['saldo_total' => 2]));

        // 4. Ahorro por unidad de trabajo
        $filas = $this->filas("
            SELECT COALESCE(un.nombre, 'Sin unidad') AS unidad_trabajo,
                   COUNT(DISTINCT e.socio_id) AS socios,
                   ROUND(SUM(e.saldo), 2) AS ahorro_total,
                   ROUND(AVG(e.saldo), 2) AS ahorro_promedio
            FROM ($estado) e
            LEFT JOIN unidades_trabajo un ON un.id = e.unidad_trabajo_id
            GROUP BY COALESCE(un.nombre, 'Sin unidad')
            ORDER BY SUM(e.saldo) DESC");
        $this->publicarTabla('socios_ahorro_por_unidad', $this->tipar($filas, ['socios'], ['ahorro_total' => 2, 'ahorro_promedio' => 2]));

        // 5. Perfil demográfico
        $filas = $this->filas("
            SELECT grupo_edad, genero, COUNT(*) AS socios, ROUND(AVG(salario_mensual), 2) AS salario_promedio
            FROM (SELECT genero, salario_mensual,
                         CASE WHEN edad IS NULL THEN 'sin dato' WHEN edad < 30 THEN '<30' WHEN edad < 40 THEN '30-39'
                              WHEN edad < 50 THEN '40-49' WHEN edad < 60 THEN '50-59' ELSE '60+' END AS grupo_edad
                  FROM (SELECT genero, salario_mensual, TIMESTAMPDIFF(YEAR, fecha_nacimiento, '$hoy') AS edad
                        FROM socios) s) t
            GROUP BY grupo_edad, genero
            ORDER BY FIELD(grupo_edad, '<30', '30-39', '40-49', '50-59', '60+', 'sin dato'), genero");
        $this->publicarTabla('socios_perfil_demografico', $this->tipar($filas, ['socios'], ['salario_promedio' => 2]));
    }

    // =====================================================================
    // COLOCACIÓN, RENTABILIDAD Y APROBACIÓN DE CRÉDITOS
    // =====================================================================

    private function creditos()
    {
        // 1. Colocación mensual (créditos otorgados)
        $filas = $this->filas("
            SELECT DATE_FORMAT(COALESCE(fecha_formalizacion, fecha_autorizacion), '%Y-%m') AS mes,
                   COUNT(*) AS creditos,
                   ROUND(SUM(COALESCE(monto_autorizado, monto_solicitado)), 2) AS monto_colocado,
                   ROUND(AVG(tasa_interes), 4) AS tasa_promedio
            FROM creditos
            WHERE estatus IN ('autorizado','formalizado','activo','liquidado')
              AND COALESCE(fecha_formalizacion, fecha_autorizacion) IS NOT NULL
            GROUP BY DATE_FORMAT(COALESCE(fecha_formalizacion, fecha_autorizacion), '%Y-%m')
            ORDER BY mes");
        $this->publicarTabla('creditos_colocacion_mensual', $this->tipar($filas, ['creditos'], ['monto_colocado' => 2, 'tasa_promedio' => 4]));

        // 2. Aprobación / rechazo por tipo de crédito
        $filas = $this->filas("
            SELECT t.nombre AS tipo_credito,
                   COUNT(*) AS resueltas,
                   SUM(c.estatus = 'rechazado') AS rechazadas,
                   ROUND(AVG(DATEDIFF(c.fecha_autorizacion, c.fecha_solicitud)), 1) AS dias_promedio_resolucion
            FROM creditos c
            LEFT JOIN tipos_credito t ON t.id = c.tipo_credito_id
            WHERE c.estatus <> 'solicitud'
            GROUP BY t.nombre
            ORDER BY COUNT(*) DESC");
        $filas = $this->tipar($filas, ['resueltas', 'rechazadas'], ['dias_promedio_resolucion' => 1]);
        foreach ($filas as &$fila) {
            $fila['tasa_rechazo_pct'] = round($fila['rechazadas'] / $fila['resueltas'] * 100, 2);
        }
        unset($fila);
        $this->publicarTabla('creditos_aprobacion_por_tipo', $filas);

        // 3. Ingresos por intereses y mora, por mes
        $filas = $this->filas("
            SELECT DATE_FORMAT(fecha_pago, '%Y-%m') AS mes,
                   ROUND(SUM(monto_capital), 2) AS capital_cobrado,
                   ROUND(SUM(monto_interes), 2) AS intereses_cobrados,
                   ROUND(SUM(COALESCE(monto_mora, 0)), 2) AS mora_cobrada,
                   ROUND(SUM(monto), 2) AS total_cobrado
            FROM pagos_credito
            GROUP BY DATE_FORMAT(fecha_pago, '%Y-%m')
            ORDER BY mes");
        $this->publicarTabla('creditos_ingresos_mensuales', $this->tipar(
            $filas, [], ['capital_cobrado' => 2, 'intereses_cobrados' => 2, 'mora_cobrada' => 2, 'total_cobrado' => 2]
        ));

        // 4. Cartera por tipo: saldo, ticket promedio y castigos
        $filas = $this->filas("
            SELECT t.nombre AS tipo_credito,
                   COUNT(*) AS creditos,
                   ROUND(AVG(COALESCE(c.monto_autorizado, c.monto_solicitado)), 2) AS ticket_promedio,
                   ROUND(SUM(CASE WHEN " . $this->vigente() . " THEN c.saldo_actual ELSE 0 END), 2) AS saldo_vigente,
                   SUM(c.estatus = 'castigado') AS castigados,
                   SUM(c.estatus = 'liquidado') AS liquidados
            FROM creditos c
            LEFT JOIN tipos_credito t ON t.id = c.tipo_credito_id
            WHERE c.estatus IN ('activo','formalizado','castigado','liquidado')
            GROUP BY t.nombre
            ORDER BY saldo_vigente DESC");
        $this->publicarTabla('creditos_cartera_por_tipo', $this->tipar(
            $filas, ['creditos', 'castigados', 'liquidados'], ['ticket_promedio' => 2, 'saldo_vigente' => 2]
        ));
    }

    // =====================================================================
    // CUBOS PARA EL PANEL
    //
    // Datos con el detalle suficiente (mes x tipo de crédito x unidad de trabajo) para que el panel
    // filtre y recalcule sus gráficas en el navegador, sin volver al servidor. Siguen siendo pequeños:
    // el número de combinaciones, no el de créditos o movimientos.
    // =====================================================================

    private function cubos()
    {
        $tipoUnidad = "LEFT JOIN tipos_credito t ON t.id = c.tipo_credito_id
                       LEFT JOIN socios s ON s.id = c.socio_id
                       LEFT JOIN unidades_trabajo u ON u.id = s.unidad_trabajo_id";
        $tu = "COALESCE(t.nombre, 'Sin tipo') AS tipo_credito, COALESCE(u.nombre, 'Sin unidad') AS unidad_trabajo";

        // Cartera vigente y mora por rango de antigüedad
        $filas = $this->filas("
            SELECT COALESCE(t.nombre, 'Sin tipo') AS tipo_credito, COALESCE(u.nombre, 'Sin unidad') AS unidad_trabajo,
                   b.plazo_meses,
                   COUNT(*) AS creditos_vigentes,
                   ROUND(SUM(b.saldo_actual), 2) AS cartera,
                   SUM(b.sv > 0) AS creditos_en_mora,
                   ROUND(SUM(b.sv), 2) AS saldo_vencido,
                   ROUND(SUM(b.r1), 2) AS saldo_1_30, ROUND(SUM(b.r2), 2) AS saldo_31_60,
                   ROUND(SUM(b.r3), 2) AS saldo_61_90, ROUND(SUM(b.r4), 2) AS saldo_90_mas
            FROM (SELECT c.saldo_actual, c.socio_id, c.tipo_credito_id, c.plazo_meses,
                         COALESCE(v.sv, 0) AS sv, COALESCE(v.r1, 0) AS r1, COALESCE(v.r2, 0) AS r2,
                         COALESCE(v.r3, 0) AS r3, COALESCE(v.r4, 0) AS r4
                  FROM creditos c
                  LEFT JOIN (SELECT credito_id, SUM(saldo_vencido) AS sv,
                                    SUM(CASE WHEN dias_mora <= 30 THEN saldo_vencido ELSE 0 END) AS r1,
                                    SUM(CASE WHEN dias_mora > 30 AND dias_mora <= 60 THEN saldo_vencido ELSE 0 END) AS r2,
                                    SUM(CASE WHEN dias_mora > 60 AND dias_mora <= 90 THEN saldo_vencido ELSE 0 END) AS r3,
                                    SUM(CASE WHEN dias_mora > 90 THEN saldo_vencido ELSE 0 END) AS r4
                             FROM (" . $this->sqlVencidas() . ") q GROUP BY credito_id) v ON v.credito_id = c.id
                  WHERE " . $this->vigente() . ") b
            LEFT JOIN tipos_credito t ON t.id = b.tipo_credito_id
            LEFT JOIN socios s ON s.id = b.socio_id
            LEFT JOIN unidades_trabajo u ON u.id = s.unidad_trabajo_id
            GROUP BY 1, 2, 3
            ORDER BY 1, 2, 3");
        $this->publicarTabla('cubo_cartera', $this->tipar($filas, ['plazo_meses', 'creditos_vigentes', 'creditos_en_mora'], [
            'cartera' => 2, 'saldo_vencido' => 2, 'saldo_1_30' => 2, 'saldo_31_60' => 2, 'saldo_61_90' => 2, 'saldo_90_mas' => 2,
        ]));

        // Colocación por mes
        $filas = $this->filas("
            SELECT DATE_FORMAT(COALESCE(c.fecha_formalizacion, c.fecha_autorizacion), '%Y-%m') AS mes, $tu,
                   COUNT(*) AS creditos,
                   ROUND(SUM(COALESCE(c.monto_autorizado, c.monto_solicitado)), 2) AS monto_colocado
            FROM creditos c $tipoUnidad
            WHERE c.estatus IN ('autorizado','formalizado','activo','liquidado')
              AND COALESCE(c.fecha_formalizacion, c.fecha_autorizacion) IS NOT NULL
            GROUP BY 1, 2, 3
            ORDER BY 1, 2, 3");
        $this->publicarTabla('cubo_colocacion', $this->tipar($filas, ['creditos'], ['monto_colocado' => 2]));

        // Cobranza por mes
        $filas = $this->filas("
            SELECT DATE_FORMAT(p.fecha_pago, '%Y-%m') AS mes, $tu,
                   ROUND(SUM(p.monto_capital), 2) AS capital_cobrado,
                   ROUND(SUM(p.monto_interes), 2) AS intereses_cobrados,
                   ROUND(SUM(COALESCE(p.monto_mora, 0)), 2) AS mora_cobrada,
                   ROUND(SUM(p.monto), 2) AS total_cobrado
            FROM pagos_credito p
            JOIN creditos c ON c.id = p.credito_id $tipoUnidad
            WHERE p.fecha_pago IS NOT NULL
            GROUP BY 1, 2, 3
            ORDER BY 1, 2, 3");
        $this->publicarTabla('cubo_cobranza', $this->tipar(
            $filas, [], ['capital_cobrado' => 2, 'intereses_cobrados' => 2, 'mora_cobrada' => 2, 'total_cobrado' => 2]
        ));

        // Movimientos de ahorro por mes, unidad, tipo de movimiento y origen
        $filas = $this->filas("
            SELECT DATE_FORMAT(m.fecha, '%Y-%m') AS mes, COALESCE(u.nombre, 'Sin unidad') AS unidad_trabajo,
                   m.tipo, m.origen, COUNT(*) AS movimientos, ROUND(SUM(m.monto), 2) AS monto
            FROM movimientos_ahorro m
            JOIN cuentas_ahorro ca ON ca.id = m.cuenta_id
            LEFT JOIN socios s ON s.id = ca.socio_id
            LEFT JOIN unidades_trabajo u ON u.id = s.unidad_trabajo_id
            WHERE m.fecha IS NOT NULL
            GROUP BY 1, 2, 3, 4
            ORDER BY 1, 2, 3, 4");
        $this->publicarTabla('cubo_ahorro', $this->tipar($filas, ['movimientos'], ['monto' => 2]));

        // Cuotas por vencer de créditos vigentes: base de la proyección de cobranza
        $filas = $this->filas("
            SELECT DATE_FORMAT(a.fecha_vencimiento, '%Y-%m') AS mes, $tu,
                   COUNT(*) AS cuotas,
                   ROUND(SUM(a.monto_total - COALESCE(a.monto_pagado, 0)), 2) AS monto
            FROM amortizacion a
            JOIN creditos c ON c.id = a.credito_id $tipoUnidad
            WHERE " . $this->vigente() . " AND a.estatus IN ('pendiente', 'parcial', 'vencido')
              AND a.fecha_vencimiento >= '{$this->hoy}'
            GROUP BY 1, 2, 3
            ORDER BY 1, 2, 3");
        $this->publicarTabla('cubo_cuotas_futuras', $this->tipar($filas, ['cuotas'], ['monto' => 2]));

        // Puntualidad histórica de las cuotas ya exigibles: puntual, atrasada (1-30 días) o muy atrasada
        $filas = $this->filas("
            SELECT q.mes, COALESCE(t.nombre, 'Sin tipo') AS tipo_credito, COALESCE(u.nombre, 'Sin unidad') AS unidad_trabajo,
                   COUNT(*) AS cuotas,
                   SUM(q.clase = 'puntual') AS n_puntual, SUM(q.clase = 'atrasado') AS n_atrasado,
                   SUM(q.clase = 'muy_atrasado') AS n_muy_atrasado,
                   ROUND(SUM(q.monto), 2) AS monto,
                   ROUND(SUM(CASE WHEN q.clase = 'puntual' THEN q.monto ELSE 0 END), 2) AS monto_puntual,
                   ROUND(SUM(CASE WHEN q.clase = 'atrasado' THEN q.monto ELSE 0 END), 2) AS monto_atrasado,
                   ROUND(SUM(CASE WHEN q.clase = 'muy_atrasado' THEN q.monto ELSE 0 END), 2) AS monto_muy_atrasado
            FROM (" . $this->cuotasExigibles() . ") q
            LEFT JOIN tipos_credito t ON t.id = q.tipo_credito_id
            LEFT JOIN socios s ON s.id = q.socio_id
            LEFT JOIN unidades_trabajo u ON u.id = s.unidad_trabajo_id
            GROUP BY 1, 2, 3
            ORDER BY 1, 2, 3");
        $this->publicarTabla('cubo_puntualidad', $this->tipar($filas, ['cuotas', 'n_puntual', 'n_atrasado', 'n_muy_atrasado'], [
            'monto' => 2, 'monto_puntual' => 2, 'monto_atrasado' => 2, 'monto_muy_atrasado' => 2,
        ]));

        // Cuentas de ahorro: saldo y actividad por unidad
        $filas = $this->filas("
            SELECT COALESCE(un.nombre, 'Sin unidad') AS unidad_trabajo, e.actividad,
                   COUNT(*) AS cuentas, ROUND(SUM(e.saldo), 2) AS saldo
            FROM (" . $this->sqlEstadoCuentas() . ") e
            LEFT JOIN unidades_trabajo un ON un.id = e.unidad_trabajo_id
            GROUP BY 1, 2
            ORDER BY 1, 2");
        $this->publicarTabla('cubo_ahorro_cuentas', $this->tipar($filas, ['cuentas'], ['saldo' => 2]));
    }

    // =====================================================================
    // LOS 4 ANÁLISIS DE "ANÁLISIS DE DATOS"
    //
    // Cada uno se publica como un objeto JSON (clave modelo_<tipo>) con la forma que espera la
    // pantalla de resultados. Son reglas explicables sobre el historial de pagos, no modelos
    // estadísticos entrenados: con las pocas decenas o cientos de créditos de una caja de ahorros
    // un modelo entrenado daría cifras que parecen precisas sin serlo.
    // =====================================================================

    private function modelos()
    {
        $this->publicar('modelo_comportamiento_pago', $this->comportamientoPago(), 1);
        $this->publicar('modelo_prediccion_morosidad', $this->prediccionMorosidad(), 1);
        $this->publicar('modelo_segmentacion_socios', $this->segmentacionSocios(), 1);
        $this->publicar('modelo_analisis_cartera', $this->analisisCartera(), 1);
    }

    /**
     * Una fila por cuota ya exigible (vencimiento anterior a hoy), con los días de atraso:
     * pagadas = fecha de pago - vencimiento; sin pagar = hoy - vencimiento.
     */
    private function cuotasExigibles()
    {
        $hoy = $this->hoy;
        $lim = self::LIMITE_ATRASADO;
        return "SELECT x.*,
                       CASE WHEN x.dias <= 0 THEN 'puntual' WHEN x.dias <= $lim THEN 'atrasado' ELSE 'muy_atrasado' END AS clase
                FROM (SELECT a.credito_id, c.tipo_credito_id, c.socio_id, a.estatus, a.monto_total AS monto,
                             DATE_FORMAT(a.fecha_vencimiento, '%Y-%m') AS mes,
                             DATEDIFF(IF(a.estatus = 'pagado', COALESCE(a.fecha_pago, a.fecha_vencimiento), DATE('$hoy')),
                                      a.fecha_vencimiento) AS dias
                      FROM amortizacion a
                      JOIN creditos c ON c.id = a.credito_id
                      WHERE a.fecha_vencimiento < '$hoy') x";
    }

    private function conteosClase($grupo = null)
    {
        $cuotas = $this->cuotasExigibles();
        $conteos = "COUNT(*) AS cuotas,
                    SUM(q.clase = 'puntual') AS puntual_n,
                    SUM(q.clase = 'atrasado') AS atrasado_n,
                    SUM(q.clase = 'muy_atrasado') AS muy_atrasado_n";
        if ($grupo === null) {
            return $this->filas("SELECT $conteos FROM ($cuotas) q");
        }
        if ($grupo === 'mes') {
            return $this->filas("SELECT q.mes, $conteos FROM ($cuotas) q GROUP BY q.mes ORDER BY q.mes");
        }
        return $this->filas("SELECT t.nombre AS tipo_credito, $conteos
                             FROM ($cuotas) q LEFT JOIN tipos_credito t ON t.id = q.tipo_credito_id
                             GROUP BY t.nombre ORDER BY COUNT(*) DESC");
    }

    private function comportamientoPago()
    {
        $porcentajes = function (array $f) {
            $n = (int)$f['cuotas'];
            return [
                'puntual' => $this->pct((int)$f['puntual_n'], $n),
                'atrasado' => $this->pct((int)$f['atrasado_n'], $n),
                'muy_atrasado' => $this->pct((int)$f['muy_atrasado_n'], $n),
            ];
        };

        $t = $this->conteosClase()[0];
        $cuotas = (int)$t['cuotas'];
        $prom = $this->filas('SELECT AVG(q.dias) AS prom FROM (' . $this->cuotasExigibles() . ') q WHERE q.dias > 0')[0]['prom'];
        $metricas = [
            'tasa_pago_puntual' => $this->pct((int)$t['puntual_n'], $cuotas),
            'tasa_pago_atrasado' => $this->pct((int)$t['atrasado_n'], $cuotas),
            'tasa_pago_muy_atrasado' => $this->pct((int)$t['muy_atrasado_n'], $cuotas),
            'promedio_dias_atraso' => $this->f($prom, 1) ?: 0.0,
        ];

        $tendencias = [];
        foreach ($this->conteosClase('mes') as $f) {
            $p = $porcentajes($f);
            $tendencias[] = [
                'mes' => $f['mes'], 'cuotas' => (int)$f['cuotas'],
                'puntual' => $p['puntual'], 'atrasado' => $p['atrasado'], 'muy_atrasado' => $p['muy_atrasado'],
                'puntual_n' => (int)$f['puntual_n'], 'atrasado_n' => (int)$f['atrasado_n'],
                'muy_atrasado_n' => (int)$f['muy_atrasado_n'],
            ];
        }

        $porTipo = [];
        foreach ($this->conteosClase('tipo') as $f) {
            $p = $porcentajes($f);
            $porTipo[] = [
                'tipo_credito' => $f['tipo_credito'] ?: 'Sin tipo', 'cuotas' => (int)$f['cuotas'],
                'puntual' => $p['puntual'], 'atrasado' => $p['atrasado'], 'muy_atrasado' => $p['muy_atrasado'],
            ];
        }

        return ['metricas' => $metricas, 'tendencias' => $tendencias, 'por_tipo_credito' => $porTipo];
    }

    /** Índice de riesgo 0-1 por crédito vigente, con los factores visibles. */
    private function prediccionMorosidad()
    {
        $filas = $this->filas("
            SELECT s.numero_socio, c.numero_credito, c.saldo_actual, c.monto_cuota, s.salario_mensual,
                   COALESCE(t.nombre, 'Sin tipo') AS tipo_credito, COALESCE(u.nombre, 'Sin unidad') AS unidad_trabajo,
                   COALESCE(h.historial_atrasos, 0) AS historial_atrasos,
                   COALESCE(h.dias_mora_actual, 0) AS dias_mora_actual
            FROM creditos c
            LEFT JOIN (SELECT q.credito_id,
                              AVG(IF(q.dias > 0, 1, 0)) AS historial_atrasos,
                              MAX(IF(q.estatus <> 'pagado' AND q.dias > 0, q.dias, NULL)) AS dias_mora_actual
                       FROM (" . $this->cuotasExigibles() . ") q
                       GROUP BY q.credito_id) h ON h.credito_id = c.id
            LEFT JOIN socios s ON s.id = c.socio_id
            LEFT JOIN tipos_credito t ON t.id = c.tipo_credito_id
            LEFT JOIN unidades_trabajo u ON u.id = s.unidad_trabajo_id
            WHERE " . $this->vigente());

        $w = self::PESOS_RIESGO;
        $riesgo = [];
        foreach ($filas as $f) {
            $dias = (int)$f['dias_mora_actual'];
            $historial = (float)$f['historial_atrasos'];
            $salario = (float)$f['salario_mensual'];
            // Sin salario registrado la carga cuenta como 0; con salario pero sin cuota queda sin dato
            $carga = $salario > 0 ? ($f['monto_cuota'] === null ? null : (float)$f['monto_cuota'] / $salario) : 0.0;
            $indice = $w['dias_mora_actual'] * min($dias / self::LIMITE_MORA_DIAS, 1.0)
                + $w['historial_atrasos'] * $historial
                + $w['carga_cuota_salario'] * min(($carga ?? 0.0) / self::LIMITE_CARGA, 1.0);
            $riesgo[] = [
                'numero_socio' => $f['numero_socio'],
                'numero_credito' => $f['numero_credito'],
                'tipo_credito' => $f['tipo_credito'],
                'unidad_trabajo' => $f['unidad_trabajo'],
                'indice_riesgo' => round($indice, 3),
                'monto_en_riesgo' => $this->f($f['saldo_actual']),
                'dias_mora_actual' => $dias,
                'historial_atrasos' => round($historial, 3),
                'carga_cuota_salario' => $carga === null ? null : round($carga, 3),
            ];
        }
        // Mayor índice primero, luego mayor monto en riesgo, luego número de crédito ascendente
        usort($riesgo, function ($a, $b) {
            return ($b['indice_riesgo'] <=> $a['indice_riesgo'])
                ?: (($b['monto_en_riesgo'] ?? -INF) <=> ($a['monto_en_riesgo'] ?? -INF))
                ?: strcmp((string)$a['numero_credito'], (string)$b['numero_credito']);
        });

        return [
            'socios_en_riesgo' => array_slice($riesgo, 0, 100),
            'factores_riesgo' => $w,
            'limites' => ['dias_mora' => self::LIMITE_MORA_DIAS, 'carga_cuota_salario' => self::LIMITE_CARGA],
        ];
    }

    /** Segmento único por socio, por reglas en orden de prioridad. */
    private function segmentacionSocios()
    {
        $hoy = $this->hoy;
        $hace6m = "DATE_SUB('$hoy', INTERVAL 6 MONTH)";
        $filas = $this->filas("
            SELECT t.segmento, COUNT(*) AS n, AVG(t.saldo) AS saldo
            FROM (SELECT CASE WHEN m.socio_id IS NOT NULL THEN 0
                              WHEN s.fecha_alta >= $hace6m THEN 1
                              WHEN cr.socio_id IS NOT NULL THEN 2
                              WHEN ap.ultima >= $hace6m THEN 3
                              ELSE 4 END AS segmento,
                         COALESCE(ah.saldo, 0) AS saldo
                  FROM socios s
                  LEFT JOIN (SELECT DISTINCT c.socio_id
                             FROM amortizacion a JOIN creditos c ON c.id = a.credito_id
                             WHERE " . $this->vigente() . ' AND ' . $this->cuotaVencida(['pendiente', 'parcial']) . ") m ON m.socio_id = s.id
                  LEFT JOIN (SELECT DISTINCT c.socio_id FROM creditos c WHERE " . $this->vigente() . ") cr ON cr.socio_id = s.id
                  LEFT JOIN (SELECT socio_id, SUM(saldo) AS saldo FROM cuentas_ahorro GROUP BY socio_id) ah ON ah.socio_id = s.id
                  LEFT JOIN (SELECT ca.socio_id, MAX(mv.fecha) AS ultima
                             FROM movimientos_ahorro mv JOIN cuentas_ahorro ca ON ca.id = mv.cuenta_id
                             WHERE mv.tipo = 'aportacion' GROUP BY ca.socio_id) ap ON ap.socio_id = s.id) t
            GROUP BY t.segmento");
        $porSegmento = [];
        foreach ($filas as $f) {
            $porSegmento[(int)$f['segmento']] = $f;
        }

        $clusters = [];
        foreach (self::SEGMENTOS as $i => $seg) {
            if (isset($porSegmento[$i])) {
                $clusters[] = [
                    'id' => $i + 1, 'nombre' => $seg[0], 'tamaño' => (int)$porSegmento[$i]['n'],
                    'caracteristicas' => $seg[1], 'saldo_promedio' => $this->f($porSegmento[$i]['saldo']),
                ];
            }
        }
        return ['clusters' => $clusters];
    }

    /** Resumen de la cartera vigente y su distribución por plazo. */
    private function analisisCartera()
    {
        $total = $this->filas('SELECT SUM(c.saldo_actual) AS total, AVG(c.tasa_interes) AS tasa FROM creditos c WHERE ' . $this->vigente())[0];
        $cartera = (float)$total['total'];

        $vencida = (float)$this->filas(
            'SELECT SUM(a.monto_total - COALESCE(a.monto_pagado, 0)) AS v
             FROM amortizacion a JOIN creditos c ON c.id = a.credito_id
             WHERE ' . $this->vigente() . ' AND ' . $this->cuotaVencida(['pendiente', 'parcial'])
        )[0]['v'];

        $plazos = $this->filas(
            'SELECT c.plazo_meses, SUM(c.saldo_actual) AS monto, COUNT(*) AS cantidad
             FROM creditos c WHERE ' . $this->vigente() . ' GROUP BY c.plazo_meses ORDER BY c.plazo_meses'
        );

        return [
            'resumen' => [
                'cartera_total' => $this->f($cartera),
                'cartera_vigente' => $this->f($cartera - $vencida),
                'cartera_vencida' => $this->f($vencida),
                'indice_morosidad' => $cartera ? $this->f($vencida / $cartera * 100) : 0.0,
                'promedio_tasa_interes' => $this->f((float)$total['tasa'] * 100),
            ],
            'distribucion_plazos' => array_map(function ($p) {
                return [
                    'plazo' => $p['plazo_meses'] === null ? 'Sin plazo' : $p['plazo_meses'] . ' meses',
                    'monto' => $this->f($p['monto']),
                    'cantidad' => (int)$p['cantidad'],
                ];
            }, $plazos),
        ];
    }
}
