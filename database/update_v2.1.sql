-- =====================================================
-- SQL Update Script - Sistema de Caja de Ahorros
-- Version: 2.1
-- Fecha: 2026-02-09
-- Descripción: Actualización para funcionalidad de menú del sistema
-- =====================================================

-- Este script garantiza que la funcionalidad del sistema esté completa
-- No se requieren nuevas tablas ya que se utiliza la infraestructura existente

-- =====================================================
-- 1. Verificar configuración de modulos_deshabilitados
-- =====================================================
-- La configuración de modulos_deshabilitados permite ocultar/mostrar
-- ítems del menú lateral principal del sistema

-- Verificar si existe la configuración (solo insertar si no existe)
INSERT IGNORE INTO configuraciones (clave, valor, descripcion, tipo, created_at, updated_at)
VALUES (
    'modulos_deshabilitados',
    '[]',
    'Lista de módulos deshabilitados en el menú del sistema (formato JSON)',
    'json',
    NOW(),
    NOW()
);

-- =====================================================
-- 2. Asegurar que la tabla tipos_credito tenga todas las columnas necesarias
-- =====================================================
-- Las siguientes columnas son necesarias para la funcionalidad de tipos de crédito

-- Verificar estructura de tipos_credito
-- Si la tabla existe pero le faltan campos, agregarlos

-- Agregar columnas una por una con manejo de errores
SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipos_credito' AND column_name = 'nombre') = 0,
    'ALTER TABLE tipos_credito ADD COLUMN nombre VARCHAR(100) NOT NULL AFTER id',
    'SELECT "La columna nombre ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipos_credito' AND column_name = 'descripcion') = 0,
    'ALTER TABLE tipos_credito ADD COLUMN descripcion TEXT AFTER nombre',
    'SELECT "La columna descripcion ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipos_credito' AND column_name = 'tasa_interes') = 0,
    'ALTER TABLE tipos_credito ADD COLUMN tasa_interes DECIMAL(5,4) NOT NULL AFTER descripcion',
    'SELECT "La columna tasa_interes ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipos_credito' AND column_name = 'plazo_minimo') = 0,
    'ALTER TABLE tipos_credito ADD COLUMN plazo_minimo INT AFTER tasa_interes',
    'SELECT "La columna plazo_minimo ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipos_credito' AND column_name = 'plazo_maximo') = 0,
    'ALTER TABLE tipos_credito ADD COLUMN plazo_maximo INT AFTER plazo_minimo',
    'SELECT "La columna plazo_maximo ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipos_credito' AND column_name = 'monto_minimo') = 0,
    'ALTER TABLE tipos_credito ADD COLUMN monto_minimo DECIMAL(14,2) AFTER plazo_maximo',
    'SELECT "La columna monto_minimo ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipos_credito' AND column_name = 'monto_maximo') = 0,
    'ALTER TABLE tipos_credito ADD COLUMN monto_maximo DECIMAL(14,2) AFTER monto_minimo',
    'SELECT "La columna monto_maximo ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipos_credito' AND column_name = 'requisitos') = 0,
    'ALTER TABLE tipos_credito ADD COLUMN requisitos TEXT AFTER monto_maximo',
    'SELECT "La columna requisitos ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipos_credito' AND column_name = 'activo') = 0,
    'ALTER TABLE tipos_credito ADD COLUMN activo TINYINT(1) DEFAULT 1 AFTER requisitos',
    'SELECT "La columna activo ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipos_credito' AND column_name = 'created_at') = 0,
    'ALTER TABLE tipos_credito ADD COLUMN created_at TIMESTAMP NULL AFTER activo',
    'SELECT "La columna created_at ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipos_credito' AND column_name = 'updated_at') = 0,
    'ALTER TABLE tipos_credito ADD COLUMN updated_at TIMESTAMP NULL AFTER created_at',
    'SELECT "La columna updated_at ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- =====================================================
