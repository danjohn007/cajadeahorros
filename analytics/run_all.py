"""Ejecuta los analisis.

Uso: python run_all.py [--publicar] [mora] [ahorro] [creditos] [modelos]

--publicar  ademas de los CSV, guarda los resultados en la tabla analytics_resultados
            (requiere DB_HOST, DB_NAME, DB_USER, DB_PASS) para verlos en el sitio.
"""
import os
import sys

args = sys.argv[1:]
if "--publicar" in args:
    args.remove("--publicar")
    os.environ["ANALYTICS_PUBLISH"] = "1"

import analisis_ahorro  # noqa: E402  (importa despues de fijar el entorno)
import analisis_creditos  # noqa: E402
import analisis_modelos  # noqa: E402
import analisis_mora  # noqa: E402
from common import get_spark  # noqa: E402

MODULOS = {
    "mora": analisis_mora,
    "ahorro": analisis_ahorro,
    "creditos": analisis_creditos,
    "modelos": analisis_modelos,
}

if __name__ == "__main__":
    elegidos = args or list(MODULOS)
    desconocidos = [m for m in elegidos if m not in MODULOS]
    if desconocidos:
        raise SystemExit(f"Modulo desconocido: {desconocidos}. Opciones: {list(MODULOS)}")
    spark = get_spark()
    try:
        for nombre in elegidos:
            MODULOS[nombre].run(spark)
    finally:
        spark.stop()
