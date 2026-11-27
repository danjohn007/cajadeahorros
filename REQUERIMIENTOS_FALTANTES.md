# Requerimientos Faltantes / No Terminados

## Alcance del análisis

Se revisó el sistema actual del repositorio (rutas, controladores, vistas y scripts SQL versionados en `database/`) para identificar funcionalidades declaradas pero incompletas.
Las URLs de adjuntos del issue (`user-attachments`) devolvieron `404 Not Found` en este entorno, por lo que el análisis se realizó contra el estado real del código y base de datos presentes en el repositorio.

## Hallazgos

### 1) Rutas declaradas sin método implementado en controlador

Estas rutas existen en `config/routes.php`, pero el método de acción no está implementado en su controlador correspondiente:

| Ruta | Acción declarada | Evidencia |
|---|---|---|
| `creditos/documentos/{id}` | `CreditosController::documentos` | Ruta en `config/routes.php:59`; en `app/controllers/CreditosController.php` no existe `public function documentos()` |
| `creditos/tipo/{id}` | `CreditosController::tipo` | Ruta en `config/routes.php:63`; en `app/controllers/CreditosController.php` no existe `public function tipo()` |
| `creditos/tipo-eliminar/{id}` | `CreditosController::tipoEliminar` | Ruta en `config/routes.php:67`; en `app/controllers/CreditosController.php` no existe `public function tipoEliminar()` |
| `nomina/historial` | `NominaController::historial` | Ruta en `config/routes.php:76`; en `app/controllers/NominaController.php` no existe `public function historial()` |
| `membresias/editar/{id}` | `MembresiasController::editar` | Ruta en `config/routes.php:118`; en `app/controllers/MembresiasController.php` no existe `public function editar()` |
| `importar/procesar/{id}` | `ImportarController::procesar` | Ruta en `config/routes.php:140`; en `app/controllers/ImportarController.php` no existe `public function procesar()` |

**Impacto:** estas funcionalidades están publicadas en routing pero no son ejecutables (resultan en error por método no encontrado).

---

### 2) Módulo CNBV con inconsistencia de nombre de controlador

- En rutas se declara controlador `cnbv` (`config/routes.php:259-263`).
- El router convierte `cnbv` a `CnbvController` (usa `convertToStudlyCaps`, `core/Router.php:40` y `core/Router.php:65`).
- El archivo real es `app/controllers/CNBVController.php` (clase `CNBVController`).

**Impacto:** en sistemas de archivos case-sensitive (Linux/Unix/macOS case-sensitive), las rutas de CNBV fallarán por nombre de archivo/clase no coincidente.

---

### 3) Métodos que renderizan vistas inexistentes

Se encontraron acciones implementadas que intentan cargar vistas que no existen en `app/views/`:

| Controlador | Vista llamada | Evidencia |
|---|---|---|
| `FinancieroController` | `financiero/presupuestos` | `app/controllers/FinancieroController.php:409`; falta `app/views/financiero/presupuestos.php` |
| `DispositivosController` | `dispositivos/ver` | `app/controllers/DispositivosController.php:162`; falta `app/views/dispositivos/ver.php` |
| `DispositivosController` | `dispositivos/editar` | `app/controllers/DispositivosController.php:219`; falta `app/views/dispositivos/editar.php` |
| `DispositivosController` | `dispositivos/shelly_config` | `app/controllers/DispositivosController.php:282`; falta `app/views/dispositivos/shelly_config.php` |
| `DispositivosController` | `dispositivos/hikvision_config` | `app/controllers/DispositivosController.php:362`; falta `app/views/dispositivos/hikvision_config.php` |
| `DispositivosController` | `dispositivos/eventos` | `app/controllers/DispositivosController.php:404`; falta `app/views/dispositivos/eventos.php` |
| `DispositivosController` | `dispositivos/programacion` | `app/controllers/DispositivosController.php:469`; falta `app/views/dispositivos/programacion.php` |
| `MembresiasController` | `membresias/renovar` | `app/controllers/MembresiasController.php:301`; falta `app/views/membresias/renovar.php` |

**Impacto:** flujo incompleto en frontend; al ejecutar esas acciones se produce error de vista no encontrada.

---

## Resumen ejecutivo

Faltantes funcionales detectados en estado actual:

- **6 rutas** sin método en controlador.
- **1 módulo (CNBV)** con inconsistencia de naming que puede impedir carga del controlador.
- **8 vistas** faltantes para acciones existentes.

Estos puntos representan funcionalidades no terminadas o parcialmente implementadas respecto al comportamiento esperado del sistema en producción.
