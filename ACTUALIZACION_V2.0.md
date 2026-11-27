# Actualización del Sistema - Versión 2.0
## Sistema de Gestión Integral de Caja de Ahorros SNTE

### Fecha: Febrero 2026

---

## 1. SCRIPT SQL DE ACTUALIZACIÓN

### Archivo: `database/update_v2.0.sql`

Este script debe ejecutarse en la base de datos para aplicar los cambios necesarios:

```bash
mysql -u usuario -p nombre_base_datos < database/update_v2.0.sql
```

### Cambios Incluidos:

1. **Tabla `tipo_credito_campos`**: Para almacenar campos dinámicos de formularios por tipo de crédito
2. **Tabla `credito_campos_valores`**: Para guardar las respuestas de los campos dinámicos en solicitudes
3. **Tabla `analisis_ejecutados`**: Para registrar análisis de datos ejecutados
4. **Configuraciones nuevas**: 
   - `modulos_visibles`: Lista de módulos visibles en menú
   - `modulo_analisis_habilitado`: Habilitar módulo de análisis
   - `pyspark_api_url`: URL de API PySpark
   - `pyspark_api_token`: Token de autenticación PySpark
5. **Índices mejorados**: Para búsquedas rápidas de socios
6. **Campos ejemplo**: Para tipos de crédito existentes

---

## 2. CAMBIOS EN 'REGISTRAR MOVIMIENTO DE AHORRO'

### Archivos Modificados:
- `app/views/ahorro/movimiento.php`
- `app/controllers/AhorroController.php`
- `app/controllers/ApiController.php`
- `config/routes.php`

### Cambios Realizados:

1. **Selector de Socio Mejorado**:
   - Cambiado de dropdown estático a búsqueda con autocomplete
   - Búsqueda en tiempo real por: nombre, número de socio, RFC, CURP
   - Carga automática de resultados mientras se escribe
   - Diseño consistente con 'Nueva Solicitud de Crédito'

2. **Nuevos Endpoints API**:
   - `GET /api/buscarSocios?q={query}`: Búsqueda de socios
   - `GET /api/socio/{id}`: Obtener datos de un socio
   - `GET /api/socio/{id}/cuenta`: Obtener cuenta de ahorro del socio

3. **Mejoras de Performance**:
   - Ya no se cargan todos los socios en el HTML
   - Búsquedas optimizadas con LIMIT
   - Resultados cargados bajo demanda

### Ejemplo de Uso:
El usuario solo necesita escribir algunas letras del nombre o número de socio, y el sistema mostrará resultados automáticamente.

---

## 3. MÓDULO DE ANÁLISIS DE DATOS

### Archivos Nuevos:
- `app/controllers/AnalisisController.php`
- `app/views/analisis/index.php`
- Entrada en menú lateral (layouts/main.php)

### Características:

1. **Tipos de Análisis Disponibles**:
   - **Comportamiento de Pago**: Analiza patrones de pago de socios
   - **Predicción de Morosidad**: Identifica socios en riesgo
   - **Segmentación de Socios**: Agrupa socios por características
   - **Análisis de Cartera**: Distribución y calidad de cartera

2. **Integración PySpark**:
   - API configurable para análisis avanzados
   - Modo simulación para demostración sin PySpark
   - Registro de análisis ejecutados
   - Exportación de resultados (JSON, CSV)

3. **Configuración**:
   - URL de API PySpark configurable
   - Token de autenticación
   - Habilitar/deshabilitar módulo

4. **Acceso**:
   - Solo usuarios con rol 'administrador' o 'programador'
   - Visible en menú lateral principal

### Rutas:
- `GET /analisis`: Vista principal
- `POST /analisis/ejecutar`: Ejecutar análisis
- `GET /analisis/resultado/{id}`: Ver resultado
- `GET /analisis/exportar/{id}`: Exportar resultado
- `GET /analisis/historial`: Historial de análisis
- `GET /analisis/configuracion`: Configuración del módulo

---

## 4. MEJORAS EN GESTIÓN DE CRÉDITOS

### Archivos Nuevos:
- `app/views/creditos/tipos.php`
- `app/views/creditos/tipo_campos.php`

### Archivos Modificados:
- `config/routes.php`

### Características:

1. **Catálogo de Tipos de Crédito**:
   - Vista de tarjetas con información de cada tipo
   - Muestra: tasa de interés, rangos de monto y plazo
   - Estados: activo/inactivo
   - Contador de campos personalizados

2. **Constructor de Formularios (Drag & Drop)**:
   - Interfaz visual para diseñar formularios
   - Tipos de campo disponibles:
     * Texto
     * Número
     * Fecha
     * Selección (dropdown)
     * Área de texto
     * Casilla (checkbox)
     * Archivo (file upload)
   - Reordenamiento por arrastre
   - Configuración individual de cada campo

3. **Campos Dinámicos**:
   - Etiqueta personalizable
   - Nombre de campo (para identificación)
   - Placeholder (texto de ayuda)
   - Opciones (para selects y radios)
   - Campo requerido/opcional
   - Validaciones personalizables

