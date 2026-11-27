"""Mora y riesgo de cartera."""
from pyspark.sql import functions as F

from common import load_table, save


def run(spark):
    print("[mora] cartera y riesgo")
    creditos = load_table(spark, "creditos")
    amort = load_table(spark, "amortizacion")
    tipos = load_table(spark, "tipos_credito").select(
        F.col("id").alias("tipo_credito_id"), F.col("nombre").alias("tipo_credito")
    )
    socios = load_table(spark, "socios").select(
        F.col("id").alias("socio_id"), "numero_socio", "unidad_trabajo_id", "salario_mensual"
    )
    unidades = load_table(spark, "unidades_trabajo").select(
        F.col("id").alias("unidad_trabajo_id"), F.col("nombre").alias("unidad_trabajo")
    )

    vigentes = creditos.filter(F.col("estatus").isin("activo", "formalizado"))

    # Cuotas vencidas: marcadas vencido o pendientes con fecha pasada.
    vencidas = (
        amort.join(vigentes.select(F.col("id").alias("credito_id")), "credito_id")
        .filter(
            (F.col("estatus") == "vencido")
            | ((F.col("estatus") == "pendiente") & (F.col("fecha_vencimiento") < F.current_date()))
        )
        .withColumn("dias_mora", F.datediff(F.current_date(), F.col("fecha_vencimiento")))
        .withColumn(
            "saldo_vencido", F.col("monto_total") - F.coalesce(F.col("monto_pagado"), F.lit(0))
        )
        .withColumn(
            "rango_mora",
            F.when(F.col("dias_mora") <= 30, "1-30")
            .when(F.col("dias_mora") <= 60, "31-60")
            .when(F.col("dias_mora") <= 90, "61-90")
            .otherwise("90+"),
        )
    )

    # 1. Antiguedad de saldos vencidos
    save(
        vencidas.groupBy("rango_mora")
        .agg(
            F.countDistinct("credito_id").alias("creditos"),
            F.count("*").alias("cuotas"),
            F.round(F.sum("saldo_vencido"), 2).alias("saldo_vencido"),
        )
        .orderBy("rango_mora"),
        "mora_antiguedad_saldos",
    )

    # 2. Morosidad por tipo de credito (indice = saldo vencido / saldo de cartera)
    por_credito = vencidas.groupBy("credito_id").agg(
        F.sum("saldo_vencido").alias("saldo_vencido"), F.max("dias_mora").alias("dias_mora_max")
    )
    base = (
        vigentes.join(por_credito, vigentes["id"] == por_credito["credito_id"], "left")
        .drop("credito_id")
        .fillna({"saldo_vencido": 0})
        .join(tipos, "tipo_credito_id", "left")
    )
    save(
        base.groupBy("tipo_credito")
        .agg(
            F.count("*").alias("creditos_vigentes"),
            F.round(F.sum("saldo_actual"), 2).alias("cartera"),
            F.sum(F.when(F.col("saldo_vencido") > 0, 1).otherwise(0)).alias("creditos_en_mora"),
            F.round(F.sum("saldo_vencido"), 2).alias("saldo_vencido"),
        )
        .withColumn("indice_morosidad_pct", F.round(F.col("saldo_vencido") / F.col("cartera") * 100, 2))
        .orderBy(F.desc("indice_morosidad_pct")),
        "mora_por_tipo_credito",
    )

    # 3. Morosidad por unidad de trabajo
    con_socio = base.join(socios, "socio_id", "left")
    por_unidad = con_socio.join(unidades, "unidad_trabajo_id", "left").fillna(
        {"unidad_trabajo": "Sin unidad"}
    )
    save(
        por_unidad.groupBy("unidad_trabajo")
        .agg(
            F.count("*").alias("creditos_vigentes"),
            F.round(F.sum("saldo_actual"), 2).alias("cartera"),
            F.round(F.sum("saldo_vencido"), 2).alias("saldo_vencido"),
        )
        .withColumn("indice_morosidad_pct", F.round(F.col("saldo_vencido") / F.col("cartera") * 100, 2))
        .orderBy(F.desc("indice_morosidad_pct")),
        "mora_por_unidad_trabajo",
    )

    # 4. Socios de mayor riesgo: puntaje simple y explicable (0-100)
    #    50 pts por dias de mora (tope 90), 30 por peso del saldo vencido
    #    sobre el saldo, 20 por carga cuota/salario (tope 40%).
    riesgo = (
        con_socio.filter(F.col("saldo_vencido") > 0)
        .withColumn(
            "cuota_salario",
            F.when(F.col("salario_mensual") > 0, F.col("monto_cuota") / F.col("salario_mensual")),
        )
        .withColumn(
            "puntaje_riesgo",
            F.round(
                F.least(F.col("dias_mora_max") / 90, F.lit(1.0)) * 50
                + F.least(F.col("saldo_vencido") / F.col("saldo_actual"), F.lit(1.0)) * 30
                + F.least(F.coalesce(F.col("cuota_salario"), F.lit(0.0)) / 0.4, F.lit(1.0)) * 20,
                1,
            ),
        )
        .select(
            "numero_socio",
            "numero_credito",
            "dias_mora_max",
            F.round("saldo_vencido", 2).alias("saldo_vencido"),
            F.round("saldo_actual", 2).alias("saldo_actual"),
            F.round("cuota_salario", 3).alias("cuota_salario"),
            "puntaje_riesgo",
        )
        .orderBy(F.desc("puntaje_riesgo"), F.desc("saldo_vencido"), "numero_credito")
        .limit(100)
    )
    save(riesgo, "mora_top_riesgo")
