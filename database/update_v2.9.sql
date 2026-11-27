-- Actualización v2.9: Formulario público "Solicitud de Ingreso al Sistema"
-- Sistema de Gestión Integral de Caja de Ahorros
-- Compatible con MySQL 5.7+

-- 1) Crear tipo de formulario base para "Solicitud de Ingreso al Sistema" (si no existe)
--    Nota: Se registra como inactivo para que no aparezca como tipo de crédito operativo.
INSERT INTO tipos_credito (
    nombre, descripcion, tasa_interes, plazo_minimo, plazo_maximo, monto_minimo, monto_maximo, requisitos, activo
)
SELECT
    'Solicitud de Ingreso al Sistema',
    'Formulario público para solicitar ingreso al Sistema de Ahorro',
    0.0000, 0, 0, 0.00, 0.00,
    'Uso interno para formulario de solicitud de ingreso',
    0
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM tipos_credito WHERE nombre = 'Solicitud de Ingreso al Sistema'
);

-- 2) Campos iniciales del formulario (solo se insertan si no existen)
INSERT INTO tipo_credito_campos (tipo_credito_id, campo_nombre, campo_etiqueta, campo_tipo, campo_placeholder, es_requerido, orden, activo)
SELECT t.id, 'nombre_completo', 'Nombre Completo', 'text', 'Ingresa tu nombre completo', 1, 1, 1
FROM tipos_credito t
WHERE t.nombre = 'Solicitud de Ingreso al Sistema'
  AND NOT EXISTS (
      SELECT 1 FROM tipo_credito_campos c
      WHERE c.tipo_credito_id = t.id AND c.campo_nombre = 'nombre_completo' AND c.activo = 1
  );

INSERT INTO tipo_credito_campos (tipo_credito_id, campo_nombre, campo_etiqueta, campo_tipo, campo_placeholder, es_requerido, orden, activo)
SELECT t.id, 'email', 'Correo Electrónico', 'email', 'correo@ejemplo.com', 1, 2, 1
FROM tipos_credito t
WHERE t.nombre = 'Solicitud de Ingreso al Sistema'
  AND NOT EXISTS (
      SELECT 1 FROM tipo_credito_campos c
      WHERE c.tipo_credito_id = t.id AND c.campo_nombre = 'email' AND c.activo = 1
  );

INSERT INTO tipo_credito_campos (tipo_credito_id, campo_nombre, campo_etiqueta, campo_tipo, campo_placeholder, es_requerido, orden, activo)
SELECT t.id, 'telefono', 'Teléfono', 'tel', '10 dígitos', 0, 3, 1
FROM tipos_credito t
WHERE t.nombre = 'Solicitud de Ingreso al Sistema'
  AND NOT EXISTS (
      SELECT 1 FROM tipo_credito_campos c
      WHERE c.tipo_credito_id = t.id AND c.campo_nombre = 'telefono' AND c.activo = 1
  );

INSERT INTO tipo_credito_campos (tipo_credito_id, campo_nombre, campo_etiqueta, campo_tipo, campo_placeholder, es_requerido, orden, activo)
SELECT t.id, 'motivo_ingreso', 'Motivo de Solicitud', 'textarea', 'Describe brevemente tu solicitud de ingreso', 1, 4, 1
FROM tipos_credito t
WHERE t.nombre = 'Solicitud de Ingreso al Sistema'
  AND NOT EXISTS (
      SELECT 1 FROM tipo_credito_campos c
      WHERE c.tipo_credito_id = t.id AND c.campo_nombre = 'motivo_ingreso' AND c.activo = 1
  );

-- 3) Tabla para almacenar solicitudes públicas de ingreso al sistema
CREATE TABLE IF NOT EXISTS solicitudes_ingreso_sistema (
    id INT AUTO_INCREMENT PRIMARY KEY,
    folio VARCHAR(40) NOT NULL,
    tipo_credito_id INT NOT NULL,
    nombre_solicitante VARCHAR(255) NULL,
    email_solicitante VARCHAR(255) NULL,
    telefono_solicitante VARCHAR(30) NULL,
    datos_formulario LONGTEXT NOT NULL COMMENT 'JSON con respuestas del formulario dinámico',
    estatus ENUM('pendiente', 'atendida', 'rechazada') DEFAULT 'pendiente',
    ip VARCHAR(45) NULL,
    user_agent VARCHAR(500) NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_folio (folio),
    INDEX idx_tipo_credito (tipo_credito_id),
    INDEX idx_created_at (created_at),
    INDEX idx_estatus (estatus),
    FOREIGN KEY (tipo_credito_id) REFERENCES tipos_credito(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SELECT 'update_v2.9 aplicado correctamente' AS resultado;