4. **Funcionalidad Automática**:
   - Los campos se cargan automáticamente en el formulario de solicitud
   - Según el tipo de crédito seleccionado
   - Validación automática de campos requeridos

### Rutas Agregadas:
- `GET /creditos/tipos`: Catálogo de tipos
- `GET /creditos/tipo/{id}/campos`: Constructor de formularios
- `POST /creditos/tipo-crear`: Crear tipo de crédito
- `GET /creditos/tipo-editar/{id}`: Editar tipo
- `DELETE /creditos/tipo-eliminar/{id}`: Eliminar tipo

### Notas de Implementación:
Los siguientes métodos del `CreditosController` deben ser implementados:
- `tipos()`: Listar tipos de crédito
- `tipoCampos()`: Gestionar campos de un tipo
- `tipoCrear()`: Crear nuevo tipo
- `tipoEditar()`: Editar tipo existente
- `tipoEliminar()`: Eliminar tipo

---

## 5. CONFIGURACIÓN DE MENÚ LATERAL

### Estado Actual:
El sistema YA TIENE implementada la funcionalidad de configuración de módulos del menú:

1. **Vista Existente**:
   - `app/views/configuraciones/modulos.php`
   - Permite deshabilitar módulos especiales

2. **Controlador**:
   - `ConfiguracionesController::modulos()`
   - Guarda configuración en `modulos_deshabilitados`

3. **Helper Function**:
   - `isModuloEnabled()` en `core/helpers.php`
   - Verifica si un módulo está habilitado
   - Programadores ven todos los módulos

4. **Uso en Menú**:
   - `app/views/layouts/main.php`
   - Usa `isModuloEnabled()` para mostrar/ocultar ítems

### Módulos Configurables:
- Módulo Financiero
- Membresías
- Inversionistas
- Informe CRM
- Sistema KYC
- Sistema ESCROW

---

## 6. INSTRUCCIONES DE INSTALACIÓN

### Paso 1: Backup
```bash
# Hacer respaldo de la base de datos
mysqldump -u usuario -p nombre_bd > backup_antes_actualizacion.sql
```

### Paso 2: Aplicar SQL
```bash
# Ejecutar script de actualización
mysql -u usuario -p nombre_bd < database/update_v2.0.sql
```

### Paso 3: Verificar Archivos
Asegurarse que todos los archivos nuevos estén en su lugar:
- Controllers: AnalisisController.php
- Views: analisis/*, creditos/tipos.php, creditos/tipo_campos.php
- Routes actualizadas en config/routes.php

### Paso 4: Configuración Opcional
Si se desea usar PySpark para análisis:
1. Ir a Configuraciones > Análisis de Datos
2. Configurar URL de API PySpark
3. Configurar Token de autenticación
4. Habilitar módulo

---

## 7. FUNCIONALIDADES PENDIENTES

### Para completar la implementación:

1. **CreditosController - Métodos Faltantes**:
   ```php
   public function tipos() { }
   public function tipoCampos() { }
   public function tipoCrear() { }
   public function tipoEditar() { }
   public function tipoEliminar() { }
   ```

2. **API Endpoints para Campos Dinámicos**:
   - `GET /api/credito-campo/{id}`: Obtener campo
   - `DELETE /api/credito-campo/{id}`: Eliminar campo
   - `POST /api/credito-campos-orden`: Guardar orden

3. **Modificar Formulario de Solicitud**:
   - Actualizar `creditos/solicitud.php`
   - Cargar campos dinámicos vía AJAX al seleccionar tipo
   - Validar campos dinámicos en el controlador

4. **Vistas Adicionales del Módulo de Análisis**:
   - `analisis/resultado.php`: Mostrar resultados
   - `analisis/historial.php`: Historial de análisis
   - `analisis/configuracion.php`: Configuración PySpark

---

## 8. MEJORES PRÁCTICAS

### Seguridad:
- Todos los formularios usan CSRF tokens
- Validación de entrada en controladores
- Sanitización de datos
- Control de acceso por roles

### Performance:
- Búsquedas con LIMIT para evitar sobrecarga
- Índices en tablas para búsquedas rápidas
- Carga bajo demanda (AJAX) en lugar de todo el HTML
- Cache de configuraciones

### Usabilidad:
- Mensajes claros de error y éxito
- Indicadores visuales (spinners, estados)
- Ayuda contextual (tooltips, placeholders)
- Diseño responsivo

---

## 9. SOPORTE Y MANTENIMIENTO

### Logs:
- Todas las acciones se registran en bitácora
- Análisis ejecutados quedan registrados
- Cambios en configuración se auditan

### Monitoreo:
- Estado de API PySpark (si se usa)
- Rendimiento de búsquedas
- Uso de módulos

### Actualizaciones Futuras:
- Más tipos de análisis
- Más tipos de campos para formularios
- Integración con más APIs externas
- Reportes personalizables

---

## 10. CONTACTO Y SOPORTE

Para dudas o soporte sobre esta actualización:
- GitHub Issues: [Repositorio del proyecto]
- Documentación: [Wiki del proyecto]

---

**Versión**: 2.0  
**Fecha**: Febrero 2026  
**Desarrollado para**: Caja de Ahorros SNTE
