<?php

function cargarEnvLocal(string $ruta): void
{
    if (!is_readable($ruta)) {
        return;
    }

    foreach (file($ruta, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linea) {
        $linea = trim($linea);
        if ($linea === "" || str_starts_with($linea, "#") || !str_contains($linea, "=")) {
            continue;
        }

        [$clave, $valor] = explode("=", $linea, 2);
        $clave = trim($clave);
        $valor = trim($valor);
        if (strlen($valor) >= 2 && (($valor[0] === "'" && str_ends_with($valor, "'")) || ($valor[0] === "\"" && str_ends_with($valor, "\"")))) {
            $valor = substr($valor, 1, -1);
        }

        if (getenv($clave) === false) {
            putenv($clave . "=" . $valor);
            $_ENV[$clave] = $valor;
        }
    }
}

function portalEnv(string $clave, ?string $porDefecto = null): string
{
    $valor = getenv($clave);
    if ($valor === false) {
        if ($porDefecto !== null) {
            return $porDefecto;
        }
        throw new RuntimeException("Falta la variable de entorno: " . $clave);
    }
    return $valor;
}

cargarEnvLocal(__DIR__ . "/.env");

/*
|--------------------------------------------------------------------------
| Configuración general
|--------------------------------------------------------------------------
*/

define("BASE_URL", portalEnv("APP_BASE_URL"));

define("PORTAL_NAME", "Portal WiFi");

define("TIMEZONE", portalEnv("APP_TIMEZONE"));

date_default_timezone_set(TIMEZONE);

/*
|--------------------------------------------------------------------------
| Configuración UniFi
|--------------------------------------------------------------------------
*/

/*
 * Dirección directa del controlador UniFi.
 */
define("UNIFI_CONTROLLER", portalEnv("UNIFI_CONTROLLER"));

/*
 * Usuario local del controlador.
 * No debe tener MFA/2FA.
 */
define("UNIFI_USERNAME", portalEnv("UNIFI_USERNAME"));

/*
 * Contraseña del usuario local.
 */
define("UNIFI_PASSWORD", portalEnv("UNIFI_PASSWORD"));

/*
 * Identificador corto del sitio.
 * En tu caso aparece en /manage/z7xr6g8b/...
 */
define("UNIFI_SITE", portalEnv("UNIFI_SITE"));

/*
 * Tiempo de autorización.
 * 1440 minutos = 24 horas.
 */
define("UNIFI_AUTH_TIME", portalEnv("UNIFI_AUTH_TIME"));

/*
 * El servidor usa un certificado autofirmado.
 */
define("UNIFI_VERIFY_SSL", filter_var(portalEnv("UNIFI_VERIFY_SSL", "false"), FILTER_VALIDATE_BOOLEAN));

/*
|--------------------------------------------------------------------------
| Archivo de logs
|--------------------------------------------------------------------------
*/

define(
    "LOG_FILE",
    __DIR__ . "/portal.log"
);
