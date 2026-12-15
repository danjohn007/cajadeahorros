-- =====================================================
-- Actualización v2.15: Resultados de analítica
-- Sistema de Gestión Integral de Caja de Ahorros
-- Compatible con MySQL 5.7+
-- =====================================================
--
-- analytics/ejecutar.php (SQL y PHP, programado con cron) escribe aquí un registro
-- por reporte (clave) con los datos en JSON. "Análisis de Datos" y el "Panel de
-- analítica" solo leen esta tabla. Usa el mismo usuario de base de datos que la app.
-- =====================================================

CREATE TABLE IF NOT EXISTS analytics_resultados (
    clave VARCHAR(80) NOT NULL PRIMARY KEY COMMENT 'Nombre del reporte, ej. mora_por_tipo_credito',
    datos LONGTEXT NOT NULL COMMENT 'Filas del reporte en JSON',
    filas INT NOT NULL DEFAULT 0,
    generado_en DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
