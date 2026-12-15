-- Actualización v2.5: Campo "titulo" en constructor de formularios de crédito
-- Compatible con MySQL 5.7+

-- Agregar el nuevo tipo "titulo" al ENUM de tipo_credito_campos.campo_tipo
-- solo cuando la columna es ENUM y aún no contiene dicho valor.
SET @campo_tipo_def = (
    SELECT COLUMN_TYPE
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'tipo_credito_campos'
      AND COLUMN_NAME = 'campo_tipo'
    LIMIT 1
);

SET @sql = IF(
    @campo_tipo_def IS NULL,
    'SELECT "La columna tipo_credito_campos.campo_tipo no existe" AS info',
    IF(
        @campo_tipo_def LIKE 'enum(%)' AND LOCATE('''titulo''', @campo_tipo_def) = 0,
        'ALTER TABLE tipo_credito_campos MODIFY COLUMN campo_tipo ENUM(''text'', ''number'', ''email'', ''tel'', ''date'', ''textarea'', ''select'', ''checkbox'', ''radio'', ''file'', ''titulo'') NOT NULL DEFAULT ''text''',
        'SELECT "No se requiere actualizar campo_tipo" AS info'
    )
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
