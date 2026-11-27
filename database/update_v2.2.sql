-- Actualización v2.2: Agregar campos bienes_separados y nivel_educativo a socios
ALTER TABLE socios ADD COLUMN bienes_separados ENUM('si', 'no') NULL DEFAULT NULL AFTER estado_civil;
ALTER TABLE socios ADD COLUMN nivel_educativo VARCHAR(50) NULL DEFAULT NULL AFTER salario_mensual;
