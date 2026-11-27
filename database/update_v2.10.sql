-- Actualización v2.10: Módulo de administración de Solicitudes de Ingreso al Sistema
-- Sistema de Gestión Integral de Caja de Ahorros
-- Compatible con MySQL 5.7+

-- 1) Agregar columnas de gestión administrativa a la tabla solicitudes_ingreso_sistema
ALTER TABLE solicitudes_ingreso_sistema
    ADD COLUMN IF NOT EXISTS notas_admin TEXT NULL COMMENT 'Notas del administrador al atender la solicitud' AFTER estatus,
    ADD COLUMN IF NOT EXISTS atendido_por INT NULL COMMENT 'ID del usuario administrador que atendió la solicitud' AFTER notas_admin,
    ADD COLUMN IF NOT EXISTS fecha_atencion DATETIME NULL COMMENT 'Fecha y hora en que se atendió la solicitud' AFTER atendido_por;

-- 2) Agregar índice sobre atendido_por para joins con usuarios
ALTER TABLE solicitudes_ingreso_sistema
    ADD INDEX IF NOT EXISTS idx_atendido_por (atendido_por);

SELECT 'update_v2.10 aplicado correctamente' AS resultado;
