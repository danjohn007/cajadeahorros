-- Actualización v2.12: Vista Temporal Socios "Pendientes"
-- Sistema de Gestión Integral de Caja de Ahorros
-- Compatible con MySQL 5.7+

-- 1) Agregar estado 'pendiente' al ENUM de estatus de socios
ALTER TABLE socios
    MODIFY COLUMN estatus ENUM('activo', 'inactivo', 'suspendido', 'baja', 'pendiente') DEFAULT 'activo';

SELECT 'update_v2.12 aplicado correctamente' AS resultado;
