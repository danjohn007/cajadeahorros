-- Actualización v2.3: Modificar roles de usuarios y añadir módulo de Bitácora
-- Sistema de Gestión Integral de Caja de Ahorros

-- Modificar la columna rol para incluir nuevos roles departamentales
-- Se mantienen 'operativo', 'consulta', 'cliente' y 'programador' por compatibilidad
ALTER TABLE usuarios MODIFY COLUMN rol ENUM(
    'administrador',
    'presidencia',
    'tesoreria',
    'contabilidad',
    'socios',
    'ahorro',
    'creditos',
    'nomina',
    'cobranza',
    'auditoria',
    'operativo',
    'consulta',
    'cliente',
    'programador'
) NOT NULL DEFAULT 'consulta';
