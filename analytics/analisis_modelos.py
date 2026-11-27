"""Los 4 analisis del modulo "Analisis de Datos" del sitio, con datos reales.

Cada uno se publica como un objeto JSON (clave modelo_<tipo>) con la misma forma que
espera la pantalla de resultados:

  modelo_comportamiento_pago    metricas, tendencias, por_tipo_credito
  modelo_prediccion_morosidad   socios_en_riesgo, factores_riesgo
  modelo_segmentacion_socios    clusters
  modelo_analisis_cartera       resumen, distribucion_plazos

Son reglas explicables sobre el historial de pagos, no modelos estadisticos entrenados:
con las pocas decenas o cientos de creditos de una caja de ahorros un modelo entrenado
daria cifras que parecen precisas sin serlo.
"""
from pyspark.sql import functions as F

from common import load_table, save_json

# Peso de cada factor en el indice de riesgo (suman 1.0)
PESOS_RIESGO = {"dias_mora_actual": 0.45, "historial_atrasos": 0.35, "carga_cuota_salario": 0.20}
LIMITE_MORA_DIAS = 90      # a partir de aqui el factor de mora ya pesa al maximo
LIMITE_CARGA = 0.40        # cuota/salario a partir del cual la carga pesa al maximo
LIMITE_ATRASADO = 30       # mas de 30 dias de atraso = "muy atrasado"


def _num(v, nd=2):
    return None if v is None else round(float(v), nd)


def comportamiento_pago(creditos, amort, tipos):
    """Puntualidad de las cuotas ya exigibles (vencimiento anterior a hoy)."""
    hoy = F.current_date()
    cuotas = (
        amort.filter(F.col("fecha_vencimiento") < hoy)
        .join(creditos.select(F.col("id").alias("credito_id"), "tipo_credito_id"), "credito_id")
        .withColumn(
            "fecha_cierre",
            F.when(F.col("estatus") == "pagado", F.coalesce("fecha_pago", "fecha_vencimiento")).otherwise(hoy),
        )
        .withColumn("dias", F.datediff("fecha_cierre", "fecha_vencimiento"))
        .withColumn(
            "clase",
            F.when(F.col("dias") <= 0, "puntual")
            .when(F.col("dias") <= LIMITE_ATRASADO, "atrasado")
            .otherwise("muy_atrasado"),
        )
        .withColumn("mes", F.date_format("fecha_vencimiento", "yyyy-MM"))
        .cache()
    )

    def conteos(df, *claves):
        return df.groupBy(*claves).agg(
            F.count("*").alias("cuotas"),
            F.sum(F.when(F.col("clase") == "puntual", 1).otherwise(0)).alias("puntual_n"),
            F.sum(F.when(F.col("clase") == "atrasado", 1).otherwise(0)).alias("atrasado_n"),
            F.sum(F.when(F.col("clase") == "muy_atrasado", 1).otherwise(0)).alias("muy_atrasado_n"),
        )

    def pct(fila, campo):
        return round(fila[campo] / fila["cuotas"] * 100, 1) if fila["cuotas"] else 0.0

    total = conteos(cuotas).collect()
    prom = cuotas.filter(F.col("dias") > 0).agg(F.avg("dias")).collect()[0][0]
    if total and total[0]["cuotas"]:
        t = total[0]
        metricas = {
            "tasa_pago_puntual": pct(t, "puntual_n"),
            "tasa_pago_atrasado": pct(t, "atrasado_n"),
            "tasa_pago_muy_atrasado": pct(t, "muy_atrasado_n"),
            "promedio_dias_atraso": _num(prom, 1) or 0.0,
        }
    else:
        metricas = {"tasa_pago_puntual": 0.0, "tasa_pago_atrasado": 0.0,
                    "tasa_pago_muy_atrasado": 0.0, "promedio_dias_atraso": 0.0}

    tendencias = [
        {
            "mes": f["mes"], "cuotas": f["cuotas"],
            "puntual": pct(f, "puntual_n"), "atrasado": pct(f, "atrasado_n"),
            "muy_atrasado": pct(f, "muy_atrasado_n"),
            "puntual_n": f["puntual_n"], "atrasado_n": f["atrasado_n"], "muy_atrasado_n": f["muy_atrasado_n"],
        }
        for f in conteos(cuotas, "mes").orderBy("mes").collect()
    ]

    por_tipo = [
        {
            "tipo_credito": f["tipo_credito"] or "Sin tipo", "cuotas": f["cuotas"],
            "puntual": pct(f, "puntual_n"), "atrasado": pct(f, "atrasado_n"),
            "muy_atrasado": pct(f, "muy_atrasado_n"),
        }
        for f in conteos(cuotas.join(tipos, "tipo_credito_id", "left"), "tipo_credito")
        .orderBy(F.desc("cuotas")).collect()
    ]
    return cuotas, {"metricas": metricas, "tendencias": tendencias, "por_tipo_credito": por_tipo}


