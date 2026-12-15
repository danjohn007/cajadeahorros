-- Actualización v2.7: Restricciones de acceso para el rol "socios"
-- Sistema de Gestión Integral de Caja de Ahorros
--
-- Esta actualización implementa restricciones de acceso a nivel de aplicación (PHP)
-- para los usuarios con el rol "socios". No se requieren cambios en el esquema de la
-- base de datos, ya que el control se ejerce en la capa de controladores y vistas.
--
-- Resumen de cambios implementados:
--
-- 1. Módulo /socios (SociosController)
--    - El rol "socios" ya no tiene acceso a ninguna acción de este módulo.
--    - Se añadió un constructor que redirige al dashboard con mensaje de error.
--    - El enlace "Socios" se ocultó en la navegación lateral para este rol.
--
-- 2. Módulo /crm (CrmController – Informe CRM)
--    - El rol "socios" ya no tiene acceso a ninguna acción de este módulo.
--    - Se añadió un constructor que redirige al dashboard con mensaje de error.
--    - El enlace "Informe CRM" se ocultó en la navegación lateral para este rol.
--
-- 3. Módulo /ahorro (AhorroController)
--    - AhorroController::index()   : redirige al rol "socios" a su propia cuenta
--      (ahorro/socio/{socio_id}) en lugar de mostrar todos los socios.
--    - AhorroController::socio()   : valida que el usuario solo acceda a su propia cuenta.
--    - AhorroController::historial(): valida que el usuario solo acceda a su propio historial.
--    - AhorroController::cardex()  : valida que el usuario solo acceda a su propio cardex.
--    - La vinculación usuario→socio se obtiene de la tabla usuarios_socios.
--
-- 4. Módulo /cartera (CarteraController)
--    - CarteraController::index()   : filtra la cartera para mostrar solo los créditos
--      del socio vinculado al usuario. Las estadísticas también se filtran.
--    - CarteraController::vencida() : redirige al rol "socios" a /cartera (acceso no permitido).
--    - CarteraController::mora()    : redirige al rol "socios" a /cartera.
--    - CarteraController::exportar(): redirige al rol "socios" a /cartera.
--    - CarteraController::getStats(): acepta un $socioId opcional para filtrar estadísticas.
--
-- 5. Dashboard (DashboardController)
--    - Las estadísticas del dashboard (saldo ahorro, cartera, créditos) se filtran
--      al socio vinculado cuando el usuario tiene el rol "socios".
--    - Los últimos movimientos se filtran para mostrar solo los del socio vinculado.
--    - Las solicitudes de crédito pendientes no se muestran al rol "socios".
--    - Los datos de las gráficas (movimientos por mes, créditos por tipo, estado de
--      cartera) también se filtran al socio vinculado.
--
-- 6. Helper en Controller base (core/Controller.php)
--    - Se añadió el método protegido getSocioIdForCurrentUser() que consulta la tabla
--      usuarios_socios para obtener el socio_id vinculado al usuario en sesión.
--
-- Prerequisitos:
--    - La tabla usuarios_socios debe existir y tener registros para los usuarios con
--      rol "socios" que necesiten acceso a sus propios datos.
--    - Se recomienda verificar que cada usuario con rol "socios" tenga un registro en
--      usuarios_socios apuntando a su socio correspondiente.
--
-- Verificación de usuarios sin vínculo (opcional):
SELECT u.id, u.nombre, u.email, u.rol,
       us.socio_id
FROM usuarios u
LEFT JOIN usuarios_socios us ON u.id = us.usuario_id
WHERE u.rol = 'socios' AND u.activo = 1;

SELECT 'update_v2.7 aplicado correctamente' AS resultado;
