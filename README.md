# Portal cautivo WiFi UniFi

Aplicación PHP genérica para registrar visitantes de una red WiFi, confirmar su correo y pedir al controlador UniFi que autorice el dispositivo identificado por su dirección MAC.

## Flujo de acceso

1. El portal externo de UniFi redirige el dispositivo a `index.php` y puede pasar datos como `id`, `mac`, `ip`, `ssid`, `ap` y `url`.
2. El visitante completa nombre, teléfono y correo. `guardar.php` guarda el registro con estado `pendiente`.
3. `mail/enviarCorreo.php` intenta enviar un enlace con un token aleatorio de 64 caracteres hexadecimales.
4. `validar.php` busca el token, marca el correo como validado y llama a `unifi.php`.
5. `unifi.php` inicia sesión en UniFi y solicita autorización temporal de la MAC. La duración se configura en minutos con `UNIFI_AUTH_TIME`.
6. `validar.php` muestra si la autorización funcionó. `gracias.php` es la confirmación inmediata del registro.

> `guardar.php` muestra la página de gracias aunque el envío SMTP falle; el resultado queda anotado en el log.

## Archivos

| Ruta | Responsabilidad |
| --- | --- |
| `index.php` | Formulario y campos ocultos para conservar los parámetros enviados por UniFi. |
| `guardar.php` | Registra los datos en MySQL; genera token y solicita el correo. |
| `validar.php` | Busca el token, actualiza la validación y presenta el resultado de UniFi. |
| `gracias.php` | Mensaje mostrado después de enviar el formulario. |
| `config.php` | URL pública, zona horaria, ajustes de UniFi y ruta del log. |
| `conexion.php` | Conexión MySQLi. |
| `unifi.php` | Cliente UniFi de Art of WiFi para autorizar clientes invitados. |
| `mail/enviarCorreo.php` | Correo HTML mediante PHPMailer y SMTP de Gmail. |
| `logs.php` | Escritura de eventos en `portal.log`. |
| `css/`, `js/` | Estilos y validación sencilla del teléfono. |
| `composer.json`, `composer.lock` | Dependencias PHP y versiones fijadas. |
| `sql/portal_unifi.sql` | Archivo reservado para el esquema; actualmente está vacío. |

## Requisitos

- PHP compatible con `composer.lock`, con `mysqli` habilitado.
- MySQL o MariaDB y Composer.
- Controlador UniFi accesible desde el servidor y un usuario con permiso para autorizar clientes invitados.
- SMTP de Gmail configurado con contraseña de aplicación.
- URL HTTPS pública para los enlaces de validación.

## Puesta en marcha

1. Instala dependencias:

   ```bash
   composer install --no-dev --optimize-autoloader
   ```

2. Crea la base de datos `portal_unifi` y su tabla `visitantes`. Este es el esquema que requieren las consultas actuales de la aplicación:

   ```sql
   CREATE DATABASE IF NOT EXISTS portal_unifi
       CHARACTER SET utf8mb4
       COLLATE utf8mb4_unicode_ci;

   USE portal_unifi;

   CREATE TABLE IF NOT EXISTS visitantes (
       id INT UNSIGNED NOT NULL AUTO_INCREMENT,
       nombre VARCHAR(100) NOT NULL,
       telefono VARCHAR(20) NOT NULL,
       correo VARCHAR(150) NOT NULL,
       ip VARCHAR(45) NOT NULL,
       mac VARCHAR(17) NOT NULL DEFAULT '',
       ssid VARCHAR(100) NOT NULL DEFAULT '',
       ap VARCHAR(17) NOT NULL DEFAULT '',
       redirect_url TEXT NULL,
       unifi_client_id VARCHAR(100) NOT NULL DEFAULT '',
       token CHAR(64) NOT NULL,
       estado VARCHAR(20) NOT NULL DEFAULT 'pendiente',
       validado TINYINT(1) NOT NULL DEFAULT 0,
       fecha_validacion DATETIME NULL,
       PRIMARY KEY (id),
       UNIQUE KEY uq_visitantes_token (token)
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
   ```

   `sql/portal_unifi.sql` está vacío por ahora; puedes ejecutar este bloque en MySQL o guardarlo allí.
3. Copia `.env.example` como `.env` y completa ahí la URL, conexión MySQL, credenciales UniFi y SMTP. El `.env` local está excluido de Git y `.htaccess` bloquea su descarga directa por Apache.
4. Publica con Apache u otro servidor PHP sobre HTTPS, y permite que el usuario del servidor web escriba el archivo definido por `LOG_FILE`.
5. Configura UniFi Network para usar un portal cautivo externo y conserva los parámetros del cliente al redirigir.

### Configuración del portal externo en UniFi

En la configuración de la red WiFi, activa **External Portal Server**. En el campo del servidor externo, introduce solamente la dirección IP o el nombre de dominio del servidor. No incluyas `http://`, una ruta como `/index.php` ni un puerto.

El controlador UniFi usa el puerto **80** por defecto para este campo y no permite indicar otro puerto en esta configuración. El servidor debe poder recibir la redirección por el puerto 80. La URL HTTPS completa usada en los correos de validación se configura aparte mediante `APP_BASE_URL` en `.env`.

Para abrir solo la interfaz en desarrollo, con PHP instalado:

```bash
php -S 127.0.0.1:8000
```

Visita `http://127.0.0.1:8000`. El flujo completo requiere MySQL, SMTP y un controlador UniFi accesible. El portal cautivo real requiere HTTPS y la configuración externa en UniFi.

## Datos y comportamiento

`guardar.php` inserta los datos del visitante, la información del cliente UniFi y el token. El estado inicial es `pendiente`. `validar.php` busca por token, actualiza `validado`, `estado` y `fecha_validacion`, y luego pide a UniFi autorizar la MAC.

La página de gracias confirma que se procesó el formulario; no garantiza que el correo haya salido. Revisa `portal.log` para ver errores de SMTP, base de datos o UniFi.


## Colaboradores

- Peter Duarte
- Jordin Hernandez