"""Utilidades compartidas: sesión de Spark y lectura de tablas.

Fuente de datos (en orden):
  1. CSV: si existe la variable ANALYTICS_CSV_DIR se lee <dir>/<tabla>.csv
  2. MySQL con las variables DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS
     (las mismas que usa config/config.php).
Las credenciales nunca se guardan en el código.

La lectura de MySQL usa mysql-connector-python y pasa las filas a Spark. No usa el
conector JDBC de Spark, que en Windows obliga a instalar winutils.exe de Hadoop.
Es adecuado mientras las tablas quepan en memoria (decenas de miles a pocos millones de filas).
"""
import csv
import datetime
import decimal
import json
import os
import shutil
import sys
import tempfile
from pathlib import Path

from pyspark.sql import SparkSession, DataFrame
from pyspark.sql import types as T

OUTPUT_DIR = Path(os.getenv("ANALYTICS_OUTPUT_DIR", Path(__file__).parent / "output"))

# Tablas y columnas que leen los analisis. Solo se descargan estas columnas: asi no se traen
# datos personales (RFC, CURP, domicilio, claves) que los analisis no usan.
COLUMNAS = {
    "creditos": ["id", "numero_credito", "socio_id", "tipo_credito_id", "plazo_meses", "monto_solicitado",
                 "monto_autorizado", "tasa_interes", "monto_cuota", "fecha_solicitud",
                 "fecha_autorizacion", "fecha_formalizacion", "saldo_actual", "estatus"],
    "amortizacion": ["credito_id", "fecha_vencimiento", "monto_total", "monto_pagado", "fecha_pago", "estatus"],
    "tipos_credito": ["id", "nombre"],
    "pagos_credito": ["credito_id", "monto", "monto_capital", "monto_interes", "monto_mora", "fecha_pago"],
    "socios": ["id", "numero_socio", "fecha_nacimiento", "genero", "unidad_trabajo_id", "salario_mensual", "fecha_alta"],
    "unidades_trabajo": ["id", "nombre"],
    "cuentas_ahorro": ["id", "socio_id", "saldo"],
    "movimientos_ahorro": ["cuenta_id", "tipo", "monto", "origen", "fecha"],
}


def get_spark(app_name: str = "caja-analytics") -> SparkSession:
    # Spark lanza procesos de Python para armar DataFrames desde filas de Python; en Windows
    # busca "python3", que no existe en un entorno virtual. Se le indica el interprete actual.
    os.environ.setdefault("PYSPARK_PYTHON", sys.executable)
    os.environ.setdefault("PYSPARK_DRIVER_PYTHON", sys.executable)
    builder = (
        SparkSession.builder.appName(app_name)
        .master(os.getenv("SPARK_MASTER", "local[*]"))
        .config("spark.sql.session.timeZone", "America/Mexico_City")
        .config("spark.sql.shuffle.partitions", os.getenv("SPARK_SHUFFLE_PARTITIONS", "8"))
        .config("spark.ui.showConsoleProgress", "false")
        # Con datos reales hay divisiones entre cero (cartera 0, saldo 0): deben dar NULL
        .config("spark.sql.ansi.enabled", "false")
        # Java 18-23 bloquea una API que Hadoop necesita; con Java 17/21 no hace falta
        # pero tampoco estorba. En Java 24+ esta opcion deja de existir: usar 17 o 21.
        .config("spark.driver.extraJavaOptions", "-Djava.security.manager=allow")
    )
    spark = builder.getOrCreate()
    spark.sparkContext.setLogLevel("ERROR")
    return spark


def _connect():
    import mysql.connector  # se importa aqui para no exigirlo si solo se leen CSV

    missing = [v for v in ("DB_HOST", "DB_NAME", "DB_USER", "DB_PASS") if not os.getenv(v)]
    if missing:
        raise SystemExit(
            "Faltan variables de entorno: " + ", ".join(missing)
            + "\nDefinelas (en esta misma ventana) o usa ANALYTICS_CSV_DIR con CSV exportados."
        )
    return mysql.connector.connect(
        host=os.environ["DB_HOST"],
        port=int(os.getenv("DB_PORT", "3306")),
        database=os.environ["DB_NAME"],
        user=os.environ["DB_USER"],
        password=os.environ["DB_PASS"],
        charset="utf8mb4",
        connection_timeout=int(os.getenv("DB_TIMEOUT", "30")),
    )


def _spark_type(type_name: str):
    """Tipo de Spark a partir del nombre de tipo de MySQL (FieldType)."""
    if type_name in ("DECIMAL", "NEWDECIMAL", "FLOAT", "DOUBLE"):
        return T.DoubleType()
    if type_name in ("TINY", "SHORT", "INT24", "LONG", "LONGLONG", "YEAR", "BIT"):
        return T.LongType()
    if type_name == "DATE":
        return T.DateType()
    if type_name in ("DATETIME", "TIMESTAMP"):
        return T.TimestampType()
    return T.StringType()


