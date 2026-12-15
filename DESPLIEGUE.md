# Despliegue en https://cajasnte40.online/sistema

Servidor de referencia: cPanel, MySQL 5.7, PHP 8.1, carpeta `/home4/cajasnte40/public_html/sistema/`.
Este código se probó contra un volcado real de la base del servidor (10-dic) más los datos de prueba descritos abajo.

## 1. Base de datos (una sola vez)

1. Haz un respaldo de la base desde phpMyAdmin (Exportar).
2. Selecciona la base de la caja y en **Importar** elige `database/produccion_cajasnte40.sql`.
   - Es idempotente: si se corre dos veces no pasa nada.
   - Solo usa sintaxis de MySQL 5.7. Agrega tablas, columnas y unas pocas filas base; no modifica datos de socios, ahorro ni créditos
     (lo único que actualiza es quitar caracteres HTML guardados en 4 claves de correo de `configuraciones`).
   - Deja listos: Solicitudes de ingreso, estatus «pendiente» de socios, módulos multiempresa
     (productos, políticas, cobranza, CNBV, tesorería), resultados de analítica y las columnas que el código ya usaba.

## 2. Archivos

Sube todo el repo **excepto**: `.git`, `.github`, `server/` (copia vieja del sitio), `docs/`, `*.md` y `database/`
(la carpeta `database` solo se usa para importar; no debe quedar en el servidor).

Crea `config/config.local.php` en el servidor (hay una plantilla en `config/config.local.php.example`;
en este equipo ya existe uno con los datos de la copia del servidor). Contiene la base, el usuario y la contraseña
y no se sube a git. Sin ese archivo el sistema no conecta.

No sobrescribas `uploads/` ni `public/images/` del servidor: ahí están los archivos y logotipos que ya subieron.

## 3. Analítica programada

El panel «Análisis de Datos» lee resultados precalculados. En cPanel > Trabajos de Cron:

```
0 2 * * *  /usr/local/bin/php /home4/cajasnte40/public_html/sistema/analytics/ejecutar.php >> /home4/cajasnte40/analytics.log 2>&1
```

Córrelo una vez a mano desde la terminal de cPanel (`php analytics/ejecutar.php`) para que el panel muestre datos desde el primer día.

## 4. Verificación rápida

- `https://cajasnte40.online/sistema/` redirige al login y inicia sesión.
- `https://cajasnte40.online/sistema/config/config.php`, `/database/schema.sql` y `/test.php` responden 403 o 404.
- Dashboard, Socios, Créditos, Cartera, Cobranza y Análisis de Datos abren sin pantalla en blanco.
- Si algo falla, los errores quedan en el `error_log` de la carpeta (no se muestran en pantalla). Para depurar,
  pon `define('DEBUG_MODE', true);` en `config/config.local.php` y vuelve a ponerlo en `false` al terminar.
