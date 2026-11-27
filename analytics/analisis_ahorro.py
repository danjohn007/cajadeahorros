"""Ahorro y perfil de socios."""
from pyspark.sql import functions as F

from common import load_table, save


def run(spark):
    print("[ahorro] ahorro y socios")
    mov = load_table(spark, "movimientos_ahorro")
    cuentas = load_table(spark, "cuentas_ahorro").select(
        F.col("id").alias("cuenta_id"), "socio_id", "saldo"
    )
    socios = load_table(spark, "socios")
    unidades = load_table(spark, "unidades_trabajo").select(
        F.col("id").alias("unidad_trabajo_id"), F.col("nombre").alias("unidad_trabajo")
    )

    # 1. Evolucion mensual: aportaciones, retiros, intereses y flujo neto
    mensual = (
        mov.withColumn("mes", F.date_format("fecha", "yyyy-MM"))
        .groupBy("mes")
        .pivot("tipo", ["aportacion", "retiro", "interes", "ajuste"])
        .agg(F.round(F.sum("monto"), 2))
        .fillna(0)
        .withColumn("flujo_neto", F.round(F.col("aportacion") + F.col("interes") - F.col("retiro"), 2))
        .orderBy("mes")
    )
    save(mensual, "ahorro_evolucion_mensual")

    # 2. Origen de las aportaciones
    save(
        mov.filter(F.col("tipo") == "aportacion")
        .groupBy("origen")
        .agg(F.count("*").alias("movimientos"), F.round(F.sum("monto"), 2).alias("monto"))
        .orderBy(F.desc("monto")),
        "ahorro_origen_aportaciones",
    )

    # 3. Retencion: aportacion en los ultimos 6 meses vs. sin actividad
    ultima = (
        mov.filter(F.col("tipo") == "aportacion")
        .groupBy("cuenta_id")
        .agg(F.max("fecha").alias("ultima_aportacion"))
    )
    estado = (
        cuentas.join(ultima, "cuenta_id", "left")
        .join(socios.select(F.col("id").alias("socio_id"), "unidad_trabajo_id"), "socio_id")
        .withColumn(
            "actividad",
            F.when(F.col("ultima_aportacion") >= F.add_months(F.current_date(), -6), "activo_6m")
            .when(F.col("ultima_aportacion").isNotNull(), "inactivo_6m_o_mas")
            .otherwise("sin_aportaciones"),
        )
    )
    save(
        estado.groupBy("actividad")
        .agg(F.count("*").alias("cuentas"), F.round(F.sum("saldo"), 2).alias("saldo_total"))
        .orderBy("actividad"),
        "ahorro_retencion",
    )

    # 4. Ahorro por unidad de trabajo
    perfil = (
        estado.join(unidades, "unidad_trabajo_id", "left")
        .fillna({"unidad_trabajo": "Sin unidad"})
        .groupBy("unidad_trabajo")
        .agg(
            F.countDistinct("socio_id").alias("socios"),
            F.round(F.sum("saldo"), 2).alias("ahorro_total"),
            F.round(F.avg("saldo"), 2).alias("ahorro_promedio"),
        )
        .orderBy(F.desc("ahorro_total"))
    )
    save(perfil, "socios_ahorro_por_unidad")

    # 5. Perfil demografico de los socios
    demo = (
        socios.withColumn("edad", F.floor(F.months_between(F.current_date(), "fecha_nacimiento") / 12))
        .withColumn(
            "grupo_edad",
            F.when(F.col("edad") < 30, "<30")
            .when(F.col("edad") < 40, "30-39")
            .when(F.col("edad") < 50, "40-49")
            .when(F.col("edad") < 60, "50-59")
            .when(F.col("edad").isNotNull(), "60+")
            .otherwise("sin dato"),
        )
        .groupBy("grupo_edad", "genero")
        .agg(F.count("*").alias("socios"), F.round(F.avg("salario_mensual"), 2).alias("salario_promedio"))
        .orderBy("grupo_edad", "genero")
    )
    save(demo, "socios_perfil_demografico")
