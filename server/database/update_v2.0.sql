-- =====================================================
-- Sistema de Gestión Integral de Caja de Ahorros
-- Script de actualización v2.0
-- Compatible con MySQL 5.7+
-- Ejecutar después de update_v1.15.sql
-- =====================================================

-- 1. Tabla para campos dinámicos de formularios de tipos de crédito
CREATE TABLE IF NOT EXISTS tipo_credito_campos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo_credito_id INT NOT NULL,
    campo_nombre VARCHAR(100) NOT NULL,
    campo_etiqueta VARCHAR(150) NOT NULL,
    campo_tipo ENUM('text', 'number', 'email', 'tel', 'date', 'textarea', 'select', 'checkbox', 'radio', 'file') NOT NULL DEFAULT 'text',
    campo_placeholder VARCHAR(200),
    campo_opciones TEXT COMMENT 'JSON con opciones para select, radio o checkbox',
    es_requerido TINYINT(1) DEFAULT 0,
    orden INT DEFAULT 0,
    validaciones TEXT COMMENT 'JSON con reglas de validación',
    activo TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tipo_credito_id) REFERENCES tipos_credito(id) ON DELETE CASCADE,
    INDEX idx_tipo_orden (tipo_credito_id, orden)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabla para almacenar respuestas de campos dinámicos de solicitudes de crédito
