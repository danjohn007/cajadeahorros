-- =====================================================================
-- DATOS DE EJEMPLO (solo para demostración)
-- 60 socios, sus cuentas de ahorro con aportaciones, y 50 créditos con su tabla de
-- amortización y pagos. Todo lleva el prefijo DEMO- en el número de socio, de cuenta
-- y de crédito, así no se mezcla con los datos reales de la caja.
--
-- Cargar:  phpMyAdmin > base de la caja > Importar > este archivo
-- Quitar:  importar database/quitar_datos_ejemplo.sql (borra solo lo que empieza con DEMO-)
-- Después de cualquiera de los dos, vuelve a correr analytics/ejecutar.php para
-- actualizar el panel.
--
-- Las fechas son relativas al día en que se importa (CURDATE()).
-- Requiere haber aplicado database/produccion_cajasnte40.sql.
-- =====================================================================

SET NAMES utf8mb4;

DELETE p FROM pagos_credito p JOIN creditos c ON c.id = p.credito_id WHERE c.numero_credito LIKE 'DEMO-%';
DELETE a FROM amortizacion a JOIN creditos c ON c.id = a.credito_id WHERE c.numero_credito LIKE 'DEMO-%';
DELETE FROM creditos WHERE numero_credito LIKE 'DEMO-%';
DELETE m FROM movimientos_ahorro m JOIN cuentas_ahorro c ON c.id = m.cuenta_id WHERE c.numero_cuenta LIKE 'DEMO-%';
DELETE FROM cuentas_ahorro WHERE numero_cuenta LIKE 'DEMO-%';
DELETE FROM socios WHERE numero_socio LIKE 'DEMO-%';

INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-001', 'Sofía 001', 'Demo Soto', 'M', DATE_SUB(CURDATE(), INTERVAL 16174 DAY), 1, 41000, DATE_SUB(CURDATE(), INTERVAL 1248 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-002', 'Jorge 002', 'Demo Ruiz', 'F', DATE_SUB(CURDATE(), INTERVAL 22214 DAY), 2, 40000, DATE_SUB(CURDATE(), INTERVAL 1103 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-003', 'Miguel 003', 'Demo Ruiz', 'M', DATE_SUB(CURDATE(), INTERVAL 11665 DAY), 3, 27000, DATE_SUB(CURDATE(), INTERVAL 400 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-004', 'Elena 004', 'Demo Ríos', 'F', DATE_SUB(CURDATE(), INTERVAL 16242 DAY), 4, 22000, DATE_SUB(CURDATE(), INTERVAL 1013 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-005', 'Luis 005', 'Demo Gil', 'F', DATE_SUB(CURDATE(), INTERVAL 20715 DAY), 5, 13500, DATE_SUB(CURDATE(), INTERVAL 897 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-006', 'Paula 006', 'Demo Sol', 'F', DATE_SUB(CURDATE(), INTERVAL 15488 DAY), 6, 38000, DATE_SUB(CURDATE(), INTERVAL 488 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-007', 'Rosa 007', 'Demo Soto', 'M', DATE_SUB(CURDATE(), INTERVAL 17359 DAY), 7, 32000, DATE_SUB(CURDATE(), INTERVAL 1144 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-008', 'Laura 008', 'Demo Sol', 'F', DATE_SUB(CURDATE(), INTERVAL 11566 DAY), 8, 36000, DATE_SUB(CURDATE(), INTERVAL 1237 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-009', 'Pedro 009', 'Demo Paz', NULL, DATE_SUB(CURDATE(), INTERVAL 18147 DAY), 1, 25500, DATE_SUB(CURDATE(), INTERVAL 1060 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-010', 'Daniel 010', 'Demo Ruiz', 'M', DATE_SUB(CURDATE(), INTERVAL 22260 DAY), 2, 23000, DATE_SUB(CURDATE(), INTERVAL 464 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-011', 'María 011', 'Demo Paz', 'M', DATE_SUB(CURDATE(), INTERVAL 23112 DAY), NULL, 36000, DATE_SUB(CURDATE(), INTERVAL 1162 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-012', 'Raúl 012', 'Demo Gil', 'M', DATE_SUB(CURDATE(), INTERVAL 23488 DAY), 4, 38000, DATE_SUB(CURDATE(), INTERVAL 1161 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-013', 'Laura 013', 'Demo Gil', 'F', DATE_SUB(CURDATE(), INTERVAL 24447 DAY), 5, 28500, DATE_SUB(CURDATE(), INTERVAL 1322 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-014', 'Elena 014', 'Demo Cano', 'F', DATE_SUB(CURDATE(), INTERVAL 17889 DAY), 6, 36500, DATE_SUB(CURDATE(), INTERVAL 614 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-015', 'Paula 015', 'Demo Paz', 'M', DATE_SUB(CURDATE(), INTERVAL 12229 DAY), 7, 38000, DATE_SUB(CURDATE(), INTERVAL 1270 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-016', 'Lucía 016', 'Demo Paz', 'M', DATE_SUB(CURDATE(), INTERVAL 14822 DAY), 8, 40000, DATE_SUB(CURDATE(), INTERVAL 1155 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-017', 'Paula 017', 'Demo Soto', 'M', DATE_SUB(CURDATE(), INTERVAL 15554 DAY), 1, 29000, DATE_SUB(CURDATE(), INTERVAL 1137 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-018', 'Paula 018', 'Demo Vega', NULL, DATE_SUB(CURDATE(), INTERVAL 20657 DAY), 2, 25500, DATE_SUB(CURDATE(), INTERVAL 1127 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-019', 'Carlos 019', 'Demo Soto', 'F', DATE_SUB(CURDATE(), INTERVAL 10319 DAY), 3, 26000, DATE_SUB(CURDATE(), INTERVAL 1220 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-020', 'Luis 020', 'Demo Ruiz', 'F', DATE_SUB(CURDATE(), INTERVAL 12276 DAY), 4, 37500, DATE_SUB(CURDATE(), INTERVAL 228 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-021', 'Luis 021', 'Demo Sol', 'M', DATE_SUB(CURDATE(), INTERVAL 23017 DAY), 5, 21500, DATE_SUB(CURDATE(), INTERVAL 707 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-022', 'Ana 022', 'Demo Ríos', 'F', DATE_SUB(CURDATE(), INTERVAL 24430 DAY), NULL, 31500, DATE_SUB(CURDATE(), INTERVAL 516 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-023', 'Pedro 023', 'Demo Vega', 'F', DATE_SUB(CURDATE(), INTERVAL 11986 DAY), 7, 23000, DATE_SUB(CURDATE(), INTERVAL 1168 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-024', 'Paula 024', 'Demo Vega', 'F', DATE_SUB(CURDATE(), INTERVAL 10885 DAY), 8, 35500, DATE_SUB(CURDATE(), INTERVAL 527 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-025', 'Laura 025', 'Demo Vega', 'F', DATE_SUB(CURDATE(), INTERVAL 20706 DAY), 1, 35000, DATE_SUB(CURDATE(), INTERVAL 999 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-026', 'Rosa 026', 'Demo Soto', 'M', DATE_SUB(CURDATE(), INTERVAL 17546 DAY), 2, 9500, DATE_SUB(CURDATE(), INTERVAL 417 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-027', 'Ana 027', 'Demo Gil', NULL, DATE_SUB(CURDATE(), INTERVAL 17033 DAY), 3, 31500, DATE_SUB(CURDATE(), INTERVAL 252 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-028', 'Paula 028', 'Demo Soto', 'F', DATE_SUB(CURDATE(), INTERVAL 15949 DAY), 4, 37500, DATE_SUB(CURDATE(), INTERVAL 867 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-029', 'Pedro 029', 'Demo Gil', 'F', DATE_SUB(CURDATE(), INTERVAL 22005 DAY), 5, 19500, DATE_SUB(CURDATE(), INTERVAL 515 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-030', 'Pedro 030', 'Demo Luna', 'F', DATE_SUB(CURDATE(), INTERVAL 23342 DAY), 6, 30500, DATE_SUB(CURDATE(), INTERVAL 1139 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-031', 'Jorge 031', 'Demo Vega', 'M', DATE_SUB(CURDATE(), INTERVAL 21558 DAY), 7, 34500, DATE_SUB(CURDATE(), INTERVAL 269 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-032', 'Raúl 032', 'Demo Ruiz', 'M', DATE_SUB(CURDATE(), INTERVAL 19046 DAY), 8, 21000, DATE_SUB(CURDATE(), INTERVAL 1190 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-033', 'Sofía 033', 'Demo Vega', 'M', DATE_SUB(CURDATE(), INTERVAL 21004 DAY), NULL, 17500, DATE_SUB(CURDATE(), INTERVAL 528 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-034', 'Rosa 034', 'Demo Cano', 'F', DATE_SUB(CURDATE(), INTERVAL 18710 DAY), 2, 35500, DATE_SUB(CURDATE(), INTERVAL 361 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-035', 'Miguel 035', 'Demo Mora', 'F', DATE_SUB(CURDATE(), INTERVAL 12922 DAY), 3, 25500, DATE_SUB(CURDATE(), INTERVAL 1150 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-036', 'Lucía 036', 'Demo Paz', NULL, DATE_SUB(CURDATE(), INTERVAL 19572 DAY), 4, 20000, DATE_SUB(CURDATE(), INTERVAL 867 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-037', 'Daniel 037', 'Demo Luna', 'M', DATE_SUB(CURDATE(), INTERVAL 20923 DAY), 5, 26500, DATE_SUB(CURDATE(), INTERVAL 393 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-038', 'Rosa 038', 'Demo Gil', 'M', DATE_SUB(CURDATE(), INTERVAL 10928 DAY), 6, 38000, DATE_SUB(CURDATE(), INTERVAL 876 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-039', 'Carlos 039', 'Demo Gil', 'M', DATE_SUB(CURDATE(), INTERVAL 9476 DAY), 7, 31500, DATE_SUB(CURDATE(), INTERVAL 521 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-040', 'Laura 040', 'Demo Sol', 'M', DATE_SUB(CURDATE(), INTERVAL 11424 DAY), 8, 26500, DATE_SUB(CURDATE(), INTERVAL 1338 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-041', 'María 041', 'Demo Soto', 'F', DATE_SUB(CURDATE(), INTERVAL 22035 DAY), 1, 26000, DATE_SUB(CURDATE(), INTERVAL 1338 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-042', 'Sofía 042', 'Demo Ruiz', 'M', DATE_SUB(CURDATE(), INTERVAL 18797 DAY), 2, 19500, DATE_SUB(CURDATE(), INTERVAL 417 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-043', 'Carlos 043', 'Demo Cano', 'M', DATE_SUB(CURDATE(), INTERVAL 24026 DAY), 3, 15500, DATE_SUB(CURDATE(), INTERVAL 1237 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-044', 'Elena 044', 'Demo Cano', 'M', DATE_SUB(CURDATE(), INTERVAL 15362 DAY), NULL, 29000, DATE_SUB(CURDATE(), INTERVAL 530 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-045', 'Rosa 045', 'Demo Ruiz', NULL, DATE_SUB(CURDATE(), INTERVAL 8789 DAY), 5, 35000, DATE_SUB(CURDATE(), INTERVAL 726 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-046', 'Luis 046', 'Demo Soto', 'M', DATE_SUB(CURDATE(), INTERVAL 14586 DAY), 6, 10000, DATE_SUB(CURDATE(), INTERVAL 834 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-047', 'Paula 047', 'Demo Mora', 'F', DATE_SUB(CURDATE(), INTERVAL 16221 DAY), 7, 38000, DATE_SUB(CURDATE(), INTERVAL 277 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-048', 'Sofía 048', 'Demo Soto', 'M', DATE_SUB(CURDATE(), INTERVAL 22981 DAY), 8, 38500, DATE_SUB(CURDATE(), INTERVAL 1072 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-049', 'Elena 049', 'Demo Ríos', 'F', DATE_SUB(CURDATE(), INTERVAL 20469 DAY), 1, 25000, DATE_SUB(CURDATE(), INTERVAL 996 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-050', 'Elena 050', 'Demo Soto', 'F', DATE_SUB(CURDATE(), INTERVAL 9277 DAY), 2, 27000, DATE_SUB(CURDATE(), INTERVAL 876 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-051', 'Carlos 051', 'Demo Luna', 'F', DATE_SUB(CURDATE(), INTERVAL 16347 DAY), 3, 10000, DATE_SUB(CURDATE(), INTERVAL 1310 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-052', 'Luis 052', 'Demo Ruiz', 'M', DATE_SUB(CURDATE(), INTERVAL 11379 DAY), 4, 19000, DATE_SUB(CURDATE(), INTERVAL 451 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-053', 'Rosa 053', 'Demo Sol', 'F', DATE_SUB(CURDATE(), INTERVAL 22694 DAY), 5, 28000, DATE_SUB(CURDATE(), INTERVAL 258 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-054', 'Rosa 054', 'Demo Luna', NULL, DATE_SUB(CURDATE(), INTERVAL 17005 DAY), 6, 35500, DATE_SUB(CURDATE(), INTERVAL 986 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-055', 'Ana 055', 'Demo Gil', 'M', DATE_SUB(CURDATE(), INTERVAL 12030 DAY), NULL, 20500, DATE_SUB(CURDATE(), INTERVAL 1311 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-056', 'Ana 056', 'Demo Ruiz', 'F', DATE_SUB(CURDATE(), INTERVAL 14741 DAY), 8, 18000, DATE_SUB(CURDATE(), INTERVAL 667 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-057', 'María 057', 'Demo Sol', 'F', DATE_SUB(CURDATE(), INTERVAL 18295 DAY), 1, 25500, DATE_SUB(CURDATE(), INTERVAL 844 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-058', 'Daniel 058', 'Demo Cano', 'M', DATE_SUB(CURDATE(), INTERVAL 21709 DAY), 2, 11000, DATE_SUB(CURDATE(), INTERVAL 1252 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-059', 'Miguel 059', 'Demo Ruiz', 'F', DATE_SUB(CURDATE(), INTERVAL 9968 DAY), 3, 9500, DATE_SUB(CURDATE(), INTERVAL 697 DAY), 'activo', 'ACTIVO');
INSERT INTO socios (numero_socio, nombre, apellido_paterno, genero, fecha_nacimiento, unidad_trabajo_id, salario_mensual, fecha_alta, estatus, estado) VALUES ('DEMO-060', 'Lucía 060', 'Demo Cano', 'M', DATE_SUB(CURDATE(), INTERVAL 18060 DAY), 4, 32000, DATE_SUB(CURDATE(), INTERVAL 676 DAY), 'activo', 'ACTIVO');

-- Cuentas de ahorro y aportaciones
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-001', 7875.26, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1248 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-001';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-001');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 700.00, 0.00, 700.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 5.25, 700.00, 705.25, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 705.25, 1405.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 1405.25, 2055.25, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 2055.25, 2755.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 2755.25, 3355.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 25.16, 3355.25, 3380.41, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 3380.41, 4080.41, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 4080.41, 4680.41, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 4680.41, 5330.41, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 5330.41, 5980.41, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 44.85, 5980.41, 6025.26, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 6025.26, 6625.26, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 6625.26, 7225.26, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 7225.26, 7875.26, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-002', 15141.50, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1103 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-002';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-002');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1300.00, 0.00, 1300.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 9.75, 1300.00, 1309.75, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 1309.75, 2509.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 2509.75, 3709.75, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 3709.75, 5009.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 5009.75, 6259.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 46.95, 6259.75, 6306.70, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 6306.70, 7506.70, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 7506.70, 8756.70, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 8756.70, 10006.70, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 10006.70, 11306.70, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 84.80, 11306.70, 11391.50, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 11391.50, 12591.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 12591.50, 13891.50, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 13891.50, 15141.50, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-003', 18925.35, 0.0300, DATE_SUB(CURDATE(), INTERVAL 400 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-003';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-003');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1550.00, 0.00, 1550.00, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 11.62, 1550.00, 1561.62, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 1561.62, 3111.62, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 3111.62, 4661.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 4661.62, 6211.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 6211.62, 7761.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 58.21, 7761.62, 7819.83, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 7819.83, 9369.83, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 9369.83, 10919.83, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 10919.83, 12469.83, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1600.00, 12469.83, 14069.83, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 105.52, 14069.83, 14175.35, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 14175.35, 15725.35, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1600.00, 15725.35, 17325.35, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1600.00, 17325.35, 18925.35, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-004', 13272.30, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1013 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-004';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-004');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1050.00, 0.00, 1050.00, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 7.88, 1050.00, 1057.88, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 1057.88, 2107.88, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 2107.88, 3257.88, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 3257.88, 4357.88, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 4357.88, 5407.88, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 40.56, 5407.88, 5448.44, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 5448.44, 6548.44, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 6548.44, 7598.44, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 7598.44, 8748.44, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 8748.44, 9848.44, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 73.86, 9848.44, 9922.30, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 9922.30, 11072.30, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 11072.30, 12122.30, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 12122.30, 13272.30, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-005', 8530.15, 0.0300, DATE_SUB(CURDATE(), INTERVAL 897 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-005';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-005');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 700.00, 0.00, 700.00, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 5.25, 700.00, 705.25, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 705.25, 1405.25, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 1405.25, 2155.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 2155.25, 2905.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 2905.25, 3555.25, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 26.66, 3555.25, 3581.91, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 3581.91, 4281.91, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 4281.91, 4981.91, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 4981.91, 5731.91, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 5731.91, 6431.91, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 48.24, 6431.91, 6480.15, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 6480.15, 7130.15, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 7130.15, 7780.15, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 7780.15, 8530.15, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-006', 16451.27, 0.0300, DATE_SUB(CURDATE(), INTERVAL 488 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-006';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-006');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1300.00, 0.00, 1300.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 9.75, 1300.00, 1309.75, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1350.00, 1309.75, 2659.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1350.00, 2659.75, 4009.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1400.00, 4009.75, 5409.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 5409.75, 6709.75, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 50.32, 6709.75, 6760.07, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1350.00, 6760.07, 8110.07, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1400.00, 8110.07, 9510.07, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 9510.07, 10810.07, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1350.00, 10810.07, 12160.07, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 91.20, 12160.07, 12251.27, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1400.00, 12251.27, 13651.27, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1400.00, 13651.27, 15051.27, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1400.00, 15051.27, 16451.27, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-007', 8515.26, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1144 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-007';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-007');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 800.00, 0.00, 800.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 6.00, 800.00, 806.00, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 806.00, 1656.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 800.00, 1656.00, 2456.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 2456.00, 3306.00, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 3306.00, 4156.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 31.17, 4156.00, 4187.17, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 800.00, 4187.17, 4987.17, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 800.00, 4987.17, 5787.17, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 800.00, 5787.17, 6587.17, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'retiro', 1317.43, 6587.17, 5269.74, 'Retiro parcial', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 800.00, 5269.74, 6069.74, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 45.52, 6069.74, 6115.26, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 800.00, 6115.26, 6915.26, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 800.00, 6915.26, 7715.26, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 800.00, 7715.26, 8515.26, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-008', 14939.23, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1237 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-008';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-008');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1200.00, 0.00, 1200.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 9.00, 1200.00, 1209.00, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 1209.00, 2459.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 2459.00, 3659.00, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 3659.00, 4859.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 4859.00, 6159.00, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 46.19, 6159.00, 6205.19, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 6205.19, 7455.19, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 7455.19, 8705.19, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 8705.19, 9955.19, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 9955.19, 11205.19, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 84.04, 11205.19, 11289.23, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 11289.23, 12489.23, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 12489.23, 13689.23, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 13689.23, 14939.23, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-009', 8984.68, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1060 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-009';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-009');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 800.00, 0.00, 800.00, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 6.00, 800.00, 806.00, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 806.00, 1556.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 800.00, 1556.00, 2356.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 2356.00, 3056.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 3056.00, 3756.00, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 28.17, 3756.00, 3784.17, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 3784.17, 4534.17, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 4534.17, 5234.17, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 5234.17, 5984.17, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 5984.17, 6734.17, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 50.51, 6734.17, 6784.68, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 6784.68, 7484.68, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 7484.68, 8184.68, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 800.00, 8184.68, 8984.68, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-010', 6669.50, 0.0300, DATE_SUB(CURDATE(), INTERVAL 464 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-010';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-010');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1300.00, 0.00, 1300.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 1300.00, 2600.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'interes', 19.50, 2600.00, 2619.50, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 2619.50, 3919.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1350.00, 3919.50, 5269.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1400.00, 5269.50, 6669.50, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-011', 6309.46, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1162 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-011';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-011');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 550.00, 0.00, 550.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 4.12, 550.00, 554.12, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 554.12, 1154.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 1154.12, 1654.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 1654.12, 2154.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 2154.12, 2654.12, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 19.91, 2654.12, 2674.03, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 2674.03, 3174.03, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 3174.03, 3674.03, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 3674.03, 4224.03, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 4224.03, 4724.03, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 35.43, 4724.03, 4759.46, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 4759.46, 5309.46, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 5309.46, 5809.46, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 5809.46, 6309.46, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-012', 18522.73, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1161 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-012';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-012');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1500.00, 0.00, 1500.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 11.25, 1500.00, 1511.25, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1600.00, 1511.25, 3111.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 3111.25, 4611.25, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 4611.25, 6161.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 6161.25, 7661.25, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 57.46, 7661.25, 7718.71, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1600.00, 7718.71, 9318.71, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 9318.71, 10868.71, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 10868.71, 12368.71, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 12368.71, 13868.71, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 104.02, 13868.71, 13972.73, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 13972.73, 15522.73, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 15522.73, 17022.73, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 17022.73, 18522.73, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-013', 5502.69, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1322 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-013';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-013');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 500.00, 0.00, 500.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 3.75, 500.00, 503.75, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 503.75, 903.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 903.75, 1403.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 1403.75, 1803.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 1803.75, 2303.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 17.28, 2303.75, 2321.03, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 2321.03, 2821.03, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 2821.03, 3221.03, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 3221.03, 3721.03, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 3721.03, 4221.03, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 31.66, 4221.03, 4252.69, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 4252.69, 4652.69, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 4652.69, 5052.69, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 450.00, 5052.69, 5502.69, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-014', 15081.32, 0.0300, DATE_SUB(CURDATE(), INTERVAL 614 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-014';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-014');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1400.00, 0.00, 1400.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 10.50, 1400.00, 1410.50, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1400.00, 1410.50, 2810.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1400.00, 2810.50, 4210.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 4210.50, 5710.50, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1400.00, 5710.50, 7110.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 53.33, 7110.50, 7163.83, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1450.00, 7163.83, 8613.83, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1450.00, 8613.83, 10063.83, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 10063.83, 11563.83, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'retiro', 2312.77, 11563.83, 9251.06, 'Retiro parcial', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1450.00, 9251.06, 10701.06, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 80.26, 10701.06, 10781.32, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 10781.32, 12281.32, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1400.00, 12281.32, 13681.32, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1400.00, 13681.32, 15081.32, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-015', 10799.34, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1270 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-015';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-015');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 850.00, 0.00, 850.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 6.38, 850.00, 856.38, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 900.00, 856.38, 1756.38, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 1756.38, 2606.38, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 900.00, 2606.38, 3506.38, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 3506.38, 4356.38, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 32.67, 4356.38, 4389.05, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 900.00, 4389.05, 5289.05, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 5289.05, 6139.05, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 6139.05, 7089.05, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 7089.05, 8039.05, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 60.29, 8039.05, 8099.34, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 8099.34, 9049.34, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 9049.34, 9899.34, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 900.00, 9899.34, 10799.34, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-016', 6660.97, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1155 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-016';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-016');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 600.00, 0.00, 600.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 4.50, 600.00, 604.50, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 604.50, 1154.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 1154.50, 1654.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 1654.50, 2154.50, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 2154.50, 2654.50, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 19.91, 2654.50, 2674.41, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 2674.41, 3224.41, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 3224.41, 3774.41, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 3774.41, 4274.41, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 4274.41, 4874.41, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 36.56, 4874.41, 4910.97, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 4910.97, 5510.97, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 5510.97, 6060.97, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 6060.97, 6660.97, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-017', 8228.28, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1137 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-017';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-017');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 750.00, 0.00, 750.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 5.62, 750.00, 755.62, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 755.62, 1405.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 1405.62, 2155.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 2155.62, 2805.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 2805.62, 3455.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 25.92, 3455.62, 3481.54, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 3481.54, 4131.54, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 4131.54, 4781.54, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 4781.54, 5481.54, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 5481.54, 6231.54, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 46.74, 6231.54, 6278.28, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 6278.28, 6928.28, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 6928.28, 7578.28, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 7578.28, 8228.28, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-018', 14687.36, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1127 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-018';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-018');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1200.00, 0.00, 1200.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 9.00, 1200.00, 1209.00, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 1209.00, 2409.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 2409.00, 3609.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 3609.00, 4909.00, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 4909.00, 6109.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 45.82, 6109.00, 6154.82, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 6154.82, 7354.82, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 7354.82, 8554.82, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 8554.82, 9804.82, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 9804.82, 11004.82, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 82.54, 11004.82, 11087.36, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 11087.36, 12287.36, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 12287.36, 13487.36, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 13487.36, 14687.36, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-019', 10550.10, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1220 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-019';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-019');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 950.00, 0.00, 950.00, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 7.12, 950.00, 957.12, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 957.12, 1807.12, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 1807.12, 2657.12, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 2657.12, 3607.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 3607.12, 4457.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 33.43, 4457.12, 4490.55, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 4490.55, 5340.55, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 5340.55, 6190.55, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 6190.55, 7040.55, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 900.00, 7040.55, 7940.55, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 59.55, 7940.55, 8000.10, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 8000.10, 8850.10, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 8850.10, 9700.10, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 9700.10, 10550.10, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-020', 5968.00, 0.0300, DATE_SUB(CURDATE(), INTERVAL 228 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-020';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-020');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1250.00, 0.00, 1250.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 1250.00, 2400.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'interes', 18.00, 2400.00, 2418.00, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 2418.00, 3668.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 3668.00, 4818.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 4818.00, 5968.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-021', 6142.07, 0.0300, DATE_SUB(CURDATE(), INTERVAL 707 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-021';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-021');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 550.00, 0.00, 550.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 4.12, 550.00, 554.12, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 554.12, 1154.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 1154.12, 1704.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 1704.12, 2254.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 2254.12, 2804.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 21.03, 2804.12, 2825.15, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 2825.15, 3375.15, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 3375.15, 4025.15, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 4025.15, 4575.15, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'retiro', 915.03, 4575.15, 3660.12, 'Retiro parcial', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 3660.12, 4260.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 31.95, 4260.12, 4292.07, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 4292.07, 4842.07, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 4842.07, 5492.07, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 5492.07, 6142.07, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-022', 15999.02, 0.0300, DATE_SUB(CURDATE(), INTERVAL 516 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-022';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-022');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1350.00, 0.00, 1350.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 10.12, 1350.00, 1360.12, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1350.00, 1360.12, 2710.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 2710.12, 4010.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 4010.12, 5310.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 5310.12, 6610.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 49.58, 6610.12, 6659.70, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 6659.70, 7959.70, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 7959.70, 9259.70, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1350.00, 9259.70, 10609.70, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 10609.70, 11909.70, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 89.32, 11909.70, 11999.02, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 11999.02, 13299.02, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1400.00, 13299.02, 14699.02, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 14699.02, 15999.02, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-023', 15696.77, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1168 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-023';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-023');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1350.00, 0.00, 1350.00, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 10.12, 1350.00, 1360.12, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 1360.12, 2610.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 2610.12, 3910.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 3910.12, 5210.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 5210.12, 6510.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 48.83, 6510.12, 6558.95, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1350.00, 6558.95, 7908.95, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 7908.95, 9158.95, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 9158.95, 10408.95, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 10408.95, 11708.95, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 87.82, 11708.95, 11796.77, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 11796.77, 13046.77, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 13046.77, 14346.77, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1350.00, 14346.77, 15696.77, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-024', 18118.59, 0.0300, DATE_SUB(CURDATE(), INTERVAL 527 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-024';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-024');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1500.00, 0.00, 1500.00, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 11.25, 1500.00, 1511.25, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 1511.25, 3061.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 3061.25, 4561.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1450.00, 4561.25, 6011.25, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1450.00, 6011.25, 7461.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 55.96, 7461.25, 7517.21, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 7517.21, 9017.21, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 9017.21, 10567.21, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 10567.21, 12067.21, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1450.00, 12067.21, 13517.21, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 101.38, 13517.21, 13618.59, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1450.00, 13618.59, 15068.59, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 15068.59, 16618.59, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 16618.59, 18118.59, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-025', 14586.62, 0.0300, DATE_SUB(CURDATE(), INTERVAL 999 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-025';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-025');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1250.00, 0.00, 1250.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 9.38, 1250.00, 1259.38, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 1259.38, 2459.38, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 2459.38, 3709.38, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 3709.38, 4909.38, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 4909.38, 6059.38, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 45.45, 6059.38, 6104.83, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 6104.83, 7354.83, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 7354.83, 8504.83, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 8504.83, 9754.83, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 9754.83, 10904.83, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 81.79, 10904.83, 10986.62, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 10986.62, 12136.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 12136.62, 13336.62, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 13336.62, 14586.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-026', 8378.65, 0.0300, DATE_SUB(CURDATE(), INTERVAL 417 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-026';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-026');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 700.00, 0.00, 700.00, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 5.25, 700.00, 705.25, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 705.25, 1405.25, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 1405.25, 2105.25, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 2105.25, 2755.25, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 2755.25, 3505.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 26.29, 3505.25, 3531.54, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 3531.54, 4231.54, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 4231.54, 4881.54, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 4881.54, 5631.54, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 5631.54, 6281.54, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 47.11, 6281.54, 6328.65, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 6328.65, 6978.65, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 6978.65, 7728.65, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 7728.65, 8378.65, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-027', 11759.51, 0.0300, DATE_SUB(CURDATE(), INTERVAL 252 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-027';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-027');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1000.00, 0.00, 1000.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 7.50, 1000.00, 1007.50, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 1007.50, 1957.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 1957.50, 2907.50, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 2907.50, 3857.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 3857.50, 4857.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 36.43, 4857.50, 4893.93, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 4893.93, 5843.93, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 5843.93, 6843.93, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 6843.93, 7793.93, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 7793.93, 8743.93, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 65.58, 8743.93, 8809.51, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 8809.51, 9759.51, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 9759.51, 10809.51, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 10809.51, 11759.51, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-028', 6709.91, 0.0300, DATE_SUB(CURDATE(), INTERVAL 867 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-028';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-028');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 700.00, 0.00, 700.00, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 5.25, 700.00, 705.25, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 705.25, 1305.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 1305.25, 1955.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 1955.25, 2655.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 2655.25, 3255.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 24.41, 3255.25, 3279.66, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 3279.66, 3979.66, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 3979.66, 4579.66, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 4579.66, 5279.66, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'retiro', 1055.93, 5279.66, 4223.73, 'Retiro parcial', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 4223.73, 4823.73, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 36.18, 4823.73, 4859.91, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 4859.91, 5459.91, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 5459.91, 6109.91, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 6109.91, 6709.91, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-029', 11809.50, 0.0300, DATE_SUB(CURDATE(), INTERVAL 515 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-029';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-029');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 950.00, 0.00, 950.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 7.12, 950.00, 957.12, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 957.12, 1907.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 1907.12, 2907.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 2907.12, 3857.12, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 3857.12, 4857.12, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 36.43, 4857.12, 4893.55, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 4893.55, 5943.55, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 5943.55, 6893.55, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 6893.55, 7843.55, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 7843.55, 8793.55, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 65.95, 8793.55, 8859.50, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 8859.50, 9859.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 9859.50, 10859.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 10859.50, 11809.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-030', 5766.88, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1139 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-030';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-030');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1100.00, 0.00, 1100.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 1100.00, 2250.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'interes', 16.88, 2250.00, 2266.88, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 2266.88, 3416.88, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 3416.88, 4566.88, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 4566.88, 5766.88, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-031', 7316.23, 0.0300, DATE_SUB(CURDATE(), INTERVAL 269 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-031';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-031');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 600.00, 0.00, 600.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 4.50, 600.00, 604.50, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 604.50, 1204.50, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 1204.50, 1754.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 1754.50, 2304.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 2304.50, 2904.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 21.78, 2904.50, 2926.28, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 2926.28, 3476.28, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 3476.28, 4126.28, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 4126.28, 4776.28, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 4776.28, 5326.28, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 39.95, 5326.28, 5366.23, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 5366.23, 6016.23, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 6016.23, 6666.23, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 6666.23, 7316.23, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-032', 10852.36, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1190 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-032';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-032');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 900.00, 0.00, 900.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 6.75, 900.00, 906.75, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 900.00, 906.75, 1806.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 1806.75, 2756.75, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 2756.75, 3706.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 3706.75, 4556.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 34.18, 4556.75, 4590.93, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 900.00, 4590.93, 5490.93, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 5490.93, 6340.93, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 900.00, 6340.93, 7240.93, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 7240.93, 8190.93, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 61.43, 8190.93, 8252.36, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 900.00, 8252.36, 9152.36, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 9152.36, 10002.36, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 10002.36, 10852.36, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-033', 7116.23, 0.0300, DATE_SUB(CURDATE(), INTERVAL 528 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-033';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-033');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 600.00, 0.00, 600.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 4.50, 600.00, 604.50, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 604.50, 1254.50, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 1254.50, 1804.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 1804.50, 2354.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 2354.50, 2904.50, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 21.78, 2904.50, 2926.28, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 2926.28, 3476.28, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 3476.28, 4026.28, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 4026.28, 4676.28, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 4676.28, 5326.28, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 39.95, 5326.28, 5366.23, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 5366.23, 5916.23, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 5916.23, 6516.23, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 6516.23, 7116.23, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-034', 14483.98, 0.0300, DATE_SUB(CURDATE(), INTERVAL 361 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-034';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-034');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1250.00, 0.00, 1250.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 9.38, 1250.00, 1259.38, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 1259.38, 2409.38, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 2409.38, 3559.38, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 3559.38, 4709.38, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 4709.38, 5859.38, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 43.95, 5859.38, 5903.33, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 5903.33, 7153.33, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 7153.33, 8403.33, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 8403.33, 9553.33, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 9553.33, 10753.33, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 80.65, 10753.33, 10833.98, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 10833.98, 11983.98, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 11983.98, 13233.98, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 13233.98, 14483.98, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-035', 11894.38, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1150 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-035';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-035');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1100.00, 0.00, 1100.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 8.25, 1100.00, 1108.25, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 1108.25, 2258.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 2258.25, 3358.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 3358.25, 4558.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 4558.25, 5758.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 43.19, 5758.25, 5801.44, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 5801.44, 6901.44, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 6901.44, 8001.44, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 8001.44, 9101.44, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'retiro', 1820.29, 9101.44, 7281.15, 'Retiro parcial', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 7281.15, 8431.15, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 63.23, 8431.15, 8494.38, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 8494.38, 9594.38, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 9594.38, 10694.38, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 10694.38, 11894.38, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-036', 14282.08, 0.0300, DATE_SUB(CURDATE(), INTERVAL 867 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-036';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-036');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1150.00, 0.00, 1150.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 8.62, 1150.00, 1158.62, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 1158.62, 2308.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 2308.62, 3458.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 3458.62, 4708.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 4708.62, 5858.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 43.94, 5858.62, 5902.56, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 5902.56, 7102.56, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 7102.56, 8252.56, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 8252.56, 9452.56, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 9452.56, 10602.56, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 79.52, 10602.56, 10682.08, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 10682.08, 11882.08, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 11882.08, 13032.08, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 13032.08, 14282.08, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-037', 16101.65, 0.0300, DATE_SUB(CURDATE(), INTERVAL 393 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-037';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-037');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1350.00, 0.00, 1350.00, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 10.12, 1350.00, 1360.12, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1400.00, 1360.12, 2760.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 2760.12, 4060.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 4060.12, 5360.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1400.00, 5360.12, 6760.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 50.70, 6760.12, 6810.82, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1350.00, 6810.82, 8160.82, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 8160.82, 9460.82, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 9460.82, 10760.82, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1350.00, 10760.82, 12110.82, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 90.83, 12110.82, 12201.65, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 12201.65, 13501.65, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 13501.65, 14801.65, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 14801.65, 16101.65, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-038', 4239.51, 0.0300, DATE_SUB(CURDATE(), INTERVAL 876 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-038';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-038');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 300.00, 0.00, 300.00, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 2.25, 300.00, 302.25, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 350.00, 302.25, 652.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 652.25, 1052.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 1052.25, 1452.25, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 300.00, 1452.25, 1752.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 13.14, 1752.25, 1765.39, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 1765.39, 2165.39, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 2165.39, 2565.39, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 300.00, 2565.39, 2865.39, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 350.00, 2865.39, 3215.39, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 24.12, 3215.39, 3239.51, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 300.00, 3239.51, 3539.51, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 350.00, 3539.51, 3889.51, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 350.00, 3889.51, 4239.51, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-039', 19177.98, 0.0300, DATE_SUB(CURDATE(), INTERVAL 521 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-039';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-039');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1550.00, 0.00, 1550.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 11.62, 1550.00, 1561.62, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 1561.62, 3111.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 3111.62, 4661.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 4661.62, 6211.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1650.00, 6211.62, 7861.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 58.96, 7861.62, 7920.58, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1600.00, 7920.58, 9520.58, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1600.00, 9520.58, 11120.58, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1650.00, 11120.58, 12770.58, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 12770.58, 14320.58, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 107.40, 14320.58, 14427.98, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 14427.98, 15977.98, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 15977.98, 17527.98, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1650.00, 17527.98, 19177.98, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-040', 4513.12, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1338 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-040';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-040');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 850.00, 0.00, 850.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 900.00, 850.00, 1750.00, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'interes', 13.12, 1750.00, 1763.12, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 1763.12, 2713.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 2713.12, 3663.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 850.00, 3663.12, 4513.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-041', 5349.31, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1338 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-041';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-041');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 450.00, 0.00, 450.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 3.38, 450.00, 453.38, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 453.38, 953.38, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 450.00, 953.38, 1403.38, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 1403.38, 1803.38, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 450.00, 1803.38, 2253.38, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 16.90, 2253.38, 2270.28, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 2270.28, 2670.28, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 2670.28, 3070.28, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 3070.28, 3470.28, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 3470.28, 3870.28, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 29.03, 3870.28, 3899.31, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 3899.31, 4399.31, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 4399.31, 4899.31, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 450.00, 4899.31, 5349.31, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-042', 15687.34, 0.0300, DATE_SUB(CURDATE(), INTERVAL 417 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-042';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-042');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1500.00, 0.00, 1500.00, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 11.25, 1500.00, 1511.25, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1450.00, 1511.25, 2961.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 2961.25, 4511.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1450.00, 4511.25, 5961.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 5961.25, 7511.25, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 56.33, 7511.25, 7567.58, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 7567.58, 9117.58, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 9117.58, 10617.58, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1450.00, 10617.58, 12067.58, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'retiro', 2413.52, 12067.58, 9654.06, 'Retiro parcial', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1450.00, 9654.06, 11104.06, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 83.28, 11104.06, 11187.34, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 11187.34, 12687.34, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 12687.34, 14187.34, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 14187.34, 15687.34, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-043', 15393.01, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1237 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-043';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-043');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1250.00, 0.00, 1250.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 9.38, 1250.00, 1259.38, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 1259.38, 2509.38, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 2509.38, 3809.38, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 3809.38, 5109.38, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 5109.38, 6359.38, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 47.70, 6359.38, 6407.08, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 6407.08, 7657.08, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1300.00, 7657.08, 8957.08, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 8957.08, 10207.08, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 10207.08, 11457.08, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 85.93, 11457.08, 11543.01, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1350.00, 11543.01, 12893.01, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 12893.01, 14143.01, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 14143.01, 15393.01, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-044', 5146.66, 0.0300, DATE_SUB(CURDATE(), INTERVAL 530 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-044';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-044');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 400.00, 0.00, 400.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 3.00, 400.00, 403.00, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 403.00, 803.00, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 803.00, 1203.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 1203.00, 1703.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 1703.00, 2103.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 15.77, 2103.00, 2118.77, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 2118.77, 2518.77, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 2518.77, 2918.77, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 2918.77, 3318.77, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 3318.77, 3718.77, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 27.89, 3718.77, 3746.66, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 3746.66, 4246.66, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 4246.66, 4646.66, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 4646.66, 5146.66, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-045', 12264.40, 0.0300, DATE_SUB(CURDATE(), INTERVAL 726 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-045';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-045');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1000.00, 0.00, 1000.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 7.50, 1000.00, 1007.50, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 1007.50, 2107.50, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 2107.50, 3107.50, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 3107.50, 4107.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 4107.50, 5107.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 38.31, 5107.50, 5145.81, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 5145.81, 6145.81, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 6145.81, 7145.81, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 7145.81, 8145.81, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 8145.81, 9145.81, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 68.59, 9145.81, 9214.40, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 9214.40, 10214.40, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 10214.40, 11264.40, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 11264.40, 12264.40, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-046', 18472.35, 0.0300, DATE_SUB(CURDATE(), INTERVAL 834 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-046';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-046');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1500.00, 0.00, 1500.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 11.25, 1500.00, 1511.25, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1600.00, 1511.25, 3111.25, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 3111.25, 4661.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 4661.25, 6161.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 6161.25, 7661.25, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 57.46, 7661.25, 7718.71, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 7718.71, 9218.71, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 9218.71, 10718.71, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 10718.71, 12218.71, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1600.00, 12218.71, 13818.71, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 103.64, 13818.71, 13922.35, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 13922.35, 15472.35, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 15472.35, 16972.35, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1500.00, 16972.35, 18472.35, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-047', 7669.99, 0.0300, DATE_SUB(CURDATE(), INTERVAL 277 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-047';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-047');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 600.00, 0.00, 600.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 4.50, 600.00, 604.50, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 604.50, 1204.50, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 1204.50, 1804.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 1804.50, 2504.50, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 2504.50, 3104.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 23.28, 3104.50, 3127.78, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 3127.78, 3727.78, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 3727.78, 4327.78, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 4327.78, 4927.78, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 4927.78, 5627.78, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 42.21, 5627.78, 5669.99, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 5669.99, 6369.99, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 6369.99, 7019.99, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 7019.99, 7669.99, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-048', 4491.77, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1072 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-048';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-048');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 350.00, 0.00, 350.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 2.62, 350.00, 352.62, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 350.00, 352.62, 702.62, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 450.00, 702.62, 1152.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 350.00, 1152.62, 1502.62, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 1502.62, 1902.62, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 14.27, 1902.62, 1916.89, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 350.00, 1916.89, 2266.89, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 350.00, 2266.89, 2616.89, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 350.00, 2616.89, 2966.89, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 350.00, 2966.89, 3316.89, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 24.88, 3316.89, 3341.77, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 350.00, 3341.77, 3691.77, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 450.00, 3691.77, 4141.77, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 350.00, 4141.77, 4491.77, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-049', 11752.50, 0.0300, DATE_SUB(CURDATE(), INTERVAL 996 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-049';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-049');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1100.00, 0.00, 1100.00, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 8.25, 1100.00, 1108.25, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 1108.25, 2208.25, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 2208.25, 3308.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 3308.25, 4458.25, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 4458.25, 5558.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 41.69, 5558.25, 5599.94, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 5599.94, 6749.94, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 6749.94, 7849.94, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 7849.94, 9049.94, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'retiro', 1809.99, 9049.94, 7239.95, 'Retiro parcial', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 7239.95, 8339.95, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 62.55, 8339.95, 8402.50, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 8402.50, 9552.50, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 9552.50, 10652.50, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 10652.50, 11752.50, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-050', 5968.00, 0.0300, DATE_SUB(CURDATE(), INTERVAL 876 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-050';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-050');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1250.00, 0.00, 1250.00, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 1250.00, 2400.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'interes', 18.00, 2400.00, 2418.00, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1250.00, 2418.00, 3668.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 3668.00, 4818.00, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 4818.00, 5968.00, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-051', 8377.15, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1310 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-051';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-051');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 650.00, 0.00, 650.00, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 4.88, 650.00, 654.88, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 654.88, 1304.88, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 1304.88, 2004.88, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 2004.88, 2754.88, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 2754.88, 3404.88, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 25.54, 3404.88, 3430.42, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 3430.42, 4180.42, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 4180.42, 4830.42, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 4830.42, 5580.42, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 5580.42, 6230.42, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 46.73, 6230.42, 6277.15, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 750.00, 6277.15, 7027.15, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 650.00, 7027.15, 7677.15, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 700.00, 7677.15, 8377.15, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-052', 11406.12, 0.0300, DATE_SUB(CURDATE(), INTERVAL 451 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-052';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-052');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 900.00, 0.00, 900.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 6.75, 900.00, 906.75, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 900.00, 906.75, 1806.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 1806.75, 2806.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 2806.75, 3806.75, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 3806.75, 4756.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 35.68, 4756.75, 4792.43, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 900.00, 4792.43, 5692.43, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 5692.43, 6642.43, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 6642.43, 7592.43, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 900.00, 7592.43, 8492.43, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 63.69, 8492.43, 8556.12, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 8556.12, 9506.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 900.00, 9506.12, 10406.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 10406.12, 11406.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-053', 5250.80, 0.0300, DATE_SUB(CURDATE(), INTERVAL 258 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-053';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-053');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 500.00, 0.00, 500.00, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 3.75, 500.00, 503.75, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 503.75, 903.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 450.00, 903.75, 1353.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 450.00, 1353.75, 1803.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 450.00, 1803.75, 2253.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 16.90, 2253.75, 2270.65, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 2270.65, 2670.65, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 2670.65, 3170.65, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 3170.65, 3570.65, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 450.00, 3570.65, 4020.65, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 30.15, 4020.65, 4050.80, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 4050.80, 4450.80, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 4450.80, 4850.80, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 4850.80, 5250.80, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-054', 6307.57, 0.0300, DATE_SUB(CURDATE(), INTERVAL 986 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-054';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-054');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 500.00, 0.00, 500.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 3.75, 500.00, 503.75, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 503.75, 1053.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 1053.75, 1553.75, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 1553.75, 2053.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 2053.75, 2553.75, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 19.15, 2553.75, 2572.90, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 2572.90, 3122.90, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 3122.90, 3622.90, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 3622.90, 4122.90, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 4122.90, 4622.90, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 34.67, 4622.90, 4657.57, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 600.00, 4657.57, 5257.57, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 500.00, 5257.57, 5757.57, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 550.00, 5757.57, 6307.57, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-055', 19228.74, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1311 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-055';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-055');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1550.00, 0.00, 1550.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 11.62, 1550.00, 1561.62, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 1561.62, 3111.62, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 3111.62, 4661.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1650.00, 4661.62, 6311.62, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1650.00, 6311.62, 7961.62, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 59.71, 7961.62, 8021.33, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 8021.33, 9571.33, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 9571.33, 11121.33, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 11121.33, 12671.33, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1650.00, 12671.33, 14321.33, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 107.41, 14321.33, 14428.74, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1600.00, 14428.74, 16028.74, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1550.00, 16028.74, 17578.74, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1650.00, 17578.74, 19228.74, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-056', 10560.61, 0.0300, DATE_SUB(CURDATE(), INTERVAL 667 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-056';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-056');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 950.00, 0.00, 950.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 7.12, 950.00, 957.12, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 957.12, 1907.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 1907.12, 2957.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 2957.12, 4007.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 4007.12, 4957.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 37.18, 4957.12, 4994.30, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 4994.30, 6044.30, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 6044.30, 6994.30, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 6994.30, 7944.30, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'retiro', 1588.86, 7944.30, 6355.44, 'Retiro parcial', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 6355.44, 7355.44, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 55.17, 7355.44, 7410.61, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 7410.61, 8460.61, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 8460.61, 9510.61, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 9510.61, 10560.61, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-057', 4845.16, 0.0300, DATE_SUB(CURDATE(), INTERVAL 844 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-057';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-057');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 400.00, 0.00, 400.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 3.00, 400.00, 403.00, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 350.00, 403.00, 753.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 450.00, 753.00, 1203.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 350.00, 1203.00, 1553.00, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 450.00, 1553.00, 2003.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 15.02, 2003.00, 2018.02, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 350.00, 2018.02, 2368.02, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 450.00, 2368.02, 2818.02, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 2818.02, 3218.02, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 3218.02, 3618.02, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 27.14, 3618.02, 3645.16, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 350.00, 3645.16, 3995.16, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 450.00, 3995.16, 4445.16, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 400.00, 4445.16, 4845.16, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-058', 12012.51, 0.0300, DATE_SUB(CURDATE(), INTERVAL 1252 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-058';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-058');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 950.00, 0.00, 950.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 7.12, 950.00, 957.12, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 957.12, 2007.12, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 2007.12, 2957.12, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 2957.12, 4007.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 4007.12, 5057.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 37.93, 5057.12, 5095.05, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 5095.05, 6145.05, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 6145.05, 7095.05, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 7095.05, 8045.05, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 8045.05, 8995.05, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 67.46, 8995.05, 9062.51, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 9062.51, 10012.51, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 10012.51, 10962.51, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 10962.51, 12012.51, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-059', 11961.01, 0.0300, DATE_SUB(CURDATE(), INTERVAL 697 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-059';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-059');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 950.00, 0.00, 950.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'interes', 7.12, 950.00, 957.12, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 365 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 957.12, 2007.12, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 2007.12, 2957.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 2957.12, 4007.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 4007.12, 4957.12, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'interes', 37.18, 4957.12, 4994.30, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 4994.30, 5944.30, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 5944.30, 6894.30, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 183 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 6894.30, 7844.30, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 153 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 7844.30, 8894.30, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'interes', 66.71, 8894.30, 8961.01, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 122 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 950.00, 8961.01, 9911.01, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 91 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1000.00, 9911.01, 10911.01, 'Aportación mensual', 'transferencia', CONCAT(DATE_SUB(CURDATE(), INTERVAL 61 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1050.00, 10911.01, 11961.01, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY), ' 10:00:00'));
INSERT INTO cuentas_ahorro (socio_id, numero_cuenta, saldo, tasa_interes, fecha_apertura, estatus) SELECT id, 'DEMO-AHO-060', 5817.25, 0.0300, DATE_SUB(CURDATE(), INTERVAL 676 DAY), 'activa' FROM socios WHERE numero_socio = 'DEMO-060';
SET @cta := (SELECT id FROM cuentas_ahorro WHERE numero_cuenta = 'DEMO-AHO-060');
INSERT INTO movimientos_ahorro (cuenta_id, tipo, monto, saldo_anterior, saldo_nuevo, concepto, origen, fecha) VALUES
  (@cta, 'aportacion', 1200.00, 0.00, 1200.00, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 334 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1100.00, 1200.00, 2300.00, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'interes', 17.25, 2300.00, 2317.25, 'Interés trimestral', 'sistema', CONCAT(DATE_SUB(CURDATE(), INTERVAL 303 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 2317.25, 3467.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 275 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1200.00, 3467.25, 4667.25, 'Aportación mensual', 'nomina', CONCAT(DATE_SUB(CURDATE(), INTERVAL 244 DAY), ' 10:00:00')),
  (@cta, 'aportacion', 1150.00, 4667.25, 5817.25, 'Aportación mensual', 'ventanilla', CONCAT(DATE_SUB(CURDATE(), INTERVAL 214 DAY), ' 10:00:00'));

-- Créditos, amortización y pagos
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0001', id, 1, 57000.00, 57000.00, 0.1800, 18, 3636.93, DATE_SUB(CURDATE(), INTERVAL 192 DAY), DATE_SUB(CURDATE(), INTERVAL 188 DAY), DATE_SUB(CURDATE(), INTERVAL 183 DAY), DATE_SUB(CURDATE(), INTERVAL 153 DAY), 42666.76, 5, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-001';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0001');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 2781.93, 855.00, 3636.93, 54218.07, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 3636.93, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 2823.66, 813.27, 3636.93, 51394.41, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 3636.93, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 2866.01, 770.92, 3636.93, 48528.40, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 3636.93, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 2909.00, 727.93, 3636.93, 45619.40, DATE_SUB(CURDATE(), INTERVAL 59 DAY), 3636.93, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 2952.64, 684.29, 3636.93, 42666.76, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 3636.93, 'pagado'),
  (@cr, 6, CURDATE(), 2996.93, 640.00, 3636.93, 39669.83, NULL, NULL, 'pendiente'),
  (@cr, 7, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 3041.88, 595.05, 3636.93, 36627.95, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 3087.51, 549.42, 3636.93, 33540.44, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 3133.82, 503.11, 3636.93, 30406.62, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 3180.83, 456.10, 3636.93, 27225.79, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 3228.54, 408.39, 3636.93, 23997.25, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 3276.97, 359.96, 3636.93, 20720.28, NULL, NULL, 'pendiente'),
  (@cr, 13, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 3326.13, 310.80, 3636.93, 17394.15, NULL, NULL, 'pendiente'),
  (@cr, 14, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 3376.02, 260.91, 3636.93, 14018.13, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 3426.66, 210.27, 3636.93, 10591.47, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 304 DAY), 3478.06, 158.87, 3636.93, 7113.41, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 335 DAY), 3530.23, 106.70, 3636.93, 3583.18, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 365 DAY), 3583.18, 53.75, 3636.93, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0002', id, 2, 18000.00, 18000.00, 0.2400, 12, 1702.07, DATE_SUB(CURDATE(), INTERVAL 192 DAY), DATE_SUB(CURDATE(), INTERVAL 188 DAY), DATE_SUB(CURDATE(), INTERVAL 183 DAY), DATE_SUB(CURDATE(), INTERVAL 153 DAY), 11015.79, 5, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-008';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0002');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 1342.07, 360.00, 1702.07, 16657.93, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 1702.07, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 1368.91, 333.16, 1702.07, 15289.02, DATE_SUB(CURDATE(), INTERVAL 117 DAY), 1702.07, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 1396.29, 305.78, 1702.07, 13892.73, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 1702.07, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 1424.22, 277.85, 1702.07, 12468.51, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 1702.07, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 1452.70, 249.37, 1702.07, 11015.81, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 1702.07, 'pagado'),
  (@cr, 6, CURDATE(), 1481.75, 220.32, 1702.07, 9534.06, NULL, NULL, 'pendiente'),
  (@cr, 7, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 1511.39, 190.68, 1702.07, 8022.67, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 1541.62, 160.45, 1702.07, 6481.05, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 1572.45, 129.62, 1702.07, 4908.60, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 1603.90, 98.17, 1702.07, 3304.70, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 1635.98, 66.09, 1702.07, 1668.72, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 1668.70, 33.37, 1702.07, 0.02, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0003', id, 3, 85000.00, 85000.00, 0.1200, 18, 5183.47, DATE_SUB(CURDATE(), INTERVAL 374 DAY), DATE_SUB(CURDATE(), INTERVAL 370 DAY), DATE_SUB(CURDATE(), INTERVAL 365 DAY), DATE_SUB(CURDATE(), INTERVAL 334 DAY), 34875.38, 11, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-015';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0003');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 4333.47, 850.00, 5183.47, 80666.53, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 5183.47, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 4376.80, 806.67, 5183.47, 76289.73, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 5183.47, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 4420.57, 762.90, 5183.47, 71869.16, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 5183.47, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 4464.78, 718.69, 5183.47, 67404.38, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 5183.47, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 4509.43, 674.04, 5183.47, 62894.95, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 5183.47, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 4554.52, 628.95, 5183.47, 58340.43, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 5183.47, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 4600.07, 583.40, 5183.47, 53740.36, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 5183.47, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 4646.07, 537.40, 5183.47, 49094.29, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 5183.47, 'pagado'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 4692.53, 490.94, 5183.47, 44401.76, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 5183.47, 'pagado'),
  (@cr, 10, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 4739.45, 444.02, 5183.47, 39662.31, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 5183.47, 'pagado'),
  (@cr, 11, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 4786.85, 396.62, 5183.47, 34875.46, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 5183.47, 'pagado'),
  (@cr, 12, CURDATE(), 4834.72, 348.75, 5183.47, 30040.74, NULL, NULL, 'pendiente'),
  (@cr, 13, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 4883.06, 300.41, 5183.47, 25157.68, NULL, NULL, 'pendiente'),
  (@cr, 14, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 4931.89, 251.58, 5183.47, 20225.79, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 4981.21, 202.26, 5183.47, 15244.58, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 5031.02, 152.45, 5183.47, 10213.56, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 5081.33, 102.14, 5183.47, 5132.23, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 5132.15, 51.32, 5183.47, 0.08, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0004', id, 4, 83000.00, 83000.00, 0.1500, 18, 5177.94, DATE_SUB(CURDATE(), INTERVAL 131 DAY), DATE_SUB(CURDATE(), INTERVAL 127 DAY), DATE_SUB(CURDATE(), INTERVAL 122 DAY), DATE_SUB(CURDATE(), INTERVAL 91 DAY), 78859.56, 1, 2, 61, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-022';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0004');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 4140.44, 1037.50, 5177.94, 78859.56, DATE_SUB(CURDATE(), INTERVAL 88 DAY), 5177.94, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 4192.20, 985.74, 5177.94, 74667.36, NULL, NULL, 'vencido'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 4244.60, 933.34, 5177.94, 70422.76, NULL, NULL, 'vencido'),
  (@cr, 4, CURDATE(), 4297.66, 880.28, 5177.94, 66125.10, NULL, NULL, 'pendiente'),
  (@cr, 5, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 4351.38, 826.56, 5177.94, 61773.72, NULL, NULL, 'pendiente'),
  (@cr, 6, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 4405.77, 772.17, 5177.94, 57367.95, NULL, NULL, 'pendiente'),
  (@cr, 7, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 4460.84, 717.10, 5177.94, 52907.11, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 4516.60, 661.34, 5177.94, 48390.51, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 4573.06, 604.88, 5177.94, 43817.45, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 4630.22, 547.72, 5177.94, 39187.23, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 4688.10, 489.84, 5177.94, 34499.13, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 4746.70, 431.24, 5177.94, 29752.43, NULL, NULL, 'pendiente'),
  (@cr, 13, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 4806.03, 371.91, 5177.94, 24946.40, NULL, NULL, 'pendiente'),
  (@cr, 14, DATE_ADD(CURDATE(), INTERVAL 304 DAY), 4866.11, 311.83, 5177.94, 20080.29, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 335 DAY), 4926.94, 251.00, 5177.94, 15153.35, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 365 DAY), 4988.52, 189.42, 5177.94, 10164.83, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 396 DAY), 5050.88, 127.06, 5177.94, 5113.95, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 427 DAY), 5113.95, 63.92, 5177.87, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0005', id, 5, 75000.00, 75000.00, 0.1000, 12, 6593.69, DATE_SUB(CURDATE(), INTERVAL 162 DAY), DATE_SUB(CURDATE(), INTERVAL 158 DAY), DATE_SUB(CURDATE(), INTERVAL 153 DAY), DATE_SUB(CURDATE(), INTERVAL 122 DAY), 69031.29, 1, 3, 91, 'vencida', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-029';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0005');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 5968.69, 625.00, 6593.69, 69031.31, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 6593.69, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 6018.43, 575.26, 6593.69, 63012.88, NULL, NULL, 'vencido'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 6068.58, 525.11, 6593.69, 56944.30, NULL, NULL, 'vencido'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 6119.15, 474.54, 6593.69, 50825.15, NULL, NULL, 'vencido'),
  (@cr, 5, CURDATE(), 6170.15, 423.54, 6593.69, 44655.00, NULL, NULL, 'pendiente'),
  (@cr, 6, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 6221.57, 372.12, 6593.69, 38433.43, NULL, NULL, 'pendiente'),
  (@cr, 7, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 6273.41, 320.28, 6593.69, 32160.02, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 6325.69, 268.00, 6593.69, 25834.33, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 6378.40, 215.29, 6593.69, 19455.93, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 6431.56, 162.13, 6593.69, 13024.37, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 6485.15, 108.54, 6593.69, 6539.22, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 6539.20, 54.49, 6593.69, 0.02, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0006', id, 7, 70000.00, 70000.00, 0.1600, 12, 6351.16, DATE_SUB(CURDATE(), INTERVAL 100 DAY), DATE_SUB(CURDATE(), INTERVAL 96 DAY), DATE_SUB(CURDATE(), INTERVAL 91 DAY), DATE_SUB(CURDATE(), INTERVAL 61 DAY), 59092.11, 2, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-036';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0006');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 5417.83, 933.33, 6351.16, 64582.17, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 6351.16, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 5490.06, 861.10, 6351.16, 59092.11, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 6351.16, 'pagado'),
  (@cr, 3, CURDATE(), 5563.27, 787.89, 6351.16, 53528.84, NULL, NULL, 'pendiente'),
  (@cr, 4, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 5637.44, 713.72, 6351.16, 47891.40, NULL, NULL, 'pendiente'),
  (@cr, 5, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 5712.61, 638.55, 6351.16, 42178.79, NULL, NULL, 'pendiente'),
  (@cr, 6, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 5788.78, 562.38, 6351.16, 36390.01, NULL, NULL, 'pendiente'),
  (@cr, 7, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 5865.96, 485.20, 6351.16, 30524.05, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 5944.17, 406.99, 6351.16, 24579.88, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 6023.43, 327.73, 6351.16, 18556.45, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 6103.74, 247.42, 6351.16, 12452.71, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 6185.12, 166.04, 6351.16, 6267.59, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 6267.59, 83.57, 6351.16, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0007', id, 1, 89000.00, 89000.00, 0.1800, 12, 8159.52, DATE_SUB(CURDATE(), INTERVAL 404 DAY), DATE_SUB(CURDATE(), INTERVAL 400 DAY), DATE_SUB(CURDATE(), INTERVAL 395 DAY), DATE_SUB(CURDATE(), INTERVAL 365 DAY), 0.00, 12, 0, 0, 'vigente', 'liquidado', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-043';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0007');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 365 DAY), 6824.52, 1335.00, 8159.52, 82175.48, DATE_SUB(CURDATE(), INTERVAL 359 DAY), 8159.52, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 6926.89, 1232.63, 8159.52, 75248.59, DATE_SUB(CURDATE(), INTERVAL 322 DAY), 8159.52, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 7030.79, 1128.73, 8159.52, 68217.80, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 8159.52, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 7136.25, 1023.27, 8159.52, 61081.55, DATE_SUB(CURDATE(), INTERVAL 269 DAY), 8159.52, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 7243.30, 916.22, 8159.52, 53838.25, DATE_SUB(CURDATE(), INTERVAL 238 DAY), 8159.52, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 7351.95, 807.57, 8159.52, 46486.30, DATE_SUB(CURDATE(), INTERVAL 186 DAY), 8159.52, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 7462.23, 697.29, 8159.52, 39024.07, DATE_SUB(CURDATE(), INTERVAL 171 DAY), 8159.52, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 7574.16, 585.36, 8159.52, 31449.91, DATE_SUB(CURDATE(), INTERVAL 141 DAY), 8159.52, 'pagado'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 7687.77, 471.75, 8159.52, 23762.14, DATE_SUB(CURDATE(), INTERVAL 110 DAY), 8159.52, 'pagado'),
  (@cr, 10, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 7803.09, 356.43, 8159.52, 15959.05, DATE_SUB(CURDATE(), INTERVAL 79 DAY), 8159.52, 'pagado'),
  (@cr, 11, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 7920.13, 239.39, 8159.52, 8038.92, DATE_SUB(CURDATE(), INTERVAL 49 DAY), 8159.52, 'pagado'),
  (@cr, 12, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 8038.92, 120.58, 8159.50, 0.00, DATE_SUB(CURDATE(), INTERVAL 24 DAY), 8159.50, 'pagado');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0008', id, 2, 63000.00, 63000.00, 0.2400, 12, 5957.25, DATE_SUB(CURDATE(), INTERVAL 465 DAY), DATE_SUB(CURDATE(), INTERVAL 461 DAY), DATE_SUB(CURDATE(), INTERVAL 456 DAY), DATE_SUB(CURDATE(), INTERVAL 426 DAY), 0.00, 12, 0, 0, 'vigente', 'liquidado', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-050';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0008');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 426 DAY), 4697.25, 1260.00, 5957.25, 58302.75, DATE_SUB(CURDATE(), INTERVAL 406 DAY), 5957.25, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 395 DAY), 4791.19, 1166.06, 5957.25, 53511.56, DATE_SUB(CURDATE(), INTERVAL 367 DAY), 5957.25, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 365 DAY), 4887.02, 1070.23, 5957.25, 48624.54, DATE_SUB(CURDATE(), INTERVAL 359 DAY), 5957.25, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 4984.76, 972.49, 5957.25, 43639.78, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 5957.25, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 5084.45, 872.80, 5957.25, 38555.33, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 5957.25, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 5186.14, 771.11, 5957.25, 33369.19, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 5957.25, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 5289.87, 667.38, 5957.25, 28079.32, DATE_SUB(CURDATE(), INTERVAL 238 DAY), 5957.25, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 5395.66, 561.59, 5957.25, 22683.66, DATE_SUB(CURDATE(), INTERVAL 186 DAY), 5957.25, 'pagado'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 5503.58, 453.67, 5957.25, 17180.08, DATE_SUB(CURDATE(), INTERVAL 177 DAY), 5957.25, 'pagado'),
  (@cr, 10, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 5613.65, 343.60, 5957.25, 11566.43, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 5957.25, 'pagado'),
  (@cr, 11, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 5725.92, 231.33, 5957.25, 5840.51, DATE_SUB(CURDATE(), INTERVAL 94 DAY), 5957.25, 'pagado'),
  (@cr, 12, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 5840.44, 116.81, 5957.25, 0.07, DATE_SUB(CURDATE(), INTERVAL 79 DAY), 5957.25, 'pagado');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0009', id, 3, 89000.00, 89000.00, 0.1200, 12, 7907.54, DATE_SUB(CURDATE(), INTERVAL 312 DAY), DATE_SUB(CURDATE(), INTERVAL 308 DAY), DATE_SUB(CURDATE(), INTERVAL 303 DAY), DATE_SUB(CURDATE(), INTERVAL 275 DAY), 23255.96, 9, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-057';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0009');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 7017.54, 890.00, 7907.54, 81982.46, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 7907.54, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 7087.72, 819.82, 7907.54, 74894.74, DATE_SUB(CURDATE(), INTERVAL 242 DAY), 7907.54, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 7158.59, 748.95, 7907.54, 67736.15, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 7907.54, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 7230.18, 677.36, 7907.54, 60505.97, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 7907.54, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 7302.48, 605.06, 7907.54, 53203.49, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 7907.54, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 7375.51, 532.03, 7907.54, 45827.98, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 7907.54, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 7449.26, 458.28, 7907.54, 38378.72, DATE_SUB(CURDATE(), INTERVAL 89 DAY), 7907.54, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 7523.75, 383.79, 7907.54, 30854.97, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 7907.54, 'pagado'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 7598.99, 308.55, 7907.54, 23255.98, DATE_SUB(CURDATE(), INTERVAL 25 DAY), 7907.54, 'pagado'),
  (@cr, 10, CURDATE(), 7674.98, 232.56, 7907.54, 15581.00, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 7751.73, 155.81, 7907.54, 7829.27, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 7829.25, 78.29, 7907.54, 0.02, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0010', id, 4, 34000.00, 34000.00, 0.1500, 6, 5917.15, DATE_SUB(CURDATE(), INTERVAL 435 DAY), DATE_SUB(CURDATE(), INTERVAL 431 DAY), DATE_SUB(CURDATE(), INTERVAL 426 DAY), DATE_SUB(CURDATE(), INTERVAL 395 DAY), 0.00, 6, 0, 0, 'vigente', 'liquidado', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-004';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0010');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 395 DAY), 5492.15, 425.00, 5917.15, 28507.85, DATE_SUB(CURDATE(), INTERVAL 375 DAY), 5917.15, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 365 DAY), 5560.80, 356.35, 5917.15, 22947.05, DATE_SUB(CURDATE(), INTERVAL 359 DAY), 5917.15, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 5630.31, 286.84, 5917.15, 17316.74, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 5917.15, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 5700.69, 216.46, 5917.15, 11616.05, DATE_SUB(CURDATE(), INTERVAL 283 DAY), 5917.15, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 5771.95, 145.20, 5917.15, 5844.10, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 5917.15, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 5844.10, 73.05, 5917.15, 0.00, DATE_SUB(CURDATE(), INTERVAL 224 DAY), 5917.15, 'pagado');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0011', id, 5, 67000.00, 67000.00, 0.1000, 12, 5890.36, DATE_SUB(CURDATE(), INTERVAL 312 DAY), DATE_SUB(CURDATE(), INTERVAL 308 DAY), DATE_SUB(CURDATE(), INTERVAL 303 DAY), DATE_SUB(CURDATE(), INTERVAL 275 DAY), 17380.60, 9, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-011';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0011');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 5332.03, 558.33, 5890.36, 61667.97, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 5890.36, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 5376.46, 513.90, 5890.36, 56291.51, DATE_SUB(CURDATE(), INTERVAL 238 DAY), 5890.36, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 5421.26, 469.10, 5890.36, 50870.25, DATE_SUB(CURDATE(), INTERVAL 202 DAY), 5890.36, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 5466.44, 423.92, 5890.36, 45403.81, DATE_SUB(CURDATE(), INTERVAL 163 DAY), 5890.36, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 5511.99, 378.37, 5890.36, 39891.82, DATE_SUB(CURDATE(), INTERVAL 141 DAY), 5890.36, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 5557.93, 332.43, 5890.36, 34333.89, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 5890.36, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 5604.24, 286.12, 5890.36, 28729.65, DATE_SUB(CURDATE(), INTERVAL 63 DAY), 5890.36, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 5650.95, 239.41, 5890.36, 23078.70, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 5890.36, 'pagado'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 5698.04, 192.32, 5890.36, 17380.66, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 5890.36, 'pagado'),
  (@cr, 10, CURDATE(), 5745.52, 144.84, 5890.36, 11635.14, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 5793.40, 96.96, 5890.36, 5841.74, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 5841.68, 48.68, 5890.36, 0.06, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0012', id, 7, 44000.00, 44000.00, 0.1600, 12, 3992.16, DATE_SUB(CURDATE(), INTERVAL 192 DAY), DATE_SUB(CURDATE(), INTERVAL 188 DAY), DATE_SUB(CURDATE(), INTERVAL 183 DAY), DATE_SUB(CURDATE(), INTERVAL 153 DAY), 26512.38, 5, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-018';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0012');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 3405.49, 586.67, 3992.16, 40594.51, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 3992.16, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 3450.90, 541.26, 3992.16, 37143.61, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 3992.16, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 3496.91, 495.25, 3992.16, 33646.70, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 3992.16, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 3543.54, 448.62, 3992.16, 30103.16, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 3992.16, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 3590.78, 401.38, 3992.16, 26512.38, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 3992.16, 'pagado'),
  (@cr, 6, CURDATE(), 3638.66, 353.50, 3992.16, 22873.72, NULL, NULL, 'pendiente'),
  (@cr, 7, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 3687.18, 304.98, 3992.16, 19186.54, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 3736.34, 255.82, 3992.16, 15450.20, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 3786.16, 206.00, 3992.16, 11664.04, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 3836.64, 155.52, 3992.16, 7827.40, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 3887.79, 104.37, 3992.16, 3939.61, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 3939.61, 52.53, 3992.14, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0013', id, 1, 87000.00, 87000.00, 0.1800, 12, 7976.16, DATE_SUB(CURDATE(), INTERVAL 374 DAY), DATE_SUB(CURDATE(), INTERVAL 370 DAY), DATE_SUB(CURDATE(), INTERVAL 365 DAY), DATE_SUB(CURDATE(), INTERVAL 334 DAY), 7858.27, 11, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-025';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0013');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 6671.16, 1305.00, 7976.16, 80328.84, DATE_SUB(CURDATE(), INTERVAL 314 DAY), 7976.16, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 6771.23, 1204.93, 7976.16, 73557.61, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 7976.16, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 6872.80, 1103.36, 7976.16, 66684.81, DATE_SUB(CURDATE(), INTERVAL 269 DAY), 7976.16, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 6975.89, 1000.27, 7976.16, 59708.92, DATE_SUB(CURDATE(), INTERVAL 238 DAY), 7976.16, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 7080.53, 895.63, 7976.16, 52628.39, DATE_SUB(CURDATE(), INTERVAL 186 DAY), 7976.16, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 7186.73, 789.43, 7976.16, 45441.66, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 7976.16, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 7294.54, 681.62, 7976.16, 38147.12, DATE_SUB(CURDATE(), INTERVAL 141 DAY), 7976.16, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 7403.95, 572.21, 7976.16, 30743.17, DATE_SUB(CURDATE(), INTERVAL 102 DAY), 7976.16, 'pagado'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 7515.01, 461.15, 7976.16, 23228.16, DATE_SUB(CURDATE(), INTERVAL 85 DAY), 7976.16, 'pagado'),
  (@cr, 10, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 7627.74, 348.42, 7976.16, 15600.42, DATE_SUB(CURDATE(), INTERVAL 41 DAY), 7976.16, 'pagado'),
  (@cr, 11, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 7742.15, 234.01, 7976.16, 7858.27, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 7976.16, 'pagado'),
  (@cr, 12, CURDATE(), 7858.27, 117.87, 7976.14, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0014', id, 2, 87000.00, 87000.00, 0.2400, 24, 4599.79, DATE_SUB(CURDATE(), INTERVAL 465 DAY), DATE_SUB(CURDATE(), INTERVAL 461 DAY), DATE_SUB(CURDATE(), INTERVAL 456 DAY), DATE_SUB(CURDATE(), INTERVAL 426 DAY), 59103.80, 9, 5, 153, 'vencida', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-032';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0014');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 426 DAY), 2859.79, 1740.00, 4599.79, 84140.21, DATE_SUB(CURDATE(), INTERVAL 423 DAY), 4599.79, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 395 DAY), 2916.99, 1682.80, 4599.79, 81223.22, DATE_SUB(CURDATE(), INTERVAL 386 DAY), 4599.79, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 365 DAY), 2975.33, 1624.46, 4599.79, 78247.89, DATE_SUB(CURDATE(), INTERVAL 356 DAY), 4599.79, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 3034.83, 1564.96, 4599.79, 75213.06, DATE_SUB(CURDATE(), INTERVAL 331 DAY), 4599.79, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 3095.53, 1504.26, 4599.79, 72117.53, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 4599.79, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 3157.44, 1442.35, 4599.79, 68960.09, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 4599.79, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 3220.59, 1379.20, 4599.79, 65739.50, DATE_SUB(CURDATE(), INTERVAL 241 DAY), 4599.79, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 3285.00, 1314.79, 4599.79, 62454.50, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 4599.79, 'pagado'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 3350.70, 1249.09, 4599.79, 59103.80, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 4599.79, 'pagado'),
  (@cr, 10, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 3417.71, 1182.08, 4599.79, 55686.09, NULL, NULL, 'vencido'),
  (@cr, 11, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 3486.07, 1113.72, 4599.79, 52200.02, NULL, NULL, 'vencido'),
  (@cr, 12, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 3555.79, 1044.00, 4599.79, 48644.23, NULL, NULL, 'vencido'),
  (@cr, 13, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 3626.91, 972.88, 4599.79, 45017.32, NULL, NULL, 'vencido'),
  (@cr, 14, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 3699.44, 900.35, 4599.79, 41317.88, NULL, NULL, 'vencido'),
  (@cr, 15, CURDATE(), 3773.43, 826.36, 4599.79, 37544.45, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 3848.90, 750.89, 4599.79, 33695.55, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 3925.88, 673.91, 4599.79, 29769.67, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 4004.40, 595.39, 4599.79, 25765.27, NULL, NULL, 'pendiente'),
  (@cr, 19, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 4084.48, 515.31, 4599.79, 21680.79, NULL, NULL, 'pendiente'),
  (@cr, 20, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 4166.17, 433.62, 4599.79, 17514.62, NULL, NULL, 'pendiente'),
  (@cr, 21, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 4249.50, 350.29, 4599.79, 13265.12, NULL, NULL, 'pendiente'),
  (@cr, 22, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 4334.49, 265.30, 4599.79, 8930.63, NULL, NULL, 'pendiente'),
  (@cr, 23, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 4421.18, 178.61, 4599.79, 4509.45, NULL, NULL, 'pendiente'),
  (@cr, 24, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 4509.45, 90.19, 4599.64, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0015', id, 3, 35000.00, 35000.00, 0.1200, 12, 3109.71, DATE_SUB(CURDATE(), INTERVAL 374 DAY), DATE_SUB(CURDATE(), INTERVAL 370 DAY), DATE_SUB(CURDATE(), INTERVAL 365 DAY), DATE_SUB(CURDATE(), INTERVAL 334 DAY), 3078.89, 11, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-039';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0015');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 2759.71, 350.00, 3109.71, 32240.29, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 3109.71, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 2787.31, 322.40, 3109.71, 29452.98, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 3109.71, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 2815.18, 294.53, 3109.71, 26637.80, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 3109.71, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 2843.33, 266.38, 3109.71, 23794.47, DATE_SUB(CURDATE(), INTERVAL 239 DAY), 3109.71, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 2871.77, 237.94, 3109.71, 20922.70, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 3109.71, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 2900.48, 209.23, 3109.71, 18022.22, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 3109.71, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 2929.49, 180.22, 3109.71, 15092.73, DATE_SUB(CURDATE(), INTERVAL 151 DAY), 3109.71, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 2958.78, 150.93, 3109.71, 12133.95, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 3109.71, 'pagado'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 2988.37, 121.34, 3109.71, 9145.58, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 3109.71, 'pagado'),
  (@cr, 10, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 3018.25, 91.46, 3109.71, 6127.33, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 3109.71, 'pagado'),
  (@cr, 11, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 3048.44, 61.27, 3109.71, 3078.89, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 3109.71, 'pagado'),
  (@cr, 12, CURDATE(), 3078.89, 30.79, 3109.68, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0016', id, 4, 50000.00, 50000.00, 0.1500, 6, 8701.69, DATE_SUB(CURDATE(), INTERVAL 343 DAY), DATE_SUB(CURDATE(), INTERVAL 339 DAY), DATE_SUB(CURDATE(), INTERVAL 334 DAY), DATE_SUB(CURDATE(), INTERVAL 303 DAY), 0.00, 6, 0, 0, 'vigente', 'liquidado', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-046';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0016');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 8076.69, 625.00, 8701.69, 41923.31, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 8701.69, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 8177.65, 524.04, 8701.69, 33745.66, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 8701.69, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 8279.87, 421.82, 8701.69, 25465.79, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 8701.69, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 8383.37, 318.32, 8701.69, 17082.42, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 8701.69, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 8488.16, 213.53, 8701.69, 8594.26, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 8701.69, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 8594.26, 107.43, 8701.69, 0.00, DATE_SUB(CURDATE(), INTERVAL 151 DAY), 8701.69, 'pagado');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0017', id, 5, 49000.00, 49000.00, 0.1000, 12, 4307.88, DATE_SUB(CURDATE(), INTERVAL 131 DAY), DATE_SUB(CURDATE(), INTERVAL 127 DAY), DATE_SUB(CURDATE(), INTERVAL 122 DAY), DATE_SUB(CURDATE(), INTERVAL 91 DAY), 37203.60, 3, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-053';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0017');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 3899.55, 408.33, 4307.88, 45100.45, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 4307.88, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 3932.04, 375.84, 4307.88, 41168.41, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 4307.88, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 3964.81, 343.07, 4307.88, 37203.60, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 4307.88, 'pagado'),
  (@cr, 4, CURDATE(), 3997.85, 310.03, 4307.88, 33205.75, NULL, NULL, 'pendiente'),
  (@cr, 5, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 4031.17, 276.71, 4307.88, 29174.58, NULL, NULL, 'pendiente'),
  (@cr, 6, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 4064.76, 243.12, 4307.88, 25109.82, NULL, NULL, 'pendiente'),
  (@cr, 7, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 4098.63, 209.25, 4307.88, 21011.19, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 4132.79, 175.09, 4307.88, 16878.40, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 4167.23, 140.65, 4307.88, 12711.17, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 4201.95, 105.93, 4307.88, 8509.22, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 4236.97, 70.91, 4307.88, 4272.25, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 4272.25, 35.60, 4307.85, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0018', id, 7, 61000.00, 61000.00, 0.1600, 24, 2986.75, DATE_SUB(CURDATE(), INTERVAL 404 DAY), DATE_SUB(CURDATE(), INTERVAL 400 DAY), DATE_SUB(CURDATE(), INTERVAL 395 DAY), DATE_SUB(CURDATE(), INTERVAL 365 DAY), 32918.76, 12, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-060';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0018');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 365 DAY), 2173.42, 813.33, 2986.75, 58826.58, DATE_SUB(CURDATE(), INTERVAL 365 DAY), 2986.75, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 2202.40, 784.35, 2986.75, 56624.18, DATE_SUB(CURDATE(), INTERVAL 328 DAY), 2986.75, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 2231.76, 754.99, 2986.75, 54392.42, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 2986.75, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 2261.52, 725.23, 2986.75, 52130.90, DATE_SUB(CURDATE(), INTERVAL 269 DAY), 2986.75, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 2291.67, 695.08, 2986.75, 49839.23, DATE_SUB(CURDATE(), INTERVAL 224 DAY), 2986.75, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 2322.23, 664.52, 2986.75, 47517.00, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 2986.75, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 2353.19, 633.56, 2986.75, 45163.81, DATE_SUB(CURDATE(), INTERVAL 171 DAY), 2986.75, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 2384.57, 602.18, 2986.75, 42779.24, DATE_SUB(CURDATE(), INTERVAL 147 DAY), 2986.75, 'pagado'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 2416.36, 570.39, 2986.75, 40362.88, DATE_SUB(CURDATE(), INTERVAL 110 DAY), 2986.75, 'pagado'),
  (@cr, 10, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 2448.58, 538.17, 2986.75, 37914.30, DATE_SUB(CURDATE(), INTERVAL 85 DAY), 2986.75, 'pagado'),
  (@cr, 11, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 2481.23, 505.52, 2986.75, 35433.07, DATE_SUB(CURDATE(), INTERVAL 49 DAY), 2986.75, 'pagado'),
  (@cr, 12, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 2514.31, 472.44, 2986.75, 32918.76, DATE_SUB(CURDATE(), INTERVAL 10 DAY), 2986.75, 'pagado'),
  (@cr, 13, CURDATE(), 2547.83, 438.92, 2986.75, 30370.93, NULL, NULL, 'pendiente'),
  (@cr, 14, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 2581.80, 404.95, 2986.75, 27789.13, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 2616.23, 370.52, 2986.75, 25172.90, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 2651.11, 335.64, 2986.75, 22521.79, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 2686.46, 300.29, 2986.75, 19835.33, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 2722.28, 264.47, 2986.75, 17113.05, NULL, NULL, 'pendiente'),
  (@cr, 19, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 2758.58, 228.17, 2986.75, 14354.47, NULL, NULL, 'pendiente'),
  (@cr, 20, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 2795.36, 191.39, 2986.75, 11559.11, NULL, NULL, 'pendiente'),
  (@cr, 21, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 2832.63, 154.12, 2986.75, 8726.48, NULL, NULL, 'pendiente'),
  (@cr, 22, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 2870.40, 116.35, 2986.75, 5856.08, NULL, NULL, 'pendiente'),
  (@cr, 23, DATE_ADD(CURDATE(), INTERVAL 304 DAY), 2908.67, 78.08, 2986.75, 2947.41, NULL, NULL, 'pendiente'),
  (@cr, 24, DATE_ADD(CURDATE(), INTERVAL 335 DAY), 2947.41, 39.30, 2986.71, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0019', id, 1, 34000.00, 34000.00, 0.1800, 12, 3117.12, DATE_SUB(CURDATE(), INTERVAL 162 DAY), DATE_SUB(CURDATE(), INTERVAL 158 DAY), DATE_SUB(CURDATE(), INTERVAL 153 DAY), DATE_SUB(CURDATE(), INTERVAL 122 DAY), 23334.52, 4, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-007';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0019');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 2607.12, 510.00, 3117.12, 31392.88, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 3117.12, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 2646.23, 470.89, 3117.12, 28746.65, DATE_SUB(CURDATE(), INTERVAL 89 DAY), 3117.12, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 2685.92, 431.20, 3117.12, 26060.73, DATE_SUB(CURDATE(), INTERVAL 59 DAY), 3117.12, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 2726.21, 390.91, 3117.12, 23334.52, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 3117.12, 'pagado'),
  (@cr, 5, CURDATE(), 2767.10, 350.02, 3117.12, 20567.42, NULL, NULL, 'pendiente'),
  (@cr, 6, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 2808.61, 308.51, 3117.12, 17758.81, NULL, NULL, 'pendiente'),
  (@cr, 7, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 2850.74, 266.38, 3117.12, 14908.07, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 2893.50, 223.62, 3117.12, 12014.57, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 2936.90, 180.22, 3117.12, 9077.67, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 2980.95, 136.17, 3117.12, 6096.72, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 3025.67, 91.45, 3117.12, 3071.05, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 3071.05, 46.07, 3117.12, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0020', id, 2, 70000.00, 70000.00, 0.2400, 6, 12496.81, DATE_SUB(CURDATE(), INTERVAL 192 DAY), DATE_SUB(CURDATE(), INTERVAL 188 DAY), DATE_SUB(CURDATE(), INTERVAL 183 DAY), DATE_SUB(CURDATE(), INTERVAL 153 DAY), 12251.76, 5, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-014';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0020');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 11096.81, 1400.00, 12496.81, 58903.19, DATE_SUB(CURDATE(), INTERVAL 141 DAY), 12496.81, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 11318.75, 1178.06, 12496.81, 47584.44, DATE_SUB(CURDATE(), INTERVAL 116 DAY), 12496.81, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 11545.12, 951.69, 12496.81, 36039.32, DATE_SUB(CURDATE(), INTERVAL 63 DAY), 12496.81, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 11776.02, 720.79, 12496.81, 24263.30, DATE_SUB(CURDATE(), INTERVAL 49 DAY), 12496.81, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 12011.54, 485.27, 12496.81, 12251.76, DATE_SUB(CURDATE(), INTERVAL 18 DAY), 12496.81, 'pagado'),
  (@cr, 6, CURDATE(), 12251.76, 245.04, 12496.80, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0021', id, 3, 17000.00, 17000.00, 0.1200, 24, 800.25, DATE_SUB(CURDATE(), INTERVAL 312 DAY), DATE_SUB(CURDATE(), INTERVAL 308 DAY), DATE_SUB(CURDATE(), INTERVAL 303 DAY), DATE_SUB(CURDATE(), INTERVAL 275 DAY), 11095.49, 9, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-021';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0021');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 630.25, 170.00, 800.25, 16369.75, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 800.25, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 636.55, 163.70, 800.25, 15733.20, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 800.25, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 642.92, 157.33, 800.25, 15090.28, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 800.25, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 649.35, 150.90, 800.25, 14440.93, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 800.25, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 655.84, 144.41, 800.25, 13785.09, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 800.25, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 662.40, 137.85, 800.25, 13122.69, DATE_SUB(CURDATE(), INTERVAL 120 DAY), 800.25, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 669.02, 131.23, 800.25, 12453.67, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 800.25, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 675.71, 124.54, 800.25, 11777.96, DATE_SUB(CURDATE(), INTERVAL 56 DAY), 800.25, 'pagado'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 682.47, 117.78, 800.25, 11095.49, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 800.25, 'pagado'),
  (@cr, 10, CURDATE(), 689.30, 110.95, 800.25, 10406.19, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 696.19, 104.06, 800.25, 9710.00, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 703.15, 97.10, 800.25, 9006.85, NULL, NULL, 'pendiente'),
  (@cr, 13, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 710.18, 90.07, 800.25, 8296.67, NULL, NULL, 'pendiente'),
  (@cr, 14, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 717.28, 82.97, 800.25, 7579.39, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 724.46, 75.79, 800.25, 6854.93, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 731.70, 68.55, 800.25, 6123.23, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 739.02, 61.23, 800.25, 5384.21, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 746.41, 53.84, 800.25, 4637.80, NULL, NULL, 'pendiente'),
  (@cr, 19, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 753.87, 46.38, 800.25, 3883.93, NULL, NULL, 'pendiente'),
  (@cr, 20, DATE_ADD(CURDATE(), INTERVAL 304 DAY), 761.41, 38.84, 800.25, 3122.52, NULL, NULL, 'pendiente'),
  (@cr, 21, DATE_ADD(CURDATE(), INTERVAL 335 DAY), 769.02, 31.23, 800.25, 2353.50, NULL, NULL, 'pendiente'),
  (@cr, 22, DATE_ADD(CURDATE(), INTERVAL 365 DAY), 776.71, 23.54, 800.25, 1576.79, NULL, NULL, 'pendiente'),
  (@cr, 23, DATE_ADD(CURDATE(), INTERVAL 396 DAY), 784.48, 15.77, 800.25, 792.31, NULL, NULL, 'pendiente'),
  (@cr, 24, DATE_ADD(CURDATE(), INTERVAL 427 DAY), 792.31, 7.92, 800.23, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0022', id, 4, 86000.00, 86000.00, 0.1500, 18, 5365.09, DATE_SUB(CURDATE(), INTERVAL 374 DAY), DATE_SUB(CURDATE(), INTERVAL 370 DAY), DATE_SUB(CURDATE(), INTERVAL 365 DAY), DATE_SUB(CURDATE(), INTERVAL 334 DAY), 35746.12, 11, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-028';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0022');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 4290.09, 1075.00, 5365.09, 81709.91, DATE_SUB(CURDATE(), INTERVAL 306 DAY), 5365.09, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 4343.72, 1021.37, 5365.09, 77366.19, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 5365.09, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 4398.01, 967.08, 5365.09, 72968.18, DATE_SUB(CURDATE(), INTERVAL 269 DAY), 5365.09, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 4452.99, 912.10, 5365.09, 68515.19, DATE_SUB(CURDATE(), INTERVAL 224 DAY), 5365.09, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 4508.65, 856.44, 5365.09, 64006.54, DATE_SUB(CURDATE(), INTERVAL 194 DAY), 5365.09, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 4565.01, 800.08, 5365.09, 59441.53, DATE_SUB(CURDATE(), INTERVAL 163 DAY), 5365.09, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 4622.07, 743.02, 5365.09, 54819.46, DATE_SUB(CURDATE(), INTERVAL 125 DAY), 5365.09, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 4679.85, 685.24, 5365.09, 50139.61, DATE_SUB(CURDATE(), INTERVAL 102 DAY), 5365.09, 'pagado'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 4738.34, 626.75, 5365.09, 45401.27, DATE_SUB(CURDATE(), INTERVAL 63 DAY), 5365.09, 'pagado'),
  (@cr, 10, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 4797.57, 567.52, 5365.09, 40603.70, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 5365.09, 'pagado'),
  (@cr, 11, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 4857.54, 507.55, 5365.09, 35746.16, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 5365.09, 'pagado'),
  (@cr, 12, CURDATE(), 4918.26, 446.83, 5365.09, 30827.90, NULL, NULL, 'pendiente'),
  (@cr, 13, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 4979.74, 385.35, 5365.09, 25848.16, NULL, NULL, 'pendiente'),
  (@cr, 14, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 5041.99, 323.10, 5365.09, 20806.17, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 5105.01, 260.08, 5365.09, 15701.16, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 5168.83, 196.26, 5365.09, 10532.33, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 5233.44, 131.65, 5365.09, 5298.89, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 5298.85, 66.24, 5365.09, 0.04, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0023', id, 5, 52000.00, 52000.00, 0.1000, 18, 3122.97, DATE_SUB(CURDATE(), INTERVAL 253 DAY), DATE_SUB(CURDATE(), INTERVAL 249 DAY), DATE_SUB(CURDATE(), INTERVAL 244 DAY), DATE_SUB(CURDATE(), INTERVAL 214 DAY), 32695.26, 7, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-035';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0023');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 2689.64, 433.33, 3122.97, 49310.36, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 3122.97, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 2712.05, 410.92, 3122.97, 46598.31, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 3122.97, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 2734.65, 388.32, 3122.97, 43863.66, DATE_SUB(CURDATE(), INTERVAL 148 DAY), 3122.97, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 2757.44, 365.53, 3122.97, 41106.22, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 3122.97, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 2780.42, 342.55, 3122.97, 38325.80, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 3122.97, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 2803.59, 319.38, 3122.97, 35522.21, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 3122.97, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 2826.95, 296.02, 3122.97, 32695.26, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 3122.97, 'pagado'),
  (@cr, 8, CURDATE(), 2850.51, 272.46, 3122.97, 29844.75, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 2874.26, 248.71, 3122.97, 26970.49, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 2898.22, 224.75, 3122.97, 24072.27, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 2922.37, 200.60, 3122.97, 21149.90, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 2946.72, 176.25, 3122.97, 18203.18, NULL, NULL, 'pendiente'),
  (@cr, 13, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 2971.28, 151.69, 3122.97, 15231.90, NULL, NULL, 'pendiente'),
  (@cr, 14, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 2996.04, 126.93, 3122.97, 12235.86, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 3021.00, 101.97, 3122.97, 9214.86, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 3046.18, 76.79, 3122.97, 6168.68, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 3071.56, 51.41, 3122.97, 3097.12, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 304 DAY), 3097.12, 25.81, 3122.93, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0024', id, 7, 9000.00, 9000.00, 0.1600, 12, 816.58, DATE_SUB(CURDATE(), INTERVAL 131 DAY), DATE_SUB(CURDATE(), INTERVAL 127 DAY), DATE_SUB(CURDATE(), INTERVAL 122 DAY), DATE_SUB(CURDATE(), INTERVAL 91 DAY), 6882.27, 3, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-042';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0024');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 696.58, 120.00, 816.58, 8303.42, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 816.58, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 705.87, 110.71, 816.58, 7597.55, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 816.58, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 715.28, 101.30, 816.58, 6882.27, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 816.58, 'pagado'),
  (@cr, 4, CURDATE(), 724.82, 91.76, 816.58, 6157.45, NULL, NULL, 'pendiente'),
  (@cr, 5, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 734.48, 82.10, 816.58, 5422.97, NULL, NULL, 'pendiente'),
  (@cr, 6, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 744.27, 72.31, 816.58, 4678.70, NULL, NULL, 'pendiente'),
  (@cr, 7, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 754.20, 62.38, 816.58, 3924.50, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 764.25, 52.33, 816.58, 3160.25, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 774.44, 42.14, 816.58, 2385.81, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 784.77, 31.81, 816.58, 1601.04, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 795.23, 21.35, 816.58, 805.81, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 805.81, 10.74, 816.55, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0025', id, 1, 78000.00, 78000.00, 0.1800, 12, 7151.04, DATE_SUB(CURDATE(), INTERVAL 70 DAY), DATE_SUB(CURDATE(), INTERVAL 66 DAY), DATE_SUB(CURDATE(), INTERVAL 61 DAY), DATE_SUB(CURDATE(), INTERVAL 30 DAY), 72018.96, 1, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-049';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0025');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 5981.04, 1170.00, 7151.04, 72018.96, DATE_SUB(CURDATE(), INTERVAL 10 DAY), 7151.04, 'pagado'),
  (@cr, 2, CURDATE(), 6070.76, 1080.28, 7151.04, 65948.20, NULL, NULL, 'pendiente'),
  (@cr, 3, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 6161.82, 989.22, 7151.04, 59786.38, NULL, NULL, 'pendiente'),
  (@cr, 4, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 6254.24, 896.80, 7151.04, 53532.14, NULL, NULL, 'pendiente'),
  (@cr, 5, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 6348.06, 802.98, 7151.04, 47184.08, NULL, NULL, 'pendiente'),
  (@cr, 6, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 6443.28, 707.76, 7151.04, 40740.80, NULL, NULL, 'pendiente'),
  (@cr, 7, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 6539.93, 611.11, 7151.04, 34200.87, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 6638.03, 513.01, 7151.04, 27562.84, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 6737.60, 413.44, 7151.04, 20825.24, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 6838.66, 312.38, 7151.04, 13986.58, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 6941.24, 209.80, 7151.04, 7045.34, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 304 DAY), 7045.34, 105.68, 7151.02, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0026', id, 2, 86000.00, 86000.00, 0.2400, 18, 5736.38, DATE_SUB(CURDATE(), INTERVAL 435 DAY), DATE_SUB(CURDATE(), INTERVAL 431 DAY), DATE_SUB(CURDATE(), INTERVAL 426 DAY), DATE_SUB(CURDATE(), INTERVAL 395 DAY), 27038.20, 13, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-056';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0026');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 395 DAY), 4016.38, 1720.00, 5736.38, 81983.62, DATE_SUB(CURDATE(), INTERVAL 383 DAY), 5736.38, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 365 DAY), 4096.71, 1639.67, 5736.38, 77886.91, DATE_SUB(CURDATE(), INTERVAL 345 DAY), 5736.38, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 4178.64, 1557.74, 5736.38, 73708.27, DATE_SUB(CURDATE(), INTERVAL 328 DAY), 5736.38, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 4262.21, 1474.17, 5736.38, 69446.06, DATE_SUB(CURDATE(), INTERVAL 291 DAY), 5736.38, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 4347.46, 1388.92, 5736.38, 65098.60, DATE_SUB(CURDATE(), INTERVAL 263 DAY), 5736.38, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 4434.41, 1301.97, 5736.38, 60664.19, DATE_SUB(CURDATE(), INTERVAL 232 DAY), 5736.38, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 4523.10, 1213.28, 5736.38, 56141.09, DATE_SUB(CURDATE(), INTERVAL 202 DAY), 5736.38, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 4613.56, 1122.82, 5736.38, 51527.53, DATE_SUB(CURDATE(), INTERVAL 171 DAY), 5736.38, 'pagado'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 4705.83, 1030.55, 5736.38, 46821.70, DATE_SUB(CURDATE(), INTERVAL 133 DAY), 5736.38, 'pagado'),
  (@cr, 10, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 4799.95, 936.43, 5736.38, 42021.75, DATE_SUB(CURDATE(), INTERVAL 110 DAY), 5736.38, 'pagado'),
  (@cr, 11, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 4895.94, 840.44, 5736.38, 37125.81, DATE_SUB(CURDATE(), INTERVAL 79 DAY), 5736.38, 'pagado'),
  (@cr, 12, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 4993.86, 742.52, 5736.38, 32131.95, DATE_SUB(CURDATE(), INTERVAL 33 DAY), 5736.38, 'pagado'),
  (@cr, 13, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 5093.74, 642.64, 5736.38, 27038.21, DATE_SUB(CURDATE(), INTERVAL 18 DAY), 5736.38, 'pagado'),
  (@cr, 14, CURDATE(), 5195.62, 540.76, 5736.38, 21842.59, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 5299.53, 436.85, 5736.38, 16543.06, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 5405.52, 330.86, 5736.38, 11137.54, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 5513.63, 222.75, 5736.38, 5623.91, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 5623.90, 112.48, 5736.38, 0.01, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0027', id, 3, 70000.00, 70000.00, 0.1200, 12, 6219.42, DATE_SUB(CURDATE(), INTERVAL 223 DAY), DATE_SUB(CURDATE(), INTERVAL 219 DAY), DATE_SUB(CURDATE(), INTERVAL 214 DAY), DATE_SUB(CURDATE(), INTERVAL 183 DAY), 36044.45, 6, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-003';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0027');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 5519.42, 700.00, 6219.42, 64480.58, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 6219.42, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 5574.61, 644.81, 6219.42, 58905.97, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 6219.42, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 5630.36, 589.06, 6219.42, 53275.61, DATE_SUB(CURDATE(), INTERVAL 117 DAY), 6219.42, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 5686.66, 532.76, 6219.42, 47588.95, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 6219.42, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 5743.53, 475.89, 6219.42, 41845.42, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 6219.42, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 5800.97, 418.45, 6219.42, 36044.45, DATE_SUB(CURDATE(), INTERVAL 28 DAY), 6219.42, 'pagado'),
  (@cr, 7, CURDATE(), 5858.98, 360.44, 6219.42, 30185.47, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 5917.57, 301.85, 6219.42, 24267.90, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 5976.74, 242.68, 6219.42, 18291.16, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 6036.51, 182.91, 6219.42, 12254.65, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 6096.87, 122.55, 6219.42, 6157.78, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 6157.78, 61.58, 6219.36, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0028', id, 4, 70000.00, 70000.00, 0.1500, 18, 4366.94, DATE_SUB(CURDATE(), INTERVAL 70 DAY), DATE_SUB(CURDATE(), INTERVAL 66 DAY), DATE_SUB(CURDATE(), INTERVAL 61 DAY), DATE_SUB(CURDATE(), INTERVAL 30 DAY), 66508.06, 1, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-010';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0028');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 3491.94, 875.00, 4366.94, 66508.06, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 4366.94, 'pagado'),
  (@cr, 2, CURDATE(), 3535.59, 831.35, 4366.94, 62972.47, NULL, NULL, 'pendiente'),
  (@cr, 3, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 3579.78, 787.16, 4366.94, 59392.69, NULL, NULL, 'pendiente'),
  (@cr, 4, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 3624.53, 742.41, 4366.94, 55768.16, NULL, NULL, 'pendiente'),
  (@cr, 5, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 3669.84, 697.10, 4366.94, 52098.32, NULL, NULL, 'pendiente'),
  (@cr, 6, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 3715.71, 651.23, 4366.94, 48382.61, NULL, NULL, 'pendiente'),
  (@cr, 7, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 3762.16, 604.78, 4366.94, 44620.45, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 3809.18, 557.76, 4366.94, 40811.27, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 3856.80, 510.14, 4366.94, 36954.47, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 3905.01, 461.93, 4366.94, 33049.46, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 3953.82, 413.12, 4366.94, 29095.64, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 304 DAY), 4003.24, 363.70, 4366.94, 25092.40, NULL, NULL, 'pendiente'),
  (@cr, 13, DATE_ADD(CURDATE(), INTERVAL 335 DAY), 4053.29, 313.65, 4366.94, 21039.11, NULL, NULL, 'pendiente'),
  (@cr, 14, DATE_ADD(CURDATE(), INTERVAL 365 DAY), 4103.95, 262.99, 4366.94, 16935.16, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 396 DAY), 4155.25, 211.69, 4366.94, 12779.91, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 427 DAY), 4207.19, 159.75, 4366.94, 8572.72, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 456 DAY), 4259.78, 107.16, 4366.94, 4312.94, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 487 DAY), 4312.94, 53.91, 4366.85, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0029', id, 5, 51000.00, 51000.00, 0.1000, 24, 2353.39, DATE_SUB(CURDATE(), INTERVAL 162 DAY), DATE_SUB(CURDATE(), INTERVAL 158 DAY), DATE_SUB(CURDATE(), INTERVAL 153 DAY), DATE_SUB(CURDATE(), INTERVAL 122 DAY), 43189.45, 4, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-017';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0029');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 1928.39, 425.00, 2353.39, 49071.61, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 2353.39, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 1944.46, 408.93, 2353.39, 47127.15, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 2353.39, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 1960.66, 392.73, 2353.39, 45166.49, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 2353.39, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 1977.00, 376.39, 2353.39, 43189.49, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 2353.39, 'pagado'),
  (@cr, 5, CURDATE(), 1993.48, 359.91, 2353.39, 41196.01, NULL, NULL, 'pendiente'),
  (@cr, 6, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 2010.09, 343.30, 2353.39, 39185.92, NULL, NULL, 'pendiente'),
  (@cr, 7, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 2026.84, 326.55, 2353.39, 37159.08, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 2043.73, 309.66, 2353.39, 35115.35, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 2060.76, 292.63, 2353.39, 33054.59, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 2077.94, 275.45, 2353.39, 30976.65, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 2095.25, 258.14, 2353.39, 28881.40, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 2112.71, 240.68, 2353.39, 26768.69, NULL, NULL, 'pendiente'),
  (@cr, 13, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 2130.32, 223.07, 2353.39, 24638.37, NULL, NULL, 'pendiente'),
  (@cr, 14, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 2148.07, 205.32, 2353.39, 22490.30, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 304 DAY), 2165.97, 187.42, 2353.39, 20324.33, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 335 DAY), 2184.02, 169.37, 2353.39, 18140.31, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 365 DAY), 2202.22, 151.17, 2353.39, 15938.09, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 396 DAY), 2220.57, 132.82, 2353.39, 13717.52, NULL, NULL, 'pendiente'),
  (@cr, 19, DATE_ADD(CURDATE(), INTERVAL 427 DAY), 2239.08, 114.31, 2353.39, 11478.44, NULL, NULL, 'pendiente'),
  (@cr, 20, DATE_ADD(CURDATE(), INTERVAL 456 DAY), 2257.74, 95.65, 2353.39, 9220.70, NULL, NULL, 'pendiente'),
  (@cr, 21, DATE_ADD(CURDATE(), INTERVAL 487 DAY), 2276.55, 76.84, 2353.39, 6944.15, NULL, NULL, 'pendiente'),
  (@cr, 22, DATE_ADD(CURDATE(), INTERVAL 517 DAY), 2295.52, 57.87, 2353.39, 4648.63, NULL, NULL, 'pendiente'),
  (@cr, 23, DATE_ADD(CURDATE(), INTERVAL 548 DAY), 2314.65, 38.74, 2353.39, 2333.98, NULL, NULL, 'pendiente'),
  (@cr, 24, DATE_ADD(CURDATE(), INTERVAL 578 DAY), 2333.94, 19.45, 2353.39, 0.04, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0030', id, 7, 70000.00, 70000.00, 0.1600, 6, 12217.12, DATE_SUB(CURDATE(), INTERVAL 284 DAY), DATE_SUB(CURDATE(), INTERVAL 280 DAY), DATE_SUB(CURDATE(), INTERVAL 275 DAY), DATE_SUB(CURDATE(), INTERVAL 244 DAY), 0.00, 6, 0, 0, 'vigente', 'liquidado', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-024';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0030');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 11283.79, 933.33, 12217.12, 58716.21, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 12217.12, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 11434.24, 782.88, 12217.12, 47281.97, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 12217.12, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 11586.69, 630.43, 12217.12, 35695.28, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 12217.12, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 11741.18, 475.94, 12217.12, 23954.10, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 12217.12, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 11897.73, 319.39, 12217.12, 12056.37, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 12217.12, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 12056.37, 160.75, 12217.12, 0.00, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 12217.12, 'pagado');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0031', id, 1, 19000.00, 19000.00, 0.1800, 24, 948.56, DATE_SUB(CURDATE(), INTERVAL 284 DAY), DATE_SUB(CURDATE(), INTERVAL 280 DAY), DATE_SUB(CURDATE(), INTERVAL 275 DAY), DATE_SUB(CURDATE(), INTERVAL 244 DAY), 13404.30, 8, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-031';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0031');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 663.56, 285.00, 948.56, 18336.44, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 948.56, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 673.51, 275.05, 948.56, 17662.93, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 948.56, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 683.62, 264.94, 948.56, 16979.31, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 948.56, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 693.87, 254.69, 948.56, 16285.44, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 948.56, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 704.28, 244.28, 948.56, 15581.16, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 948.56, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 714.84, 233.72, 948.56, 14866.32, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 948.56, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 725.57, 222.99, 948.56, 14140.75, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 948.56, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 736.45, 212.11, 948.56, 13404.30, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 948.56, 'pagado'),
  (@cr, 9, CURDATE(), 747.50, 201.06, 948.56, 12656.80, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 758.71, 189.85, 948.56, 11898.09, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 770.09, 178.47, 948.56, 11128.00, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 781.64, 166.92, 948.56, 10346.36, NULL, NULL, 'pendiente'),
  (@cr, 13, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 793.36, 155.20, 948.56, 9553.00, NULL, NULL, 'pendiente'),
  (@cr, 14, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 805.27, 143.29, 948.56, 8747.73, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 817.34, 131.22, 948.56, 7930.39, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 829.60, 118.96, 948.56, 7100.79, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 842.05, 106.51, 948.56, 6258.74, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 854.68, 93.88, 948.56, 5404.06, NULL, NULL, 'pendiente'),
  (@cr, 19, DATE_ADD(CURDATE(), INTERVAL 304 DAY), 867.50, 81.06, 948.56, 4536.56, NULL, NULL, 'pendiente'),
  (@cr, 20, DATE_ADD(CURDATE(), INTERVAL 335 DAY), 880.51, 68.05, 948.56, 3656.05, NULL, NULL, 'pendiente'),
  (@cr, 21, DATE_ADD(CURDATE(), INTERVAL 365 DAY), 893.72, 54.84, 948.56, 2762.33, NULL, NULL, 'pendiente'),
  (@cr, 22, DATE_ADD(CURDATE(), INTERVAL 396 DAY), 907.13, 41.43, 948.56, 1855.20, NULL, NULL, 'pendiente'),
  (@cr, 23, DATE_ADD(CURDATE(), INTERVAL 427 DAY), 920.73, 27.83, 948.56, 934.47, NULL, NULL, 'pendiente'),
  (@cr, 24, DATE_ADD(CURDATE(), INTERVAL 456 DAY), 934.47, 14.02, 948.49, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0032', id, 2, 51000.00, 51000.00, 0.2400, 24, 2696.43, DATE_SUB(CURDATE(), INTERVAL 404 DAY), DATE_SUB(CURDATE(), INTERVAL 400 DAY), DATE_SUB(CURDATE(), INTERVAL 395 DAY), DATE_SUB(CURDATE(), INTERVAL 365 DAY), 28515.58, 12, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-038';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0032');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 365 DAY), 1676.43, 1020.00, 2696.43, 49323.57, DATE_SUB(CURDATE(), INTERVAL 365 DAY), 2696.43, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 1709.96, 986.47, 2696.43, 47613.61, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 2696.43, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 1744.16, 952.27, 2696.43, 45869.45, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 2696.43, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 1779.04, 917.39, 2696.43, 44090.41, DATE_SUB(CURDATE(), INTERVAL 273 DAY), 2696.43, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 1814.62, 881.81, 2696.43, 42275.79, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 2696.43, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 1850.91, 845.52, 2696.43, 40424.88, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 2696.43, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 1887.93, 808.50, 2696.43, 38536.95, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 2696.43, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 1925.69, 770.74, 2696.43, 36611.26, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 2696.43, 'pagado'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 1964.20, 732.23, 2696.43, 34647.06, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 2696.43, 'pagado'),
  (@cr, 10, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 2003.49, 692.94, 2696.43, 32643.57, DATE_SUB(CURDATE(), INTERVAL 86 DAY), 2696.43, 'pagado'),
  (@cr, 11, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 2043.56, 652.87, 2696.43, 30600.01, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 2696.43, 'pagado'),
  (@cr, 12, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 2084.43, 612.00, 2696.43, 28515.58, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 2696.43, 'pagado'),
  (@cr, 13, CURDATE(), 2126.12, 570.31, 2696.43, 26389.46, NULL, NULL, 'pendiente'),
  (@cr, 14, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 2168.64, 527.79, 2696.43, 24220.82, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 2212.01, 484.42, 2696.43, 22008.81, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 2256.25, 440.18, 2696.43, 19752.56, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 2301.38, 395.05, 2696.43, 17451.18, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 2347.41, 349.02, 2696.43, 15103.77, NULL, NULL, 'pendiente'),
  (@cr, 19, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 2394.35, 302.08, 2696.43, 12709.42, NULL, NULL, 'pendiente'),
  (@cr, 20, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 2442.24, 254.19, 2696.43, 10267.18, NULL, NULL, 'pendiente'),
  (@cr, 21, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 2491.09, 205.34, 2696.43, 7776.09, NULL, NULL, 'pendiente'),
  (@cr, 22, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 2540.91, 155.52, 2696.43, 5235.18, NULL, NULL, 'pendiente'),
  (@cr, 23, DATE_ADD(CURDATE(), INTERVAL 304 DAY), 2591.73, 104.70, 2696.43, 2643.45, NULL, NULL, 'pendiente'),
  (@cr, 24, DATE_ADD(CURDATE(), INTERVAL 335 DAY), 2643.45, 52.87, 2696.32, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0033', id, 3, 43000.00, 43000.00, 0.1200, 18, 2622.23, DATE_SUB(CURDATE(), INTERVAL 223 DAY), DATE_SUB(CURDATE(), INTERVAL 219 DAY), DATE_SUB(CURDATE(), INTERVAL 214 DAY), DATE_SUB(CURDATE(), INTERVAL 183 DAY), 29513.37, 6, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-045';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0033');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 2192.23, 430.00, 2622.23, 40807.77, DATE_SUB(CURDATE(), INTERVAL 155 DAY), 2622.23, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 2214.15, 408.08, 2622.23, 38593.62, DATE_SUB(CURDATE(), INTERVAL 147 DAY), 2622.23, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 2236.29, 385.94, 2622.23, 36357.33, DATE_SUB(CURDATE(), INTERVAL 116 DAY), 2622.23, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 2258.66, 363.57, 2622.23, 34098.67, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 2622.23, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 2281.24, 340.99, 2622.23, 31817.43, DATE_SUB(CURDATE(), INTERVAL 55 DAY), 2622.23, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 2304.06, 318.17, 2622.23, 29513.37, DATE_SUB(CURDATE(), INTERVAL 24 DAY), 2622.23, 'pagado'),
  (@cr, 7, CURDATE(), 2327.10, 295.13, 2622.23, 27186.27, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 2350.37, 271.86, 2622.23, 24835.90, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 2373.87, 248.36, 2622.23, 22462.03, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 2397.61, 224.62, 2622.23, 20064.42, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 2421.59, 200.64, 2622.23, 17642.83, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 2445.80, 176.43, 2622.23, 15197.03, NULL, NULL, 'pendiente'),
  (@cr, 13, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 2470.26, 151.97, 2622.23, 12726.77, NULL, NULL, 'pendiente'),
  (@cr, 14, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 2494.96, 127.27, 2622.23, 10231.81, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 2519.91, 102.32, 2622.23, 7711.90, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 2545.11, 77.12, 2622.23, 5166.79, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 304 DAY), 2570.56, 51.67, 2622.23, 2596.23, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 335 DAY), 2596.23, 25.96, 2622.19, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0034', id, 4, 65000.00, 65000.00, 0.1500, 24, 3151.63, DATE_SUB(CURDATE(), INTERVAL 162 DAY), DATE_SUB(CURDATE(), INTERVAL 158 DAY), DATE_SUB(CURDATE(), INTERVAL 153 DAY), DATE_SUB(CURDATE(), INTERVAL 122 DAY), 55466.54, 4, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-052';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0034');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 2339.13, 812.50, 3151.63, 62660.87, DATE_SUB(CURDATE(), INTERVAL 110 DAY), 3151.63, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 2368.37, 783.26, 3151.63, 60292.50, DATE_SUB(CURDATE(), INTERVAL 71 DAY), 3151.63, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 2397.97, 753.66, 3151.63, 57894.53, DATE_SUB(CURDATE(), INTERVAL 41 DAY), 3151.63, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 2427.95, 723.68, 3151.63, 55466.58, DATE_SUB(CURDATE(), INTERVAL 24 DAY), 3151.63, 'pagado'),
  (@cr, 5, CURDATE(), 2458.30, 693.33, 3151.63, 53008.28, NULL, NULL, 'pendiente'),
  (@cr, 6, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 2489.03, 662.60, 3151.63, 50519.25, NULL, NULL, 'pendiente'),
  (@cr, 7, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 2520.14, 631.49, 3151.63, 47999.11, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 2551.64, 599.99, 3151.63, 45447.47, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 2583.54, 568.09, 3151.63, 42863.93, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 2615.83, 535.80, 3151.63, 40248.10, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 2648.53, 503.10, 3151.63, 37599.57, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 2681.64, 469.99, 3151.63, 34917.93, NULL, NULL, 'pendiente'),
  (@cr, 13, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 2715.16, 436.47, 3151.63, 32202.77, NULL, NULL, 'pendiente'),
  (@cr, 14, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 2749.10, 402.53, 3151.63, 29453.67, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 304 DAY), 2783.46, 368.17, 3151.63, 26670.21, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 335 DAY), 2818.25, 333.38, 3151.63, 23851.96, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 365 DAY), 2853.48, 298.15, 3151.63, 20998.48, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 396 DAY), 2889.15, 262.48, 3151.63, 18109.33, NULL, NULL, 'pendiente'),
  (@cr, 19, DATE_ADD(CURDATE(), INTERVAL 427 DAY), 2925.26, 226.37, 3151.63, 15184.07, NULL, NULL, 'pendiente'),
  (@cr, 20, DATE_ADD(CURDATE(), INTERVAL 456 DAY), 2961.83, 189.80, 3151.63, 12222.24, NULL, NULL, 'pendiente'),
  (@cr, 21, DATE_ADD(CURDATE(), INTERVAL 487 DAY), 2998.85, 152.78, 3151.63, 9223.39, NULL, NULL, 'pendiente'),
  (@cr, 22, DATE_ADD(CURDATE(), INTERVAL 517 DAY), 3036.34, 115.29, 3151.63, 6187.05, NULL, NULL, 'pendiente'),
  (@cr, 23, DATE_ADD(CURDATE(), INTERVAL 548 DAY), 3074.29, 77.34, 3151.63, 3112.76, NULL, NULL, 'pendiente'),
  (@cr, 24, DATE_ADD(CURDATE(), INTERVAL 578 DAY), 3112.72, 38.91, 3151.63, 0.04, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0035', id, 5, 47000.00, 47000.00, 0.1000, 6, 8063.39, DATE_SUB(CURDATE(), INTERVAL 284 DAY), DATE_SUB(CURDATE(), INTERVAL 280 DAY), DATE_SUB(CURDATE(), INTERVAL 275 DAY), DATE_SUB(CURDATE(), INTERVAL 244 DAY), 0.00, 6, 0, 0, 'vigente', 'liquidado', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-059';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0035');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 7671.72, 391.67, 8063.39, 39328.28, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 8063.39, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 7735.65, 327.74, 8063.39, 31592.63, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 8063.39, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 7800.12, 263.27, 8063.39, 23792.51, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 8063.39, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 7865.12, 198.27, 8063.39, 15927.39, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 8063.39, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 7930.66, 132.73, 8063.39, 7996.73, DATE_SUB(CURDATE(), INTERVAL 117 DAY), 8063.39, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 7996.73, 66.64, 8063.37, 0.00, DATE_SUB(CURDATE(), INTERVAL 89 DAY), 8063.37, 'pagado');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0036', id, 7, 70000.00, 70000.00, 0.1600, 24, 3427.42, DATE_SUB(CURDATE(), INTERVAL 284 DAY), DATE_SUB(CURDATE(), INTERVAL 280 DAY), DATE_SUB(CURDATE(), INTERVAL 275 DAY), DATE_SUB(CURDATE(), INTERVAL 244 DAY), 49090.93, 8, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-006';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0036');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 2494.09, 933.33, 3427.42, 67505.91, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 3427.42, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 2527.34, 900.08, 3427.42, 64978.57, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 3427.42, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 2561.04, 866.38, 3427.42, 62417.53, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 3427.42, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 2595.19, 832.23, 3427.42, 59822.34, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 3427.42, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 2629.79, 797.63, 3427.42, 57192.55, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 3427.42, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 2664.85, 762.57, 3427.42, 54527.70, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 3427.42, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 2700.38, 727.04, 3427.42, 51827.32, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 3427.42, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 2736.39, 691.03, 3427.42, 49090.93, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 3427.42, 'pagado'),
  (@cr, 9, CURDATE(), 2772.87, 654.55, 3427.42, 46318.06, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 2809.85, 617.57, 3427.42, 43508.21, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 2847.31, 580.11, 3427.42, 40660.90, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 2885.27, 542.15, 3427.42, 37775.63, NULL, NULL, 'pendiente'),
  (@cr, 13, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 2923.74, 503.68, 3427.42, 34851.89, NULL, NULL, 'pendiente'),
  (@cr, 14, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 2962.73, 464.69, 3427.42, 31889.16, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 3002.23, 425.19, 3427.42, 28886.93, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 3042.26, 385.16, 3427.42, 25844.67, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 3082.82, 344.60, 3427.42, 22761.85, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 3123.93, 303.49, 3427.42, 19637.92, NULL, NULL, 'pendiente'),
  (@cr, 19, DATE_ADD(CURDATE(), INTERVAL 304 DAY), 3165.58, 261.84, 3427.42, 16472.34, NULL, NULL, 'pendiente'),
  (@cr, 20, DATE_ADD(CURDATE(), INTERVAL 335 DAY), 3207.79, 219.63, 3427.42, 13264.55, NULL, NULL, 'pendiente'),
  (@cr, 21, DATE_ADD(CURDATE(), INTERVAL 365 DAY), 3250.56, 176.86, 3427.42, 10013.99, NULL, NULL, 'pendiente'),
  (@cr, 22, DATE_ADD(CURDATE(), INTERVAL 396 DAY), 3293.90, 133.52, 3427.42, 6720.09, NULL, NULL, 'pendiente'),
  (@cr, 23, DATE_ADD(CURDATE(), INTERVAL 427 DAY), 3337.82, 89.60, 3427.42, 3382.27, NULL, NULL, 'pendiente'),
  (@cr, 24, DATE_ADD(CURDATE(), INTERVAL 456 DAY), 3382.27, 45.10, 3427.37, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0037', id, 1, 30000.00, 30000.00, 0.1800, 12, 2750.40, DATE_SUB(CURDATE(), INTERVAL 312 DAY), DATE_SUB(CURDATE(), INTERVAL 308 DAY), DATE_SUB(CURDATE(), INTERVAL 303 DAY), DATE_SUB(CURDATE(), INTERVAL 275 DAY), 8009.71, 9, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-013';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0037');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 2300.40, 450.00, 2750.40, 27699.60, DATE_SUB(CURDATE(), INTERVAL 270 DAY), 2750.40, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 2334.91, 415.49, 2750.40, 25364.69, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 2750.40, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 2369.93, 380.47, 2750.40, 22994.76, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 2750.40, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 2405.48, 344.92, 2750.40, 20589.28, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 2750.40, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 2441.56, 308.84, 2750.40, 18147.72, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 2750.40, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 2478.18, 272.22, 2750.40, 15669.54, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 2750.40, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 2515.36, 235.04, 2750.40, 13154.18, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 2750.40, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 2553.09, 197.31, 2750.40, 10601.09, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 2750.40, 'pagado'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 2591.38, 159.02, 2750.40, 8009.71, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 2750.40, 'pagado'),
  (@cr, 10, CURDATE(), 2630.25, 120.15, 2750.40, 5379.46, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 2669.71, 80.69, 2750.40, 2709.75, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 2709.75, 40.65, 2750.40, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0038', id, 2, 73000.00, 73000.00, 0.2400, 12, 6902.85, DATE_SUB(CURDATE(), INTERVAL 100 DAY), DATE_SUB(CURDATE(), INTERVAL 96 DAY), DATE_SUB(CURDATE(), INTERVAL 91 DAY), DATE_SUB(CURDATE(), INTERVAL 61 DAY), 62005.44, 2, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-020';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0038');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 5442.85, 1460.00, 6902.85, 67557.15, DATE_SUB(CURDATE(), INTERVAL 58 DAY), 6902.85, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 5551.71, 1351.14, 6902.85, 62005.44, DATE_SUB(CURDATE(), INTERVAL 27 DAY), 6902.85, 'pagado'),
  (@cr, 3, CURDATE(), 5662.74, 1240.11, 6902.85, 56342.70, NULL, NULL, 'pendiente'),
  (@cr, 4, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 5776.00, 1126.85, 6902.85, 50566.70, NULL, NULL, 'pendiente'),
  (@cr, 5, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 5891.52, 1011.33, 6902.85, 44675.18, NULL, NULL, 'pendiente'),
  (@cr, 6, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 6009.35, 893.50, 6902.85, 38665.83, NULL, NULL, 'pendiente'),
  (@cr, 7, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 6129.53, 773.32, 6902.85, 32536.30, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 6252.12, 650.73, 6902.85, 26284.18, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 6377.17, 525.68, 6902.85, 19907.01, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 6504.71, 398.14, 6902.85, 13402.30, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 6634.80, 268.05, 6902.85, 6767.50, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 6767.50, 135.35, 6902.85, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0039', id, 3, 17000.00, 17000.00, 0.1200, 12, 1510.43, DATE_SUB(CURDATE(), INTERVAL 435 DAY), DATE_SUB(CURDATE(), INTERVAL 431 DAY), DATE_SUB(CURDATE(), INTERVAL 426 DAY), DATE_SUB(CURDATE(), INTERVAL 395 DAY), 0.00, 12, 0, 0, 'vigente', 'liquidado', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-027';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0039');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 395 DAY), 1340.43, 170.00, 1510.43, 15659.57, DATE_SUB(CURDATE(), INTERVAL 367 DAY), 1510.43, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 365 DAY), 1353.83, 156.60, 1510.43, 14305.74, DATE_SUB(CURDATE(), INTERVAL 359 DAY), 1510.43, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 1367.37, 143.06, 1510.43, 12938.37, DATE_SUB(CURDATE(), INTERVAL 328 DAY), 1510.43, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 1381.05, 129.38, 1510.43, 11557.32, DATE_SUB(CURDATE(), INTERVAL 283 DAY), 1510.43, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 1394.86, 115.57, 1510.43, 10162.46, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 1510.43, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 1408.81, 101.62, 1510.43, 8753.65, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 1510.43, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 1422.89, 87.54, 1510.43, 7330.76, DATE_SUB(CURDATE(), INTERVAL 194 DAY), 1510.43, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 1437.12, 73.31, 1510.43, 5893.64, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 1510.43, 'pagado'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 1451.49, 58.94, 1510.43, 4442.15, DATE_SUB(CURDATE(), INTERVAL 133 DAY), 1510.43, 'pagado'),
  (@cr, 10, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 1466.01, 44.42, 1510.43, 2976.14, DATE_SUB(CURDATE(), INTERVAL 102 DAY), 1510.43, 'pagado'),
  (@cr, 11, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 1480.67, 29.76, 1510.43, 1495.47, DATE_SUB(CURDATE(), INTERVAL 79 DAY), 1510.43, 'pagado'),
  (@cr, 12, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 1495.47, 14.95, 1510.42, 0.00, DATE_SUB(CURDATE(), INTERVAL 55 DAY), 1510.42, 'pagado');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0040', id, 4, 18000.00, 18000.00, 0.1500, 6, 3132.61, DATE_SUB(CURDATE(), INTERVAL 465 DAY), DATE_SUB(CURDATE(), INTERVAL 461 DAY), DATE_SUB(CURDATE(), INTERVAL 456 DAY), DATE_SUB(CURDATE(), INTERVAL 426 DAY), 0.00, 6, 0, 0, 'vigente', 'liquidado', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-034';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0040');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 426 DAY), 2907.61, 225.00, 3132.61, 15092.39, DATE_SUB(CURDATE(), INTERVAL 406 DAY), 3132.61, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 395 DAY), 2943.96, 188.65, 3132.61, 12148.43, DATE_SUB(CURDATE(), INTERVAL 375 DAY), 3132.61, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 365 DAY), 2980.75, 151.86, 3132.61, 9167.68, DATE_SUB(CURDATE(), INTERVAL 359 DAY), 3132.61, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 3018.01, 114.60, 3132.61, 6149.67, DATE_SUB(CURDATE(), INTERVAL 306 DAY), 3132.61, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 3055.74, 76.87, 3132.61, 3093.93, DATE_SUB(CURDATE(), INTERVAL 291 DAY), 3132.61, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 3093.93, 38.67, 3132.60, 0.00, DATE_SUB(CURDATE(), INTERVAL 247 DAY), 3132.60, 'pagado');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0041', id, 5, 38000.00, 38000.00, 0.1000, 24, 1753.51, DATE_SUB(CURDATE(), INTERVAL 223 DAY), DATE_SUB(CURDATE(), INTERVAL 219 DAY), DATE_SUB(CURDATE(), INTERVAL 214 DAY), DATE_SUB(CURDATE(), INTERVAL 183 DAY), 29197.33, 6, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-041';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0041');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 1436.84, 316.67, 1753.51, 36563.16, DATE_SUB(CURDATE(), INTERVAL 174 DAY), 1753.51, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 1448.82, 304.69, 1753.51, 35114.34, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 1753.51, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 1460.89, 292.62, 1753.51, 33653.45, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 1753.51, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 1473.06, 280.45, 1753.51, 32180.39, DATE_SUB(CURDATE(), INTERVAL 88 DAY), 1753.51, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 1485.34, 268.17, 1753.51, 30695.05, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 1753.51, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 1497.72, 255.79, 1753.51, 29197.33, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 1753.51, 'pagado'),
  (@cr, 7, CURDATE(), 1510.20, 243.31, 1753.51, 27687.13, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 1522.78, 230.73, 1753.51, 26164.35, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 1535.47, 218.04, 1753.51, 24628.88, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 1548.27, 205.24, 1753.51, 23080.61, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 1561.17, 192.34, 1753.51, 21519.44, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 1574.18, 179.33, 1753.51, 19945.26, NULL, NULL, 'pendiente'),
  (@cr, 13, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 1587.30, 166.21, 1753.51, 18357.96, NULL, NULL, 'pendiente'),
  (@cr, 14, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 1600.53, 152.98, 1753.51, 16757.43, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 1613.86, 139.65, 1753.51, 15143.57, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 1627.31, 126.20, 1753.51, 13516.26, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 304 DAY), 1640.87, 112.64, 1753.51, 11875.39, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 335 DAY), 1654.55, 98.96, 1753.51, 10220.84, NULL, NULL, 'pendiente'),
  (@cr, 19, DATE_ADD(CURDATE(), INTERVAL 365 DAY), 1668.34, 85.17, 1753.51, 8552.50, NULL, NULL, 'pendiente'),
  (@cr, 20, DATE_ADD(CURDATE(), INTERVAL 396 DAY), 1682.24, 71.27, 1753.51, 6870.26, NULL, NULL, 'pendiente'),
  (@cr, 21, DATE_ADD(CURDATE(), INTERVAL 427 DAY), 1696.26, 57.25, 1753.51, 5174.00, NULL, NULL, 'pendiente'),
  (@cr, 22, DATE_ADD(CURDATE(), INTERVAL 456 DAY), 1710.39, 43.12, 1753.51, 3463.61, NULL, NULL, 'pendiente'),
  (@cr, 23, DATE_ADD(CURDATE(), INTERVAL 487 DAY), 1724.65, 28.86, 1753.51, 1738.96, NULL, NULL, 'pendiente'),
  (@cr, 24, DATE_ADD(CURDATE(), INTERVAL 517 DAY), 1738.96, 14.49, 1753.45, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0042', id, 7, 26000.00, 26000.00, 0.1600, 12, 2359.00, DATE_SUB(CURDATE(), INTERVAL 312 DAY), DATE_SUB(CURDATE(), INTERVAL 308 DAY), DATE_SUB(CURDATE(), INTERVAL 303 DAY), DATE_SUB(CURDATE(), INTERVAL 275 DAY), 11337.49, 7, 2, 61, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-048';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0042');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 2012.33, 346.67, 2359.00, 23987.67, DATE_SUB(CURDATE(), INTERVAL 272 DAY), 2359.00, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 2039.16, 319.84, 2359.00, 21948.51, DATE_SUB(CURDATE(), INTERVAL 235 DAY), 2359.00, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 2066.35, 292.65, 2359.00, 19882.16, DATE_SUB(CURDATE(), INTERVAL 205 DAY), 2359.00, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 2093.90, 265.10, 2359.00, 17788.26, DATE_SUB(CURDATE(), INTERVAL 180 DAY), 2359.00, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 2121.82, 237.18, 2359.00, 15666.44, DATE_SUB(CURDATE(), INTERVAL 150 DAY), 2359.00, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 2150.11, 208.89, 2359.00, 13516.33, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 2359.00, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 2178.78, 180.22, 2359.00, 11337.55, DATE_SUB(CURDATE(), INTERVAL 88 DAY), 2359.00, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 2207.83, 151.17, 2359.00, 9129.72, NULL, 1179.50, 'parcial'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 2237.27, 121.73, 2359.00, 6892.45, NULL, NULL, 'vencido'),
  (@cr, 10, CURDATE(), 2267.10, 91.90, 2359.00, 4625.35, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 2297.33, 61.67, 2359.00, 2328.02, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 2327.96, 31.04, 2359.00, 0.06, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0043', id, 1, 36000.00, 36000.00, 0.1800, 24, 1797.27, DATE_SUB(CURDATE(), INTERVAL 70 DAY), DATE_SUB(CURDATE(), INTERVAL 66 DAY), DATE_SUB(CURDATE(), INTERVAL 61 DAY), DATE_SUB(CURDATE(), INTERVAL 30 DAY), 34742.73, 1, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-055';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0043');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 1257.27, 540.00, 1797.27, 34742.73, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 1797.27, 'pagado'),
  (@cr, 2, CURDATE(), 1276.13, 521.14, 1797.27, 33466.60, NULL, NULL, 'pendiente'),
  (@cr, 3, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 1295.27, 502.00, 1797.27, 32171.33, NULL, NULL, 'pendiente'),
  (@cr, 4, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 1314.70, 482.57, 1797.27, 30856.63, NULL, NULL, 'pendiente'),
  (@cr, 5, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 1334.42, 462.85, 1797.27, 29522.21, NULL, NULL, 'pendiente'),
  (@cr, 6, DATE_ADD(CURDATE(), INTERVAL 121 DAY), 1354.44, 442.83, 1797.27, 28167.77, NULL, NULL, 'pendiente'),
  (@cr, 7, DATE_ADD(CURDATE(), INTERVAL 151 DAY), 1374.75, 422.52, 1797.27, 26793.02, NULL, NULL, 'pendiente'),
  (@cr, 8, DATE_ADD(CURDATE(), INTERVAL 182 DAY), 1395.37, 401.90, 1797.27, 25397.65, NULL, NULL, 'pendiente'),
  (@cr, 9, DATE_ADD(CURDATE(), INTERVAL 212 DAY), 1416.31, 380.96, 1797.27, 23981.34, NULL, NULL, 'pendiente'),
  (@cr, 10, DATE_ADD(CURDATE(), INTERVAL 243 DAY), 1437.55, 359.72, 1797.27, 22543.79, NULL, NULL, 'pendiente'),
  (@cr, 11, DATE_ADD(CURDATE(), INTERVAL 274 DAY), 1459.11, 338.16, 1797.27, 21084.68, NULL, NULL, 'pendiente'),
  (@cr, 12, DATE_ADD(CURDATE(), INTERVAL 304 DAY), 1481.00, 316.27, 1797.27, 19603.68, NULL, NULL, 'pendiente'),
  (@cr, 13, DATE_ADD(CURDATE(), INTERVAL 335 DAY), 1503.21, 294.06, 1797.27, 18100.47, NULL, NULL, 'pendiente'),
  (@cr, 14, DATE_ADD(CURDATE(), INTERVAL 365 DAY), 1525.76, 271.51, 1797.27, 16574.71, NULL, NULL, 'pendiente'),
  (@cr, 15, DATE_ADD(CURDATE(), INTERVAL 396 DAY), 1548.65, 248.62, 1797.27, 15026.06, NULL, NULL, 'pendiente'),
  (@cr, 16, DATE_ADD(CURDATE(), INTERVAL 427 DAY), 1571.88, 225.39, 1797.27, 13454.18, NULL, NULL, 'pendiente'),
  (@cr, 17, DATE_ADD(CURDATE(), INTERVAL 456 DAY), 1595.46, 201.81, 1797.27, 11858.72, NULL, NULL, 'pendiente'),
  (@cr, 18, DATE_ADD(CURDATE(), INTERVAL 487 DAY), 1619.39, 177.88, 1797.27, 10239.33, NULL, NULL, 'pendiente'),
  (@cr, 19, DATE_ADD(CURDATE(), INTERVAL 517 DAY), 1643.68, 153.59, 1797.27, 8595.65, NULL, NULL, 'pendiente'),
  (@cr, 20, DATE_ADD(CURDATE(), INTERVAL 548 DAY), 1668.34, 128.93, 1797.27, 6927.31, NULL, NULL, 'pendiente'),
  (@cr, 21, DATE_ADD(CURDATE(), INTERVAL 578 DAY), 1693.36, 103.91, 1797.27, 5233.95, NULL, NULL, 'pendiente'),
  (@cr, 22, DATE_ADD(CURDATE(), INTERVAL 609 DAY), 1718.76, 78.51, 1797.27, 3515.19, NULL, NULL, 'pendiente'),
  (@cr, 23, DATE_ADD(CURDATE(), INTERVAL 640 DAY), 1744.54, 52.73, 1797.27, 1770.65, NULL, NULL, 'pendiente'),
  (@cr, 24, DATE_ADD(CURDATE(), INTERVAL 670 DAY), 1770.65, 26.56, 1797.21, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0044', id, 2, 65000.00, 65000.00, 0.2400, 6, 11604.18, DATE_SUB(CURDATE(), INTERVAL 100 DAY), DATE_SUB(CURDATE(), INTERVAL 96 DAY), DATE_SUB(CURDATE(), INTERVAL 91 DAY), DATE_SUB(CURDATE(), INTERVAL 61 DAY), 44185.56, 2, 0, 0, 'vigente', 'activo', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-002';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0044');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 10304.18, 1300.00, 11604.18, 54695.82, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 11604.18, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 10510.26, 1093.92, 11604.18, 44185.56, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 11604.18, 'pagado'),
  (@cr, 3, CURDATE(), 10720.47, 883.71, 11604.18, 33465.09, NULL, NULL, 'pendiente'),
  (@cr, 4, DATE_ADD(CURDATE(), INTERVAL 31 DAY), 10934.88, 669.30, 11604.18, 22530.21, NULL, NULL, 'pendiente'),
  (@cr, 5, DATE_ADD(CURDATE(), INTERVAL 62 DAY), 11153.58, 450.60, 11604.18, 11376.63, NULL, NULL, 'pendiente'),
  (@cr, 6, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 11376.63, 227.53, 11604.16, 0.00, NULL, NULL, 'pendiente');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, monto_cuota, fecha_solicitud, fecha_autorizacion, fecha_formalizacion, fecha_primer_pago, saldo_actual, pagos_realizados, pagos_vencidos, dias_mora, tipo_cartera, estatus, observaciones) SELECT 1, 'DEMO-0045', id, 3, 65000.00, 65000.00, 0.1200, 12, 5775.17, DATE_SUB(CURDATE(), INTERVAL 435 DAY), DATE_SUB(CURDATE(), INTERVAL 431 DAY), DATE_SUB(CURDATE(), INTERVAL 426 DAY), DATE_SUB(CURDATE(), INTERVAL 395 DAY), 0.00, 12, 0, 0, 'vigente', 'liquidado', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-009';
SET @cr := (SELECT id FROM creditos WHERE numero_credito = 'DEMO-0045');
INSERT INTO amortizacion (credito_id, numero_pago, fecha_vencimiento, monto_capital, monto_interes, monto_total, saldo_restante, fecha_pago, monto_pagado, estatus) VALUES
  (@cr, 1, DATE_SUB(CURDATE(), INTERVAL 395 DAY), 5125.17, 650.00, 5775.17, 59874.83, DATE_SUB(CURDATE(), INTERVAL 395 DAY), 5775.17, 'pagado'),
  (@cr, 2, DATE_SUB(CURDATE(), INTERVAL 365 DAY), 5176.42, 598.75, 5775.17, 54698.41, DATE_SUB(CURDATE(), INTERVAL 365 DAY), 5775.17, 'pagado'),
  (@cr, 3, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 5228.19, 546.98, 5775.17, 49470.22, DATE_SUB(CURDATE(), INTERVAL 334 DAY), 5775.17, 'pagado'),
  (@cr, 4, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 5280.47, 494.70, 5775.17, 44189.75, DATE_SUB(CURDATE(), INTERVAL 303 DAY), 5775.17, 'pagado'),
  (@cr, 5, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 5333.27, 441.90, 5775.17, 38856.48, DATE_SUB(CURDATE(), INTERVAL 275 DAY), 5775.17, 'pagado'),
  (@cr, 6, DATE_SUB(CURDATE(), INTERVAL 244 DAY), 5386.61, 388.56, 5775.17, 33469.87, DATE_SUB(CURDATE(), INTERVAL 242 DAY), 5775.17, 'pagado'),
  (@cr, 7, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 5440.47, 334.70, 5775.17, 28029.40, DATE_SUB(CURDATE(), INTERVAL 214 DAY), 5775.17, 'pagado'),
  (@cr, 8, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 5494.88, 280.29, 5775.17, 22534.52, DATE_SUB(CURDATE(), INTERVAL 183 DAY), 5775.17, 'pagado'),
  (@cr, 9, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 5549.82, 225.35, 5775.17, 16984.70, DATE_SUB(CURDATE(), INTERVAL 153 DAY), 5775.17, 'pagado'),
  (@cr, 10, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 5605.32, 169.85, 5775.17, 11379.38, DATE_SUB(CURDATE(), INTERVAL 122 DAY), 5775.17, 'pagado'),
  (@cr, 11, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 5661.38, 113.79, 5775.17, 5718.00, DATE_SUB(CURDATE(), INTERVAL 91 DAY), 5775.17, 'pagado'),
  (@cr, 12, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 5717.99, 57.18, 5775.17, 0.01, DATE_SUB(CURDATE(), INTERVAL 61 DAY), 5775.17, 'pagado');
INSERT INTO pagos_credito (credito_id, amortizacion_id, monto, monto_capital, monto_interes, fecha_pago, origen) SELECT credito_id, id, monto_pagado, monto_capital, monto_interes, CONCAT(fecha_pago, ' 10:00:00'), 'nomina' FROM amortizacion WHERE credito_id = @cr AND estatus = 'pagado';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, fecha_solicitud, estatus, observaciones) SELECT 1, 'DEMO-0046', id, 5, 20000.00, NULL, 0.1000, 12, DATE_SUB(CURDATE(), INTERVAL 9 DAY), 'en_revision', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-051';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, fecha_solicitud, estatus, observaciones) SELECT 1, 'DEMO-0047', id, 7, 42000.00, NULL, 0.1600, 18, DATE_SUB(CURDATE(), INTERVAL 8 DAY), 'en_revision', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-056';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, fecha_solicitud, estatus, observaciones) SELECT 1, 'DEMO-0048', id, 1, 10000.00, NULL, 0.1800, 18, DATE_SUB(CURDATE(), INTERVAL 20 DAY), 'en_revision', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-001';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, fecha_solicitud, estatus, observaciones) SELECT 1, 'DEMO-0049', id, 2, 55000.00, 55000.00, 0.2400, 12, DATE_SUB(CURDATE(), INTERVAL 15 DAY), 'autorizado', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-006';
INSERT INTO creditos (empresa_id, numero_credito, socio_id, tipo_credito_id, monto_solicitado, monto_autorizado, tasa_interes, plazo_meses, fecha_solicitud, estatus, observaciones) SELECT 1, 'DEMO-0050', id, 3, 17000.00, 17000.00, 0.1200, 24, DATE_SUB(CURDATE(), INTERVAL 6 DAY), 'autorizado', 'Dato de ejemplo' FROM socios WHERE numero_socio = 'DEMO-011';

SELECT 'Datos de ejemplo cargados: 60 socios DEMO, 50 creditos DEMO' AS resultado;
