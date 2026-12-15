# Analítica de la caja de ahorros (SQL + PHP)

`ejecutar.php` calcula los reportes con consultas SQL sobre la base de datos de la app y guarda cada uno
como JSON en la tabla `analytics_resultados`. El **Panel de analítica** y **Análisis de Datos** solo leen esa
tabla, así que abrir las pantallas es instantáneo. Solo hace `SELECT` sobre las tablas del sistema; lo único
que escribe es `analytics_resultados`.

No necesita Python, Java ni Spark: solo PHP 7.4+ y MySQL 5.7+ (o MariaDB 10.x), lo mismo que la app.
Con los datos de una caja de ahorros termina en menos de un segundo.

## Puesta en marcha

1. Aplica `database/update_v2.15.sql` (crea `analytics_resultados`); si ya corriste `database/produccion_cajasnte40.sql`, ya está.
2. Prueba a mano, desde la raíz del sitio (terminal de cPanel o SSH):
   ```bash
   php analytics/ejecutar.php            # los cuatro módulos
   php analytics/ejecutar.php mora       # solo uno: mora | ahorro | creditos | modelos | cubos
   ```
   Imprime cada reporte publicado y termina con código 1 si algún módulo falló (los demás se publican igual).
3. Prográmalo en **cPanel > Trabajos de Cron**. Por ejemplo, todas las noches a las 2:00:
   ```
   0 2 * * *  /usr/local/bin/php /home4/cajasnte40/public_html/sistema/analytics/ejecutar.php >> /home4/cajasnte40/analytics.log 2>&1
   ```
   - La ruta de arriba es la de https://cajasnte40.online/sistema (cuenta `cajasnte40` en cPanel); ajústala si cambia. Si `/usr/local/bin/php` no existe, usa la que muestre
     **MultiPHP Manager** (por ejemplo `/opt/cpanel/ea-php82/root/usr/bin/php`).
   - Deja el log fuera de `public_html`.

Usa las credenciales de `config/config.php` (o las variables de entorno `DB_HOST`, `DB_NAME`, `DB_USER`,
`DB_PASS`), es decir, el mismo usuario de base de datos que la app. No hay que crear usuarios nuevos.

`ejecutar.php` responde 404 si se abre desde el navegador y `.htaccess` bloquea esta carpeta.

## Qué calcula

| Módulo | Clave publicada | Contenido |
|---|---|---|
| `mora` | `mora_antiguedad_saldos` | Saldo vencido por rango de días (1-30, 31-60, 61-90, 90+) |
| | `mora_por_tipo_credito` | Cartera, saldo vencido e índice de morosidad por tipo |
| | `mora_por_unidad_trabajo` | Lo mismo por unidad de trabajo |
| | `mora_top_riesgo` | 100 créditos con mayor puntaje de riesgo (0-100) |
| `ahorro` | `ahorro_evolucion_mensual` | Aportaciones, retiros, intereses y flujo neto por mes |
| | `ahorro_origen_aportaciones` | Aportaciones por origen (nómina, ventanilla, transferencia) |
| | `ahorro_retencion` | Cuentas activas, inactivas (6+ meses) y sin aportaciones |
| | `socios_ahorro_por_unidad` | Socios, ahorro total y promedio por unidad |
| | `socios_perfil_demografico` | Socios y salario promedio por grupo de edad y género |
| `creditos` | `creditos_colocacion_mensual` | Créditos y monto colocado por mes |
| | `creditos_aprobacion_por_tipo` | Tasa de rechazo y días de resolución |
| | `creditos_ingresos_mensuales` | Capital, intereses y mora cobrados por mes |
| | `creditos_cartera_por_tipo` | Saldo vigente, ticket promedio, castigados y liquidados |
| `cubos` | `cubo_cartera`, `cubo_colocacion`, `cubo_cobranza`, `cubo_ahorro`, `cubo_ahorro_cuentas`, `cubo_cuotas_futuras`, `cubo_puntualidad` | Detalle por mes, tipo de crédito y unidad de trabajo. Es lo que usa el Panel de analítica para filtrar y proyectar sin consultar al servidor |
| `modelos` | `modelo_comportamiento_pago` | % de cuotas puntuales, atrasadas (1-30 días) y muy atrasadas, por mes y por tipo |
| | `modelo_prediccion_morosidad` | Índice de riesgo 0-1 por crédito vigente |
| | `modelo_segmentacion_socios` | Cada socio en un segmento: en mora, nuevo, deudor responsable, ahorrador activo o inactivo |
| | `modelo_analisis_cartera` | Cartera total, al corriente y vencida, morosidad y distribución por plazo |

