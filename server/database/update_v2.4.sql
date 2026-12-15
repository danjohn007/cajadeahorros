-- Actualización v2.4: Módulo de Importaciones
-- Sistema de Gestión Integral de Caja de Ahorros

-- Unificar el tipo histórico "clientes" con "socios" para mantener consistencia
UPDATE importaciones
SET tipo = 'socios'
WHERE tipo = 'clientes';

-- Habilitar nuevos tipos para futuras importaciones desde el módulo "Importaciones"
ALTER TABLE importaciones MODIFY COLUMN tipo ENUM(
    'pagos',
    'socios',
    'transacciones',
    'usuarios'
) NOT NULL DEFAULT 'socios';
