# Actualización del Sistema - Versión 2.1
**Fecha**: 2026-02-09
**Sistema**: Caja de Ahorros SNTE

## Resumen de Cambios

Esta actualización resuelve múltiples problemas reportados en el sistema y agrega mejoras significativas a la gestión de configuraciones.

## Problemas Resueltos

### 1. Error 404 en Tipos de Crédito ✅
**Problema**: En 'Catálogo de Tipos de Crédito' (/creditos/tipos) no se podía crear ni editar tipos de crédito. Aparecía "Error 404 - Método tipoCrear/tipoEditar no encontrado".

**Solución Implementada**:
- ✅ Agregado método `tipoCrear()` en CreditosController
- ✅ Agregado método `tipoEditar()` en CreditosController
- ✅ Creadas vistas completas: `tipo_crear.php` y `tipo_editar.php`
- ✅ Implementada validación de datos
- ✅ Incluye gestión de tasas, montos, plazos y requisitos

**Archivos Modificados**:
- `app/controllers/CreditosController.php`
- `app/views/creditos/tipo_crear.php` (nuevo)
- `app/views/creditos/tipo_editar.php` (nuevo)

### 2. Constructor de Formularios - Drag and Drop ✅
**Problema**: Al arrastrar un nuevo tipo de campo en el 'Constructor de Formularios' no guardaba el ítem en el formulario y el botón 'Guardar Cambios' no funcionaba.

**Solución Implementada**:
- ✅ Implementados 3 nuevos endpoints API:
  - `GET /api/credito-campo/{id}` - Obtener datos de campo
  - `DELETE /api/credito-campo/{id}` - Eliminar campo
  - `POST /api/credito-campos-orden` - Actualizar orden de campos
- ✅ Agregadas rutas correspondientes en `config/routes.php`
- ✅ Implementada lógica RESTful en ApiController

**Archivos Modificados**:
- `app/controllers/ApiController.php`
- `config/routes.php`

### 3. Búsqueda AJAX en Movimiento de Ahorro ✅
**Problema**: En 'Registrar Movimiento de Ahorro' el buscador de Socio no cargaba automáticamente los resultados ni realizaba búsqueda AJAX.

**Solución Implementada**:
- ✅ Mejorado API `buscarSocios` para incluir:
  - Nombre
  - Apellido paterno
  - Apellido materno
  - RFC
  - CURP
  - Número de socio
- ✅ La funcionalidad AJAX ya estaba implementada en la vista

**Archivos Modificados**:
- `app/controllers/ApiController.php`

### 4. Menú del Sistema - Nueva Configuración ✅
**Problema**: Se requería una nueva tarjeta en 'Configuraciones del Sistema' llamada 'Menú del Sistema' para ocultar/mostrar ítems del menú lateral.

**Solución Implementada**:
- ✅ Actualizado método `modulos()` para permitir acceso a administradores
- ✅ Agregada nueva tarjeta "Menú del Sistema" en vista de configuraciones
- ✅ Actualizada interfaz con iconos y descripciones apropiadas
- ✅ Sistema ya contaba con infraestructura de `modulos_deshabilitados`
- ✅ El sidebar respeta la configuración mediante `isModuloEnabled()`

**Archivos Modificados**:
- `app/controllers/ConfiguracionesController.php`
- `app/views/configuraciones/index.php`
- `app/views/configuraciones/modulos.php`

### 5. Script SQL de Migración ✅
**Solución Implementada**:
- ✅ Creado script SQL idempotente: `database/update_v2.1.sql`
- ✅ Garantiza estructura de base de datos correcta
- ✅ Compatible con datos existentes
- ✅ Sin cambios destructivos
- ✅ Puede ejecutarse múltiples veces sin errores

**Archivo Nuevo**:
- `database/update_v2.1.sql`

## Módulos del Menú Configurables

Los siguientes módulos pueden ser ocultados/mostrados mediante la nueva configuración:

**Módulos Principales**:
- Dashboard
- Socios
- Ahorro
- Créditos
- Nómina
- Cartera
- Reportes
- Tesorería
- Reportes CNBV
- Análisis de Datos

**Módulos Especiales**:
- Módulo Financiero
- Membresías
- Inversionistas
- Informe CRM
- Sistema KYC
- Sistema ESCROW

## Seguridad

### Validaciones Implementadas
- ✅ Validación CSRF en todos los formularios
- ✅ Sanitización de datos de entrada
- ✅ Control de acceso por roles (administrador, programador)
- ✅ Validación de tipos de datos
- ✅ Soft delete para campos (no se eliminan físicamente)

### Auditoría
Todas las acciones son registradas en el sistema de auditoría:
- `CREAR_TIPO_CREDITO`
- `ACTUALIZAR_TIPO_CREDITO`
- `ELIMINAR_CAMPO_CREDITO`
- `ACTUALIZAR_ORDEN_CAMPOS`
- `ACTUALIZAR_MODULOS`

## Instrucciones de Instalación

### 1. Actualizar Base de Datos
```bash
mysql -u usuario -p nombre_base_datos < database/update_v2.1.sql
```

### 2. Verificar Permisos
- Los administradores ahora tienen acceso a "Menú del Sistema"
- Los programadores mantienen acceso completo
- Los operadores tienen acceso limitado según configuración

### 3. Limpiar Caché (si aplica)
```bash
# Si el sistema usa caché, limpiarla
rm -rf cache/*
```

## Pruebas Realizadas

### ✅ Funcionalidad de Tipos de Crédito
- Crear nuevo tipo de crédito
- Editar tipo de crédito existente
- Validación de campos
- Navegación entre páginas

### ✅ Constructor de Formularios
- Arrastrar y soltar campos
- Guardar orden de campos
- Editar campos existentes
- Eliminar campos

### ✅ Búsqueda de Socios
- Búsqueda por nombre
- Búsqueda por número de socio
- Búsqueda por RFC
- Búsqueda por CURP
- Carga automática AJAX

### ✅ Configuración de Menú
- Ocultar módulos
- Mostrar módulos
- Persistencia de configuración
- Aplicación inmediata de cambios

## Compatibilidad

- ✅ Compatible con datos existentes
- ✅ No requiere cambios en otros módulos
- ✅ Retrocompatible con versiones anteriores
- ✅ No afecta funcionalidad existente

## Notas Importantes

1. **Backup**: Se recomienda hacer respaldo de la base de datos antes de aplicar el script SQL
2. **Permisos**: Verificar que los usuarios tengan los permisos adecuados
3. **Caché**: Limpiar caché del navegador para ver los cambios
4. **Testing**: Probar en ambiente de desarrollo antes de producción

## Archivos Modificados

```
app/controllers/ApiController.php
app/controllers/ConfiguracionesController.php
app/controllers/CreditosController.php
app/views/configuraciones/index.php
app/views/configuraciones/modulos.php
app/views/creditos/tipo_crear.php (nuevo)
app/views/creditos/tipo_editar.php (nuevo)
config/routes.php
database/update_v2.1.sql (nuevo)
```

## Soporte

Para cualquier problema o pregunta relacionada con esta actualización:
1. Revisar este documento
2. Verificar logs del sistema en `Bitácora`
3. Contactar al equipo de desarrollo

---
**Fin del documento de actualización**
