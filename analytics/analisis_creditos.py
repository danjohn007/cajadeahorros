"""Colocacion, rentabilidad y aprobacion de solicitudes."""
from pyspark.sql import functions as F

from common import load_table, save


def run(spark):
    print("[creditos] colocacion y rentabilidad")
    creditos = load_table(spark, "creditos")
    pagos = load_table(spark, "pagos_credito")
    tipos = load_table(spark, "tipos_credito").select(
        F.col("id").alias("tipo_credito_id"), F.col("nombre").alias("tipo_credito")
    )
    con_tipo = creditos.join(tipos, "tipo_credito_id", "left")

    # 1. Colocacion mensual (creditos otorgados)
    otorgados = creditos.filter(
        F.col("estatus").isin("autorizado", "formalizado", "activo", "liquidado")
    )
    save(
        otorgados.withColumn(
            "mes", F.date_format(F.coalesce("fecha_formalizacion", "fecha_autorizacion"), "yyyy-MM")
        )
        .filter(F.col("mes").isNotNull())
        .groupBy("mes")
        .agg(
            F.count("*").alias("creditos"),
            F.round(F.sum(F.coalesce("monto_autorizado", "monto_solicitado")), 2).alias("monto_colocado"),
            F.round(F.avg("tasa_interes"), 4).alias("tasa_promedio"),
        )
        .orderBy("mes"),
        "creditos_colocacion_mensual",
    )

    # 2. Aprobacion / rechazo por tipo de credito
    save(
        con_tipo.filter(F.col("estatus") != "solicitud")
        .groupBy("tipo_credito")
        .agg(
            F.count("*").alias("resueltas"),
            F.sum(F.when(F.col("estatus") == "rechazado", 1).otherwise(0)).alias("rechazadas"),
            F.round(F.avg(F.datediff("fecha_autorizacion", "fecha_solicitud")), 1).alias(
                "dias_promedio_resolucion"
            ),
        )
        .withColumn("tasa_rechazo_pct", F.round(F.col("rechazadas") / F.col("resueltas") * 100, 2))
        .orderBy(F.desc("resueltas")),
        "creditos_aprobacion_por_tipo",
    )

    # 3. Ingresos por intereses y mora, por mes
    save(
        pagos.withColumn("mes", F.date_format("fecha_pago", "yyyy-MM"))
        .groupBy("mes")
        .agg(
            F.round(F.sum("monto_capital"), 2).alias("capital_cobrado"),
            F.round(F.sum("monto_interes"), 2).alias("intereses_cobrados"),
            F.round(F.sum(F.coalesce("monto_mora", F.lit(0.0))), 2).alias("mora_cobrada"),
            F.round(F.sum("monto"), 2).alias("total_cobrado"),
        )
        .orderBy("mes"),
        "creditos_ingresos_mensuales",
    )

    # 4. Cartera por tipo: saldo, ticket promedio y castigos
    vigente = F.col("estatus").isin("activo", "formalizado")
    save(
        con_tipo.filter(F.col("estatus").isin("activo", "formalizado", "castigado", "liquidado"))
        .groupBy("tipo_credito")
        .agg(
            F.count("*").alias("creditos"),
            F.round(F.avg(F.coalesce("monto_autorizado", "monto_solicitado")), 2).alias("ticket_promedio"),
            F.round(F.sum(F.when(vigente, F.col("saldo_actual")).otherwise(0)), 2).alias("saldo_vigente"),
            F.sum(F.when(F.col("estatus") == "castigado", 1).otherwise(0)).alias("castigados"),
            F.sum(F.when(F.col("estatus") == "liquidado", 1).otherwise(0)).alias("liquidados"),
        )
        .orderBy(F.desc("saldo_vigente")),
        "creditos_cartera_por_tipo",
    )