def _csv_value(value):
    if value is None:
        return ""
    if isinstance(value, datetime.datetime):
        return value.strftime("%Y-%m-%d %H:%M:%S")
    if isinstance(value, datetime.date):
        return value.isoformat()
    if isinstance(value, (bytes, bytearray)):
        return value.decode("utf-8", "replace")
    if isinstance(value, decimal.Decimal):
        return format(value, "f")
    return value


def _read_mysql(spark: SparkSession, table: str) -> DataFrame:
    """Lee una tabla de MySQL y la entrega a Spark por un CSV temporal.

    Se evita createDataFrame desde filas de Python porque obliga a Spark a lanzar procesos de
    Python, que fallan en Windows con algunas combinaciones de versiones.
    """
    from mysql.connector import FieldType

    if table not in COLUMNAS:
        raise ValueError(f"Tabla no permitida: {table}")
    lista = ", ".join(f"`{c}`" for c in COLUMNAS[table])
    conn = _connect()
    try:
        cur = conn.cursor()
        cur.execute(f"SELECT {lista} FROM `{table}`")
        columnas = [(d[0], _spark_type(FieldType.get_info(d[1]))) for d in cur.description]
        filas = cur.fetchall()
    finally:
        conn.close()
    print(f"  leida {table}: {len(filas)} filas")

    schema = T.StructType([T.StructField(n, t, True) for n, t in columnas])
    tmp_dir = tempfile.mkdtemp(prefix="caja_analytics_")
    ruta = os.path.join(tmp_dir, f"{table}.csv")
    try:
        with open(ruta, "w", encoding="utf-8", newline="") as f:
            w = csv.writer(f)
            w.writerow([n for n, _ in columnas])
            for fila in filas:
                w.writerow([_csv_value(v) for v in fila])
        df = spark.read.csv(
            ruta, header=True, schema=schema, multiLine=True, escape='"',
            dateFormat="yyyy-MM-dd", timestampFormat="yyyy-MM-dd HH:mm:ss",
        )
        df.cache().count()  # materializa en memoria para poder borrar el temporal
    finally:
        shutil.rmtree(tmp_dir, ignore_errors=True)
    return df


def load_table(spark: SparkSession, table: str) -> DataFrame:
    csv_dir = os.getenv("ANALYTICS_CSV_DIR")
    if csv_dir:
        path = Path(csv_dir) / f"{table}.csv"
        return spark.read.csv(str(path), header=True, inferSchema=True)
    return _read_mysql(spark, table)


UPSERT_SQL = (
    "INSERT INTO analytics_resultados (clave, datos, filas, generado_en) "
    "VALUES (%s, %s, %s, NOW()) "
    "ON DUPLICATE KEY UPDATE datos = VALUES(datos), filas = VALUES(filas), generado_en = VALUES(generado_en)"
)


def publish_enabled() -> bool:
    return os.getenv("ANALYTICS_PUBLISH") == "1"


def publish(name: str, datos_json: str, filas: int) -> None:
    """Publica un reporte en la tabla analytics_resultados para que lo muestre el sitio."""
    conn = _connect()
    try:
        cur = conn.cursor()
        cur.execute(UPSERT_SQL, (name, datos_json, filas))
        conn.commit()
    finally:
        conn.close()


def save(df: DataFrame, name: str) -> Path:
    """Guarda un resultado agregado (pequeno) como CSV y, si se pidio, lo publica en la base."""
    OUTPUT_DIR.mkdir(parents=True, exist_ok=True)
    path = OUTPUT_DIR / f"{name}.csv"
    pdf = df.toPandas()
    pdf.to_csv(path, index=False, encoding="utf-8-sig")
    print(f"  -> {path}")
    if publish_enabled():
        publish(name, pdf.to_json(orient="records", force_ascii=False), len(pdf))
        print(f"  -> publicado en analytics_resultados: {name}")
    return path


def save_json(obj: dict, name: str) -> Path:
    """Guarda un resultado estructurado (objeto) como JSON y, si se pidio, lo publica en la base."""
    OUTPUT_DIR.mkdir(parents=True, exist_ok=True)
    path = OUTPUT_DIR / f"{name}.json"
    texto = json.dumps(obj, ensure_ascii=False, default=str, indent=2)
    path.write_text(texto, encoding="utf-8")
    print(f"  -> {path}")
    if publish_enabled():
        publish(name, json.dumps(obj, ensure_ascii=False, default=str), 1)
        print(f"  -> publicado en analytics_resultados: {name}")
    return path