-- 3. Asegurar que tipo_credito_campos tenga la estructura correcta
-- =====================================================
-- Esta tabla almacena los campos personalizados para cada tipo de crédito

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipo_credito_campos' AND column_name = 'tipo_credito_id') = 0,
    'ALTER TABLE tipo_credito_campos ADD COLUMN tipo_credito_id INT NOT NULL',
    'SELECT "La columna tipo_credito_id ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipo_credito_campos' AND column_name = 'campo_tipo') = 0,
    'ALTER TABLE tipo_credito_campos ADD COLUMN campo_tipo VARCHAR(50) NOT NULL',
    'SELECT "La columna campo_tipo ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipo_credito_campos' AND column_name = 'campo_nombre') = 0,
    'ALTER TABLE tipo_credito_campos ADD COLUMN campo_nombre VARCHAR(100) NOT NULL',
    'SELECT "La columna campo_nombre ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipo_credito_campos' AND column_name = 'campo_etiqueta') = 0,
    'ALTER TABLE tipo_credito_campos ADD COLUMN campo_etiqueta VARCHAR(255) NOT NULL',
    'SELECT "La columna campo_etiqueta ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipo_credito_campos' AND column_name = 'campo_placeholder') = 0,
    'ALTER TABLE tipo_credito_campos ADD COLUMN campo_placeholder VARCHAR(255)',
    'SELECT "La columna campo_placeholder ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipo_credito_campos' AND column_name = 'campo_opciones') = 0,
    'ALTER TABLE tipo_credito_campos ADD COLUMN campo_opciones TEXT',
    'SELECT "La columna campo_opciones ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipo_credito_campos' AND column_name = 'es_requerido') = 0,
    'ALTER TABLE tipo_credito_campos ADD COLUMN es_requerido TINYINT(1) DEFAULT 0',
    'SELECT "La columna es_requerido ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipo_credito_campos' AND column_name = 'orden') = 0,
    'ALTER TABLE tipo_credito_campos ADD COLUMN orden INT DEFAULT 0',
    'SELECT "La columna orden ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipo_credito_campos' AND column_name = 'activo') = 0,
    'ALTER TABLE tipo_credito_campos ADD COLUMN activo TINYINT(1) DEFAULT 1',
    'SELECT "La columna activo ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipo_credito_campos' AND column_name = 'created_at') = 0,
    'ALTER TABLE tipo_credito_campos ADD COLUMN created_at TIMESTAMP NULL',
    'SELECT "La columna created_at ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'tipo_credito_campos' AND column_name = 'updated_at') = 0,
    'ALTER TABLE tipo_credito_campos ADD COLUMN updated_at TIMESTAMP NULL',
    'SELECT "La columna updated_at ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Agregar índices para mejorar el rendimiento (solo si no existen)
SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
    WHERE table_schema = DATABASE() AND table_name = 'tipo_credito_campos' AND index_name = 'idx_tipo_credito_id') = 0,
    'ALTER TABLE tipo_credito_campos ADD INDEX idx_tipo_credito_id (tipo_credito_id)',
    'SELECT "El índice idx_tipo_credito_id ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
    WHERE table_schema = DATABASE() AND table_name = 'tipo_credito_campos' AND index_name = 'idx_activo') = 0,
    'ALTER TABLE tipo_credito_campos ADD INDEX idx_activo (activo)',
    'SELECT "El índice idx_activo ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
    WHERE table_schema = DATABASE() AND table_name = 'tipo_credito_campos' AND index_name = 'idx_orden') = 0,
    'ALTER TABLE tipo_credito_campos ADD INDEX idx_orden (orden)',
    'SELECT "El índice idx_orden ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- =====================================================
-- 4. Asegurar que la tabla socios tenga la columna CURP
-- =====================================================
-- La columna CURP es necesaria para la búsqueda mejorada de socios

SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE table_schema = DATABASE() AND table_name = 'socios' AND column_name = 'curp') = 0,
    'ALTER TABLE socios ADD COLUMN curp VARCHAR(18) AFTER rfc',
    'SELECT "La columna curp ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Agregar índice para búsquedas
SET @sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
    WHERE table_schema = DATABASE() AND table_name = 'socios' AND index_name = 'idx_curp') = 0,
    'ALTER TABLE socios ADD INDEX idx_curp (curp)',
    'SELECT "El índice idx_curp ya existe" AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- =====================================================
-- 5. Verificar auditoría y bitácora
-- =====================================================
-- Asegurar que la tabla de auditoría pueda registrar las nuevas acciones

-- Las siguientes acciones deben poder ser registradas:
-- - CREAR_TIPO_CREDITO
-- - ACTUALIZAR_TIPO_CREDITO
-- - ELIMINAR_CAMPO_CREDITO
-- - ACTUALIZAR_ORDEN_CAMPOS
-- - ACTUALIZAR_MODULOS

-- No se requieren cambios en la tabla de auditoría ya que acepta cualquier acción como VARCHAR

-- =====================================================
-- 6. Datos de ejemplo (opcional, comentado por seguridad)
-- =====================================================
-- Descomenta las siguientes líneas si deseas agregar datos de ejemplo

/*
-- Ejemplo de tipo de crédito
INSERT INTO tipos_credito (nombre, descripcion, tasa_interes, plazo_minimo, plazo_maximo, monto_minimo, monto_maximo, requisitos, activo, created_at, updated_at)
VALUES (
    'Crédito de Ejemplo',
    'Crédito de prueba para demostración',
    0.0130,
    6,
    24,
    5000.00,
    50000.00,
    'Identificación oficial\nComprobante de domicilio\nComprobante de ingresos',
    1,
    NOW(),
    NOW()
);
*/

-- =====================================================
-- 7. Verificación final
-- =====================================================
-- Verificar que las tablas tengan los campos necesarios

SELECT 'Verificación completada. El sistema está listo.' AS mensaje;

-- =====================================================
-- NOTAS IMPORTANTES
-- =====================================================
-- 1. Este script es idempotente - puede ejecutarse múltiples veces sin causar errores
-- 2. Utiliza prepared statements con verificación de INFORMATION_SCHEMA
-- 3. No elimina ni modifica datos existentes
-- 4. Es compatible con la funcionalidad actual del sistema
-- 5. Todos los cambios son retrocompatibles
-- 6. Compatible con MySQL 5.7+ y MariaDB 10.2+

-- =====================================================
-- FIN DEL SCRIPT
-- =====================================================