CREATE TABLE IF NOT EXISTS credito_campos_valores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    credito_id INT NOT NULL,
    campo_id INT NOT NULL,
    valor TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (credito_id) REFERENCES creditos(id) ON DELETE CASCADE,
    FOREIGN KEY (campo_id) REFERENCES tipo_credito_campos(id) ON DELETE CASCADE,
    INDEX idx_credito (credito_id),
    INDEX idx_campo (campo_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Insertar configuración para módulos visibles en menú lateral
INSERT INTO configuraciones (clave, valor, tipo, descripcion)
VALUES (
    'modulos_visibles',
    '["dashboard","socios","ahorro","creditos","nomina","cartera","reportes","tesoreria","cnbv","analisis","financiero","membresias","inversionistas","crm","kyc","escrow"]',
    'json',
    'Lista de módulos visibles en el menú lateral (JSON array)'
)
ON DUPLICATE KEY UPDATE
    descripcion = 'Lista de módulos visibles en el menú lateral (JSON array)';

-- 4. Insertar configuración para habilitar módulo de análisis de datos
INSERT INTO configuraciones (clave, valor, tipo, descripcion)
VALUES (
    'modulo_analisis_habilitado',
    '1',
    'boolean',
    'Habilitar el módulo de análisis de datos con PySpark'
)
ON DUPLICATE KEY UPDATE
    descripcion = 'Habilitar el módulo de análisis de datos con PySpark';

-- 5. Insertar configuración para URL de API PySpark
INSERT INTO configuraciones (clave, valor, tipo, descripcion)
VALUES (
    'pyspark_api_url',
    'http://localhost:5000',
    'text',
    'URL de la API PySpark para análisis de datos'
)
ON DUPLICATE KEY UPDATE
    descripcion = 'URL de la API PySpark para análisis de datos';

-- 6. Insertar configuración para token de API PySpark
INSERT INTO configuraciones (clave, valor, tipo, descripcion)
VALUES (
    'pyspark_api_token',
    '',
    'text',
    'Token de autenticación para la API PySpark'
)
ON DUPLICATE KEY UPDATE
    descripcion = 'Token de autenticación para la API PySpark';

-- 7. Tabla para registro de análisis ejecutados
CREATE TABLE IF NOT EXISTS analisis_ejecutados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    tipo_analisis VARCHAR(100) NOT NULL,
    parametros TEXT COMMENT 'JSON con parámetros del análisis',
    resultado TEXT COMMENT 'JSON con resultados del análisis',
    tiempo_ejecucion INT COMMENT 'Tiempo de ejecución en segundos',
    estatus ENUM('iniciado', 'completado', 'error') DEFAULT 'iniciado',
    mensaje_error TEXT,
    fecha_inicio DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_fin DATETIME,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario (usuario_id),
    INDEX idx_fecha (fecha_inicio),
    INDEX idx_tipo (tipo_analisis)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Agregar índices adicionales para mejorar rendimiento en búsquedas
ALTER TABLE socios 
ADD INDEX idx_busqueda (nombre, apellido_paterno, numero_socio, rfc, curp);

-- 9. Insertar algunos campos ejemplo para tipos de crédito existentes
-- Estos son campos adicionales que se pueden solicitar según el tipo de crédito

-- Campos para Crédito Personal
INSERT INTO tipo_credito_campos (tipo_credito_id, campo_nombre, campo_etiqueta, campo_tipo, es_requerido, orden, campo_placeholder)
SELECT id, 'destino_credito', 'Destino del Crédito', 'select', 1, 1, ''
FROM tipos_credito WHERE nombre = 'Crédito Personal' LIMIT 1;

-- Obtener el ID del campo recién insertado para agregar opciones
SET @campo_id = LAST_INSERT_ID();
UPDATE tipo_credito_campos 
SET campo_opciones = '["Gastos médicos","Educación","Compra de bienes","Viaje","Otro"]'
WHERE id = @campo_id;

INSERT INTO tipo_credito_campos (tipo_credito_id, campo_nombre, campo_etiqueta, campo_tipo, es_requerido, orden, campo_placeholder)
SELECT id, 'ingresos_adicionales', 'Ingresos Adicionales', 'number', 0, 2, 'Ingresos mensuales adicionales'
FROM tipos_credito WHERE nombre = 'Crédito Personal' LIMIT 1;

-- Campos para Crédito Automotriz
INSERT INTO tipo_credito_campos (tipo_credito_id, campo_nombre, campo_etiqueta, campo_tipo, es_requerido, orden, campo_placeholder)
SELECT id, 'marca_vehiculo', 'Marca del Vehículo', 'text', 1, 1, 'Ej: Toyota, Honda, Ford'
FROM tipos_credito WHERE nombre = 'Crédito Automotriz' LIMIT 1;

INSERT INTO tipo_credito_campos (tipo_credito_id, campo_nombre, campo_etiqueta, campo_tipo, es_requerido, orden, campo_placeholder)
SELECT id, 'modelo_vehiculo', 'Modelo del Vehículo', 'text', 1, 2, 'Ej: Corolla, Civic, Focus'
FROM tipos_credito WHERE nombre = 'Crédito Automotriz' LIMIT 1;

INSERT INTO tipo_credito_campos (tipo_credito_id, campo_nombre, campo_etiqueta, campo_tipo, es_requerido, orden, campo_placeholder)
SELECT id, 'año_vehiculo', 'Año del Vehículo', 'number', 1, 3, 'Ej: 2024'
FROM tipos_credito WHERE nombre = 'Crédito Automotriz' LIMIT 1;

INSERT INTO tipo_credito_campos (tipo_credito_id, campo_nombre, campo_etiqueta, campo_tipo, es_requerido, orden, campo_placeholder)
SELECT id, 'vehiculo_nuevo', 'Vehículo Nuevo o Usado', 'select', 1, 4, ''
FROM tipos_credito WHERE nombre = 'Crédito Automotriz' LIMIT 1;

SET @campo_id = LAST_INSERT_ID();
UPDATE tipo_credito_campos 
SET campo_opciones = '["Nuevo","Usado"]'
WHERE id = @campo_id;

-- Campos para Crédito Hipotecario
INSERT INTO tipo_credito_campos (tipo_credito_id, campo_nombre, campo_etiqueta, campo_tipo, es_requerido, orden, campo_placeholder)
SELECT id, 'direccion_inmueble', 'Dirección del Inmueble', 'textarea', 1, 1, 'Dirección completa del inmueble'
FROM tipos_credito WHERE nombre = 'Crédito Hipotecario' LIMIT 1;

INSERT INTO tipo_credito_campos (tipo_credito_id, campo_nombre, campo_etiqueta, campo_tipo, es_requerido, orden, campo_placeholder)
SELECT id, 'valor_inmueble', 'Valor del Inmueble', 'number', 1, 2, 'Valor estimado o avalúo'
FROM tipos_credito WHERE nombre = 'Crédito Hipotecario' LIMIT 1;

INSERT INTO tipo_credito_campos (tipo_credito_id, campo_nombre, campo_etiqueta, campo_tipo, es_requerido, orden, campo_placeholder)
SELECT id, 'tipo_inmueble', 'Tipo de Inmueble', 'select', 1, 3, ''
FROM tipos_credito WHERE nombre = 'Crédito Hipotecario' LIMIT 1;

SET @campo_id = LAST_INSERT_ID();
UPDATE tipo_credito_campos 
SET campo_opciones = '["Casa","Departamento","Terreno","Local comercial","Otro"]'
WHERE id = @campo_id;

-- Fin del script de actualización v2.0
-- Notas sobre los cambios:
-- - Se agregó soporte para campos dinámicos en formularios de crédito
-- - Se agregó tabla para registro de análisis ejecutados
-- - Se agregaron configuraciones para el módulo de análisis de datos
-- - Se mejoraron índices para búsquedas de socios
-- - Se agregaron campos ejemplo para diferentes tipos de crédito