def prediccion_morosidad(creditos, socios, cuotas):
    """Indice de riesgo 0-1 por credito vigente, con factores visibles."""
    hoy = F.current_date()
    historial = cuotas.groupBy("credito_id").agg(
        F.avg(F.when(F.col("dias") > 0, 1.0).otherwise(0.0)).alias("historial_atrasos"),
        F.max(F.when((F.col("estatus") != "pagado") & (F.col("dias") > 0), F.col("dias"))).alias("dias_mora_actual"),
    )
    base = (
        creditos.filter(F.col("estatus").isin("activo", "formalizado"))
        .join(historial, creditos["id"] == historial["credito_id"], "left")
        .join(socios.select(F.col("id").alias("socio_id"), "numero_socio", "salario_mensual"), "socio_id", "left")
        .fillna({"historial_atrasos": 0.0, "dias_mora_actual": 0})
        .withColumn(
            "carga_cuota_salario",
            F.when(F.col("salario_mensual") > 0, F.col("monto_cuota") / F.col("salario_mensual")).otherwise(0.0),
        )
        .withColumn(
            "indice_riesgo",
            F.round(
                PESOS_RIESGO["dias_mora_actual"] * F.least(F.col("dias_mora_actual") / LIMITE_MORA_DIAS, F.lit(1.0))
                + PESOS_RIESGO["historial_atrasos"] * F.col("historial_atrasos")
                + PESOS_RIESGO["carga_cuota_salario"]
                * F.least(F.coalesce(F.col("carga_cuota_salario"), F.lit(0.0)) / LIMITE_CARGA, F.lit(1.0)),
                3,
            ),
        )
    )
    filas = (
        base.select(
            "numero_socio", "numero_credito", "indice_riesgo",
            F.round("saldo_actual", 2).alias("monto_en_riesgo"),
            "dias_mora_actual",
            F.round("historial_atrasos", 3).alias("historial_atrasos"),
            F.round("carga_cuota_salario", 3).alias("carga_cuota_salario"),
        )
        .orderBy(F.desc("indice_riesgo"), F.desc("monto_en_riesgo"), "numero_credito")
        .limit(100)
        .collect()
    )
    return {
        "socios_en_riesgo": [
            {
                "numero_socio": f["numero_socio"], "numero_credito": f["numero_credito"],
                "indice_riesgo": _num(f["indice_riesgo"], 3), "monto_en_riesgo": _num(f["monto_en_riesgo"]),
                "dias_mora_actual": f["dias_mora_actual"], "historial_atrasos": _num(f["historial_atrasos"], 3),
                "carga_cuota_salario": _num(f["carga_cuota_salario"], 3),
            }
            for f in filas
        ],
        "factores_riesgo": PESOS_RIESGO,
        "limites": {"dias_mora": LIMITE_MORA_DIAS, "carga_cuota_salario": LIMITE_CARGA},
    }


SEGMENTOS = [
    ("Socios en mora", "Tienen cuotas vencidas sin pagar"),
    ("Socios nuevos", "Dados de alta en los ultimos 6 meses"),
    ("Deudores responsables", "Credito vigente y al corriente"),
    ("Ahorradores activos", "Sin credito vigente, con aportaciones en los ultimos 6 meses"),
    ("Socios inactivos", "Sin credito vigente ni aportaciones en 6 meses"),
]


