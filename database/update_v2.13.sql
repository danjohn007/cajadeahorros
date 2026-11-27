-- Actualización v2.13: Restringir Módulo Financiero para rol socios
-- Sistema de Gestión Integral de Caja de Ahorros
-- Compatible con MySQL 5.7+
--
-- Esta actualización aplica la restricción en capa de aplicación (PHP):
-- - Oculta "Módulo Financiero" del menú lateral cuando el rol es 'socios'
-- - Bloquea el acceso por ruta /financiero* para el rol 'socios'
--
-- No se requieren cambios DDL/DML para conservar la funcionalidad actual.
SELECT 'update_v2.13 aplicado correctamente' AS resultado;
