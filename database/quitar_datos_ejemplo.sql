-- Quita los datos de ejemplo (database/datos_ejemplo.sql).
-- Borra SOLO registros cuyo número empieza con DEMO-; no toca socios, cuentas ni créditos reales.
-- Después vuelve a correr analytics/ejecutar.php para actualizar el panel.

DELETE p FROM pagos_credito p JOIN creditos c ON c.id = p.credito_id WHERE c.numero_credito LIKE 'DEMO-%';
DELETE a FROM amortizacion a JOIN creditos c ON c.id = a.credito_id WHERE c.numero_credito LIKE 'DEMO-%';
DELETE FROM creditos WHERE numero_credito LIKE 'DEMO-%';
DELETE m FROM movimientos_ahorro m JOIN cuentas_ahorro c ON c.id = m.cuenta_id WHERE c.numero_cuenta LIKE 'DEMO-%';
DELETE FROM cuentas_ahorro WHERE numero_cuenta LIKE 'DEMO-%';
DELETE FROM socios WHERE numero_socio LIKE 'DEMO-%';

SELECT 'Datos de ejemplo eliminados' AS resultado;
