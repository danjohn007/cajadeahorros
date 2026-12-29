-- v2.16: datos capturados de cada solicitud de crédito que no tienen columna en socios ni en creditos
CREATE TABLE IF NOT EXISTS solicitudes_captura (
    credito_id INT NOT NULL PRIMARY KEY,
    datos TEXT NOT NULL,
    usuario_id INT NULL,
    actualizado_en DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
