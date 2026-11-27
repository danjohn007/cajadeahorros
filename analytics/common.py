"""Utilidades compartidas: sesión de Spark y lectura de tablas.

Fuente de datos (en orden):
  1. CSV: si existe la variable ANALYTICS_CSV_DIR se lee <dir>/<tabla>.csv
  2. MySQL por JDBC con las variables DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS
     (las mismas que usa config/config.php).
Las credenciales nunca se guardan en el código.
"""
import os
from pathlib import Path

from pyspark.sql import SparkSession, DataFrame

OUTPUT_DIR = Path(os.getenv("ANALYTICS_OUTPUT_DIR", Path(__file__).parent / "output"))
MYSQL_PACKAGE = "com.mysql:mysql-connector-j:8.4.0"


def get_spark(app_name: str = "caja-analytics") -> SparkSession:
    builder = (
        SparkSession.builder.appName(app_name)
        .master(os.getenv("SPARK_MASTER", "local[*]"))
        .config("spark.sql.session.timeZone", "America/Mexico_City")
        .config("spark.sql.shuffle.partitions", os.getenv("SPARK_SHUFFLE_PARTITIONS", "8"))
        .config("spark.ui.showConsoleProgress", "false")
        # Java 18-23 bloquea una API que Hadoop necesita; con Java 17/21 no hace falta
        # pero tampoco estorba. En Java 24+ esta opcion deja de existir: usar 17 o 21.
        .config("spark.driver.extraJavaOptions", "-Djava.security.manager=allow")
    )
    if not os.getenv("ANALYTICS_CSV_DIR"):
        builder = builder.config("spark.jars.packages", MYSQL_PACKAGE)
    spark = builder.getOrCreate()
    spark.sparkContext.setLogLevel("ERROR")
    return spark


def load_table(spark: SparkSession, table: str) -> DataFrame:
    csv_dir = os.getenv("ANALYTICS_CSV_DIR")
    if csv_dir:
        path = Path(csv_dir) / f"{table}.csv"
        return spark.read.csv(str(path), header=True, inferSchema=True)

    missing = [v for v in ("DB_HOST", "DB_NAME", "DB_USER", "DB_PASS") if not os.getenv(v)]
    if missing:
        raise SystemExit(
            "Faltan variables de entorno: " + ", ".join(missing)
            + "\nDefinelas o usa ANALYTICS_CSV_DIR con CSV exportados."
        )
    url = (
        f"jdbc:mysql://{os.environ['DB_HOST']}:{os.getenv('DB_PORT', '3306')}/"
        f"{os.environ['DB_NAME']}?useUnicode=true&characterEncoding=utf8&serverTimezone=America/Mexico_City"
    )
    return (
        spark.read.format("jdbc")
        .option("url", url)
        .option("dbtable", table)
        .option("user", os.environ["DB_USER"])
        .option("password", os.environ["DB_PASS"])
        .option("driver", "com.mysql.cj.jdbc.Driver")
        .load()
    )


def save(df: DataFrame, name: str) -> Path:
    """Guarda un resultado agregado (pequeno) como un solo CSV."""
    OUTPUT_DIR.mkdir(parents=True, exist_ok=True)
    path = OUTPUT_DIR / f"{name}.csv"
    df.toPandas().to_csv(path, index=False, encoding="utf-8-sig")
    print(f"  -> {path}")
    return path