def segmentacion_socios(creditos, amort, socios, cuentas, mov):
    """Segmento unico por socio, por reglas en orden de prioridad."""
    hoy = F.current_date()
    vigentes = creditos.filter(F.col("estatus").isin("activo", "formalizado"))
    en_mora = (
        amort.join(vigentes.select(F.col("id").alias("credito_id"), "socio_id"), "credito_id")
        .filter(
            (F.col("estatus") == "vencido")
            | ((F.col("estatus").isin("pendiente", "parcial")) & (F.col("fecha_vencimiento") < hoy))
        )
        .select("socio_id").distinct().withColumn("en_mora", F.lit(1))
    )
    con_credito = vigentes.select("socio_id").distinct().withColumn("con_credito", F.lit(1))
    ahorro = cuentas.groupBy("socio_id").agg(F.sum("saldo").alias("saldo_ahorro"))
    aporta = (
        mov.filter(F.col("tipo") == "aportacion")
        .join(cuentas.select(F.col("id").alias("cuenta_id"), "socio_id"), "cuenta_id")
        .groupBy("socio_id").agg(F.max("fecha").alias("ultima_aportacion"))
    )
    base = (
        socios.select(F.col("id").alias("socio_id"), "fecha_alta")
        .join(en_mora, "socio_id", "left").join(con_credito, "socio_id", "left")
        .join(ahorro, "socio_id", "left").join(aporta, "socio_id", "left")
        .fillna({"en_mora": 0, "con_credito": 0, "saldo_ahorro": 0.0})
        .withColumn("aporta_6m", F.col("ultima_aportacion") >= F.add_months(hoy, -6))
        .withColumn(
            "segmento",
            F.when(F.col("en_mora") == 1, SEGMENTOS[0][0])
            .when(F.col("fecha_alta") >= F.add_months(hoy, -6), SEGMENTOS[1][0])
            .when(F.col("con_credito") == 1, SEGMENTOS[2][0])
            .when(F.col("aporta_6m"), SEGMENTOS[3][0])
            .otherwise(SEGMENTOS[4][0]),
        )
    )
    conteo = {
        f["segmento"]: f
        for f in base.groupBy("segmento")
        .agg(F.count("*").alias("n"), F.avg("saldo_ahorro").alias("saldo"))
        .collect()
    }
    clusters = []
    for i, (nombre, descripcion) in enumerate(SEGMENTOS, start=1):
        f = conteo.get(nombre)
        if f:
            clusters.append({"id": i, "nombre": nombre, "tamaño": f["n"],
                             "caracteristicas": descripcion, "saldo_promedio": _num(f["saldo"])})
    return {"clusters": clusters}


def analisis_cartera(creditos, amort):
    """Resumen de cartera vigente y su distribucion por plazo."""
    hoy = F.current_date()
    vigentes = creditos.filter(F.col("estatus").isin("activo", "formalizado"))
    total = vigentes.agg(
        F.sum("saldo_actual").alias("total"), F.avg("tasa_interes").alias("tasa")
    ).collect()[0]
    cartera_total = float(total["total"] or 0)

    vencida = (
        amort.join(vigentes.select(F.col("id").alias("credito_id")), "credito_id")
        .filter(
            (F.col("estatus") == "vencido")
            | ((F.col("estatus").isin("pendiente", "parcial")) & (F.col("fecha_vencimiento") < hoy))
        )
        .agg(F.sum(F.col("monto_total") - F.coalesce(F.col("monto_pagado"), F.lit(0.0))).alias("v"))
        .collect()[0]["v"]
    )
    cartera_vencida = float(vencida or 0)
    plazos = (
        vigentes.groupBy("plazo_meses")
        .agg(F.sum("saldo_actual").alias("monto"), F.count("*").alias("cantidad"))
        .orderBy("plazo_meses").collect()
    )
    return {
        "resumen": {
            "cartera_total": _num(cartera_total),
            "cartera_vigente": _num(cartera_total - cartera_vencida),
            "cartera_vencida": _num(cartera_vencida),
            "indice_morosidad": _num(cartera_vencida / cartera_total * 100) if cartera_total else 0.0,
            "promedio_tasa_interes": _num((total["tasa"] or 0) * 100, 2),
        },
        "distribucion_plazos": [
            {"plazo": f"{p['plazo_meses']} meses", "monto": _num(p["monto"]), "cantidad": p["cantidad"]}
            for p in plazos
        ],
    }


def run(spark):
    print("[modelos] comportamiento, riesgo, segmentacion y cartera")
    creditos = load_table(spark, "creditos")
    amort = load_table(spark, "amortizacion")
    tipos = load_table(spark, "tipos_credito").select(
        F.col("id").alias("tipo_credito_id"), F.col("nombre").alias("tipo_credito")
    )
    socios = load_table(spark, "socios")
    cuentas = load_table(spark, "cuentas_ahorro").select(F.col("id"), "socio_id", "saldo")
    mov = load_table(spark, "movimientos_ahorro")

    cuotas, comportamiento = comportamiento_pago(creditos, amort, tipos)
    save_json(comportamiento, "modelo_comportamiento_pago")
    save_json(prediccion_morosidad(creditos, socios, cuotas), "modelo_prediccion_morosidad")
    save_json(segmentacion_socios(creditos, amort, socios, cuentas, mov), "modelo_segmentacion_socios")
    save_json(analisis_cartera(creditos, amort), "modelo_analisis_cartera")
