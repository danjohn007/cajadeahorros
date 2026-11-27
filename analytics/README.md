# Análisis de datos con PySpark

Scripts que leen la base de datos de la caja de ahorros y generan reportes agregados en CSV.
Corren fuera de la app PHP y no modifican la base (solo lectura).

## Requisitos

- Python 3.10 a 3.13
- Java 17 o 21 (recomendado). Con Java 18-23 funciona gracias a una opción en `common.py`; con Java 24+ no.
- `pip install -r requirements.txt`

## Uso

```bash
# Desde la base MySQL (mismas variables que config/config.php)
export DB_HOST=... DB_NAME=... DB_USER=... DB_PASS=...
python run_all.py            # los tres análisis
python run_all.py mora       # solo uno: mora | ahorro | creditos | modelos
```

En PowerShell: `$env:DB_HOST="..."; $env:DB_NAME="..."; ...`

Sin acceso directo a la base, exporta las tablas a CSV (`<tabla>.csv` con encabezados) y usa:

```bash
export ANALYTICS_CSV_DIR=/ruta/a/csv
python run_all.py
```

Tablas que se leen: `creditos`, `amortizacion`, `tipos_credito`, `pagos_credito`, `socios`,
`unidades_trabajo`, `cuentas_ahorro`, `movimientos_ahorro`.

## Verlos en el sitio

El panel **Análisis de Datos > Panel de analítica** (`/analisis/panel`, solo administrador y programador) lee los
resultados de la tabla `analytics_resultados`. El sitio no ejecuta Spark: PySpark corre aparte y publica.

1. Aplica `database/update_v2.15.sql` en la base (crea `analytics_resultados`).
2. Crea un usuario para PySpark con solo lectura más escritura en esa tabla:
   ```sql
   GRANT SELECT ON <base>.* TO 'analytics'@'%';
   GRANT INSERT, UPDATE ON <base>.analytics_resultados TO 'analytics'@'%';
   ```
3. Ejecuta con `--publicar`:
   ```bash
   python run_all.py --publicar
   ```
4. Para mantenerlo al día, prográmalo (por ejemplo cada noche) en la máquina donde corre Spark:
   `0 2 * * * cd /ruta/analytics && python run_all.py --publicar`

Si el hosting del sitio no tiene Python ni Java, corre los scripts desde otra máquina con acceso a la base de datos.
El panel muestra la fecha de la última actualización.

Los resultados quedan en `analytics/output/` (o en `ANALYTICS_OUTPUT_DIR`). Esa carpeta no se sube a git
porque contiene datos de socios.

## Reportes

| Análisis | Archivo | Contenido |
|---|---|---|
| Mora | `mora_antiguedad_saldos` | Saldo vencido por rango de días (1-30, 31-60, 61-90, 90+) |
| | `mora_por_tipo_credito` | Cartera, saldo vencido e índice de morosidad por tipo |
| | `mora_por_unidad_trabajo` | Lo mismo por unidad de trabajo |
| | `mora_top_riesgo` | 100 créditos con mayor puntaje de riesgo |
| Ahorro | `ahorro_evolucion_mensual` | Aportaciones, retiros, intereses y flujo neto por mes |
| | `ahorro_origen_aportaciones` | Aportaciones por origen (nómina, ventanilla, transferencia) |
| | `ahorro_retencion` | Cuentas activas, inactivas (6+ meses) y sin aportaciones |
| | `socios_ahorro_por_unidad` | Socios, ahorro total y promedio por unidad |
| | `socios_perfil_demografico` | Socios y salario promedio por grupo de edad y género |
| Créditos | `creditos_colocacion_mensual` | Créditos y monto colocado por mes |
| | `creditos_aprobacion_por_tipo` | Tasa de rechazo y días de resolución |
| | `creditos_ingresos_mensuales` | Capital, intereses y mora cobrados por mes |
| | `creditos_cartera_por_tipo` | Saldo vigente, ticket promedio, castigados y liquidados |

## Los 4 análisis del módulo "Análisis de Datos"

`python run_all.py --publicar modelos` calcula, con datos reales, los cuatro análisis que ofrece la pantalla
**Análisis de Datos** (antes mostraban cifras de ejemplo escritas en el código):

| Análisis | Clave publicada | Qué calcula |
|---|---|---|
| Comportamiento de pago | `modelo_comportamiento_pago` | % de cuotas puntuales, atrasadas (1-30 días) y muy atrasadas, por mes y por tipo de crédito |
| Predicción de morosidad | `modelo_prediccion_morosidad` | Índice de riesgo 0-1 por crédito vigente |
| Segmentación de socios | `modelo_segmentacion_socios` | Cada socio en un segmento: en mora, nuevo, deudor responsable, ahorrador activo o inactivo |
| Análisis de cartera | `modelo_analisis_cartera` | Cartera total, al corriente y vencida, morosidad y distribución por plazo |

El botón **Ejecutar** del sitio no corre Spark: toma el último resultado publicado y aplica los filtros que se pueden
resolver al momento (rango de fechas en comportamiento de pago, umbral en predicción de morosidad).

El **índice de riesgo** es una regla explicable, no un modelo entrenado: 45% días de mora actual (tope 90 días),
35% proporción de cuotas pagadas con atraso y 20% carga cuota/salario (tope 40%). Con pocas decenas o cientos de
créditos, un modelo estadístico daría cifras que parecen precisas sin serlo.

## Definiciones

- **Cartera vigente:** créditos con estatus `activo` o `formalizado`.
- **Cuota vencida:** estatus `vencido`, o `pendiente` con fecha de vencimiento pasada.
- **Índice de morosidad:** saldo vencido (cuotas) dividido entre saldo de cartera. Es una aproximación: suma cuotas
  vencidas, no el saldo insoluto completo de los créditos en mora.
- **Puntaje de riesgo (0-100):** 50 puntos por días de mora (tope 90 días), 30 por la proporción del saldo
  vencido sobre el saldo actual y 20 por la carga cuota/salario (tope 40%). Es una regla simple para priorizar
  cobranza, no un modelo estadístico.

## Seguridad

Las credenciales se leen solo de variables de entorno. Usa un usuario de base de datos con permisos de solo lectura.
