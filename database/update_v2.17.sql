-- v2.17: registro de recordatorios de pago enviados, para no repetirlos
CREATE TABLE IF NOT EXISTS recordatorios_enviados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    amortizacion_id INT NOT NULL,
    tipo ENUM('por_vencer','vencida') NOT NULL,
    enviado_en DATETIME NOT NULL,
    KEY idx_cuota (amortizacion_id, tipo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
