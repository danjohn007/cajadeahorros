-- Actualización v2.10: Módulo de administración de Solicitudes de Ingreso al Sistema
-- Sistema de Gestión Integral de Caja de Ahorros
-- Compatible con MySQL 5.7+ y MariaDB (requiere haber aplicado antes update_v2.9.sql)

-- 1) Agregar columnas de gestión administrativa a la tabla solicitudes_ingreso_sistema
SET @col := (SELECT COUNT(*) FROM information_schema.columns
             WHERE table_schema = DATABASE() AND table_name = 'solicitudes_ingreso_sistema' AND column_name = 'notas_admin');
SET @sql := IF(@col = 0,
    'ALTER TABLE solicitudes_ingreso_sistema ADD COLUMN notas_admin TEXT NULL COMMENT ''Notas del administrador al atender la solicitud'' AFTER estatus',
    'SELECT ''notas_admin ya existe'' AS msg');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @col := (SELECT COUNT(*) FROM information_schema.columns
             WHERE table_schema = DATABASE() AND table_name = 'solicitudes_ingreso_sistema' AND column_name = 'atendido_por');
SET @sql := IF(@col = 0,
    'ALTER TABLE solicitudes_ingreso_sistema ADD COLUMN atendido_por INT NULL COMMENT ''ID del usuario administrador que atendió la solicitud'' AFTER notas_admin',
    'SELECT ''atendido_por ya existe'' AS msg');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @col := (SELECT COUNT(*) FROM information_schema.columns
             WHERE table_schema = DATABASE() AND table_name = 'solicitudes_ingreso_sistema' AND column_name = 'fecha_atencion');
SET @sql := IF(@col = 0,
    'ALTER TABLE solicitudes_ingreso_sistema ADD COLUMN fecha_atencion DATETIME NULL COMMENT ''Fecha y hora en que se atendió la solicitud'' AFTER atendido_por',
    'SELECT ''fecha_atencion ya existe'' AS msg');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 2) Agregar índice sobre atendido_por para joins con usuarios
SET @idx := (SELECT COUNT(*) FROM information_schema.statistics
             WHERE table_schema = DATABASE() AND table_name = 'solicitudes_ingreso_sistema' AND index_name = 'idx_atendido_por');
SET @sql := IF(@idx = 0,
    'ALTER TABLE solicitudes_ingreso_sistema ADD INDEX idx_atendido_por (atendido_por)',
    'SELECT ''idx_atendido_por ya existe'' AS msg');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SELECT 'update_v2.10 aplicado correctamente' AS resultado;
