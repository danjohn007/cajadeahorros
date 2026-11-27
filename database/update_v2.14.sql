-- =====================================================
-- Actualización v2.14: Restructuración tabla socios
-- para adaptación al padrón SNTE
-- Sistema de Gestión Integral de Caja de Ahorros
-- Compatible con MySQL 5.7+
-- =====================================================
--
-- Cambios aplicados:
-- 1. Renombra la columna `estado` (estado geográfico) a `estado_domicilio`
--    para liberar el nombre `estado` para el estado laboral del socio.
-- 2. Agrega las columnas SNTE: enlace, ofrec, dependencia, subdependencia,
--    direc, dpto, ofna, plaza, homonimia, fechainicio, categoria, edoplaza,
--    znapago, fechacanc, correo, region, usuario, pass, cambio, estado.
-- 3. Hace nullable la columna `apellido_paterno` para soportar registros con
--    nombre completo en la columna `nombre` (formato SNTE).
-- 4. Migra datos existentes a las nuevas columnas donde corresponde.
-- =====================================================

-- 1. Renombrar `estado` geográfico a `estado_domicilio`
ALTER TABLE socios
    CHANGE COLUMN estado estado_domicilio VARCHAR(100) DEFAULT NULL;

-- 2. Agregar nuevas columnas SNTE
ALTER TABLE socios
    ADD COLUMN enlace          VARCHAR(100)  DEFAULT NULL  AFTER id,
    ADD COLUMN ofrec           VARCHAR(50)   DEFAULT NULL  AFTER enlace,
    ADD COLUMN dependencia     VARCHAR(200)  DEFAULT NULL  AFTER ofrec,
    ADD COLUMN subdependencia  VARCHAR(200)  DEFAULT NULL  AFTER dependencia,
    ADD COLUMN direc           VARCHAR(200)  DEFAULT NULL  AFTER subdependencia,
    ADD COLUMN dpto            VARCHAR(100)  DEFAULT NULL  AFTER direc,
    ADD COLUMN ofna            VARCHAR(100)  DEFAULT NULL  AFTER dpto,
    ADD COLUMN plaza           VARCHAR(100)  DEFAULT NULL  AFTER ofna,
    ADD COLUMN homonimia       VARCHAR(10)   DEFAULT NULL,
    ADD COLUMN fechainicio     DATE          DEFAULT NULL,
    ADD COLUMN categoria       VARCHAR(100)  DEFAULT NULL,
    ADD COLUMN edoplaza        VARCHAR(100)  DEFAULT NULL,
    ADD COLUMN znapago         VARCHAR(50)   DEFAULT NULL,
    ADD COLUMN fechacanc       DATE          DEFAULT NULL,
    ADD COLUMN correo          VARCHAR(150)  DEFAULT NULL,
    ADD COLUMN region          VARCHAR(100)  DEFAULT NULL,
    ADD COLUMN usuario         VARCHAR(100)  DEFAULT NULL,
    ADD COLUMN pass            VARCHAR(255)  DEFAULT NULL,
    ADD COLUMN cambio          TINYINT(1)    DEFAULT 1,
    ADD COLUMN estado          VARCHAR(100)  DEFAULT NULL;

-- 3. Hacer nullable `apellido_paterno` para soportar nombre completo en `nombre`
ALTER TABLE socios
    MODIFY COLUMN apellido_paterno VARCHAR(100) DEFAULT NULL;

-- 4. Migrar datos existentes a columnas nuevas
--    correo  <- email existente
UPDATE socios SET correo = email
WHERE correo IS NULL AND email IS NOT NULL AND email != '';

--    fechainicio <- fecha_alta
UPDATE socios SET fechainicio = fecha_alta
WHERE fechainicio IS NULL AND fecha_alta IS NOT NULL;

--    fechacanc <- fecha_baja
UPDATE socios SET fechacanc = fecha_baja
WHERE fechacanc IS NULL AND fecha_baja IS NOT NULL;

--    estado laboral <- derivado del estatus actual
UPDATE socios SET estado = UPPER(estatus)
WHERE estado IS NULL AND estatus IS NOT NULL;

-- 5. Índice para búsqueda/login por usuario
ALTER TABLE socios ADD INDEX idx_usuario (usuario);

SELECT 'update_v2.14 aplicado correctamente' AS resultado;
