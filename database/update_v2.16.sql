-- Actualización v2.16: columnas que el código ya usa y la base de datos no tenía
-- Sistema de Gestión Integral de Caja de Ahorros
-- Compatible con MySQL 5.7+ y MariaDB (idempotente: solo agrega lo que falta)
--   creditos: destino_credito (Solicitudes), numero_contrato y numero_pagare (Dispersión)
--   pagos_online: datos del pago de PayPal que registra el portal del socio

SET @col := (SELECT COUNT(*) FROM information_schema.columns
             WHERE table_schema = DATABASE() AND table_name = 'creditos' AND column_name = 'destino_credito');
SET @sql := IF(@col = 0,
    'ALTER TABLE creditos ADD COLUMN destino_credito VARCHAR(255) NULL COMMENT ''Destino o uso del credito'' AFTER motivo_rechazo',
    'SELECT ''destino_credito ya existe'' AS msg');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @col := (SELECT COUNT(*) FROM information_schema.columns
             WHERE table_schema = DATABASE() AND table_name = 'creditos' AND column_name = 'numero_contrato');
SET @sql := IF(@col = 0,
    'ALTER TABLE creditos ADD COLUMN numero_contrato VARCHAR(50) NULL COMMENT ''Numero de contrato al formalizar'' AFTER destino_credito',
    'SELECT ''numero_contrato ya existe'' AS msg');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @col := (SELECT COUNT(*) FROM information_schema.columns
             WHERE table_schema = DATABASE() AND table_name = 'creditos' AND column_name = 'numero_pagare');
SET @sql := IF(@col = 0,
    'ALTER TABLE creditos ADD COLUMN numero_pagare VARCHAR(50) NULL COMMENT ''Numero de pagare al formalizar'' AFTER numero_contrato',
    'SELECT ''numero_pagare ya existe'' AS msg');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @col := (SELECT COUNT(*) FROM information_schema.columns
             WHERE table_schema = DATABASE() AND table_name = 'pagos_online' AND column_name = 'paypal_transaction_id');
SET @sql := IF(@col = 0,
    'ALTER TABLE pagos_online ADD COLUMN paypal_transaction_id VARCHAR(100) NULL AFTER paypal_payer_id',
    'SELECT ''paypal_transaction_id ya existe'' AS msg');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @col := (SELECT COUNT(*) FROM information_schema.columns
             WHERE table_schema = DATABASE() AND table_name = 'pagos_online' AND column_name = 'payer_email');
SET @sql := IF(@col = 0,
    'ALTER TABLE pagos_online ADD COLUMN payer_email VARCHAR(255) NULL AFTER paypal_transaction_id',
    'SELECT ''payer_email ya existe'' AS msg');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @col := (SELECT COUNT(*) FROM information_schema.columns
             WHERE table_schema = DATABASE() AND table_name = 'pagos_online' AND column_name = 'datos_respuesta');
SET @sql := IF(@col = 0,
    'ALTER TABLE pagos_online ADD COLUMN datos_respuesta TEXT NULL AFTER notas',
    'SELECT ''datos_respuesta ya existe'' AS msg');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SELECT 'update_v2.16 aplicado correctamente' AS resultado;