## Panel de analítica

El panel (`/analisis/panel`) carga los cubos una sola vez y el navegador recalcula indicadores y gráficas al
cambiar el periodo, el tipo de crédito o la unidad de trabajo. Un clic en una barra o sector de las gráficas
activa ese filtro (otro clic lo quita). Cada gráfica tiene "Ver tabla" con los mismos números. Usa
[ApexCharts](https://apexcharts.com/) desde un CDN, igual que el resto de la app carga Tailwind y Chart.js.
Si el panel avisa que faltan datos, corre `php analytics/ejecutar.php cubos`.

Secciones del panel:

- **Resumen:** indicadores, gráfica principal (colocación, cobranza o ahorro) y morosidad por tipo.
- **Cartera y mora:** cartera por tipo, morosidad por unidad, cartera por plazo y créditos de mayor riesgo.
- **Ahorro y socios:** flujo mensual, origen de aportaciones, ahorro por unidad y actividad de las cuentas.
- **Proyección:** cobranza esperada de los próximos 3, 6 o 12 meses. Toma las cuotas por vencer de los créditos
  vigentes y las reparte según la puntualidad de pago de los últimos 24 meses (a tiempo, con atraso de hasta 30
  días, o en riesgo de no cobrarse), calculada sobre el monto de cada cuota. También muestra cómo crecería el
  saldo vencido si no se recupera nada. Es una estimación basada en el historial, no una garantía; avisa cuando
  hay pocas cuotas en el historial con los filtros elegidos.
- **Diagnóstico:** puntualidad de pago por mes, créditos con mayor índice de riesgo de caer en mora (con los
  factores que lo explican) y segmentación de socios.

El botón **Ejecutar** de Análisis de Datos no recalcula: toma el último resultado publicado y aplica los
filtros que se resuelven al momento (rango de fechas en comportamiento de pago, umbral en predicción de
morosidad). Las pantallas muestran la fecha de la última actualización.

## Definiciones

- **Cartera vigente:** créditos con estatus `activo` o `formalizado`.
- **Cuota vencida:** estatus `vencido`, o `pendiente`/`parcial` con fecha de vencimiento pasada. Todos los
  reportes usan este mismo criterio, así que las cifras de mora coinciden entre pantallas.
- **Índice de morosidad:** saldo vencido (cuotas) dividido entre saldo de cartera. Es una aproximación: suma
  cuotas vencidas, no el saldo insoluto completo de los créditos en mora.
- **Puntaje de riesgo (0-100, `mora_top_riesgo`):** 50 puntos por días de mora (tope 90 días), 30 por la
  proporción del saldo vencido sobre el saldo actual y 20 por la carga cuota/salario (tope 40%).
- **Índice de riesgo (0-1, `modelo_prediccion_morosidad`):** 45% días de mora actual (tope 90 días), 35%
  proporción de cuotas pagadas con atraso y 20% carga cuota/salario (tope 40%). Los pesos están en
  `Analytics::PESOS_RIESGO`.

Ambos son reglas explicables, no modelos entrenados: con pocas decenas o cientos de créditos, un modelo
estadístico daría cifras que parecen precisas sin serlo.

## Dónde está el código

- `Analytics.php`: una consulta SQL por reporte, agrupadas por módulo.
- `ejecutar.php`: punto de entrada por línea de comandos.
