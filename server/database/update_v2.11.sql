-- Actualización v2.11: Correcciones de configuración SMTP y notificación de aprobación de solicitudes
-- Sistema de Gestión Integral de Caja de Ahorros
-- Compatible con MySQL 5.7+

-- 1) Normalizar configuraciones SMTP guardadas previamente con entidades HTML
UPDATE configuraciones
SET valor = REPLACE(
                REPLACE(
                    REPLACE(
                        REPLACE(
                            REPLACE(valor, '&amp;', '&'),
                        '&#039;', "'"),
                    '&quot;', '"'),
                '&lt;', '<'),
            '&gt;', '>')
WHERE clave IN ('smtp_password', 'smtp_user', 'smtp_from_name', 'correo_sistema')
  AND (
        valor LIKE '%&amp;%'
        OR valor LIKE '%&#039;%'
        OR valor LIKE '%&quot;%'
        OR valor LIKE '%&lt;%'
        OR valor LIKE '%&gt;%'
  );

SELECT 'update_v2.11 aplicado correctamente' AS resultado;
