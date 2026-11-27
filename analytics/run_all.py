"""Ejecuta los analisis. Uso: python run_all.py [mora] [ahorro] [creditos]"""
import sys

import analisis_ahorro
import analisis_creditos
import analisis_mora
from common import get_spark

MODULOS = {"mora": analisis_mora, "ahorro": analisis_ahorro, "creditos": analisis_creditos}

if __name__ == "__main__":
    elegidos = sys.argv[1:] or list(MODULOS)
    desconocidos = [m for m in elegidos if m not in MODULOS]
    if desconocidos:
        raise SystemExit(f"Modulo desconocido: {desconocidos}. Opciones: {list(MODULOS)}")
    spark = get_spark()
    try:
        for nombre in elegidos:
            MODULOS[nombre].run(spark)
    finally:
        spark.stop()
