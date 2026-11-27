-- =====================================================
-- Actualización v2.15: Resultados de analítica (PySpark)
-- Sistema de Gestión Integral de Caja de Ahorros
-- Compatible con MySQL 5.7+
-- =====================================================
--
-- Los scripts de analytics/ (PySpark) escriben aquí un registro por reporte
-- (clave) con los datos en JSON. El panel "Análisis de Datos > Panel de
-- analítica" solo lee esta tabla; no ejecuta Spark.
--
-- Permisos sugeridos para el usuario que usa PySpark:
--   GRANT SELECT ON <base>.* TO 'analytics'@'%';
--   GRANT INSERT, UPDATE ON <base>.analytics_resultados TO 'analytics'@'%';
-- =====================================================

CREATE TABLE IF NOT EXISTS analytics_resultados (
    clave VARCHAR(80) NOT NULL PRIMARY KEY COMMENT 'Nombre del reporte, ej. mora_por_tipo_credito',
    datos LONGTEXT NOT NULL COMMENT 'Filas del reporte en JSON',
    filas INT NOT NULL DEFAULT 0,
    generado_en DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
