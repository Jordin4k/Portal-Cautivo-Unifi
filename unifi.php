<?php

require_once __DIR__ . "/vendor/autoload.php";
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/logs.php";

use UniFi_API\Client;

class UniFiPortal
{
    /**
     * Autoriza un cliente invitado mediante
     * usuario y contraseña local de UniFi.
     */
    public function autorizarCliente(
        $mac,
        $apMac = null
    ): bool {
        $mac = strtolower(
            trim((string) $mac)
        );

        if ($mac === "") {
            escribirLog(
                "No se puede autorizar: MAC vacía."
            );

            return false;
        }

        if (
            !filter_var(
                $mac,
                FILTER_VALIDATE_MAC
            )
        ) {
            escribirLog(
                "Formato de MAC inválido: " . $mac
            );

            return false;
        }

        /*
         * Variables con los nombres solicitados.
         */
        $controller_user = UNIFI_USERNAME;
        $controller_password = UNIFI_PASSWORD;
        $controller_url = UNIFI_CONTROLLER;
        $site_id = UNIFI_SITE;

        try {
            /*
             * Conexión exactamente con los cuatro
             * parámetros indicados.
             */
            $unifi_connection = new Client(
                $controller_user,
                $controller_password,
                $controller_url,
                $site_id
            );

            /*
             * La validación SSL está desactivada por defecto
             * en esta forma de inicialización, adecuada para
             * el certificado autofirmado del laboratorio.
             */
            $unifi_connection->set_debug(false);

            /*
             * Iniciar sesión en el controlador.
             */
            $login = $unifi_connection->login();

            if ($login !== true) {
                escribirLog(
                    "UniFi rechazó el inicio de sesión."
                );

                return false;
            }

            escribirLog(
                "Inicio de sesión en UniFi correcto."
            );

            /*
             * Autorizar al cliente.
             *
             * Parámetros:
             * 1. MAC del cliente
             * 2. minutos autorizados
             * 3-5. límites opcionales
             * 6. MAC del AP, si está disponible
             */
            $resultado = $unifi_connection->authorize_guest(
                $mac,
                (int) UNIFI_AUTH_TIME,
                null,
                null,
                null,
                $apMac
            );

            if ($resultado === false) {
                escribirLog(
                    "UniFi devolvió false al autorizar la MAC: " .
                    $mac
                );

                $unifi_connection->logout();

                return false;
            }

            escribirLog(
                "Cliente autorizado con usuario y contraseña: " .
                $mac
            );

            $unifi_connection->logout();

            return true;

        } catch (\Throwable $e) {
            escribirLog(
                "Error autorizando " .
                $mac .
                " con usuario y contraseña -> " .
                $e->getMessage()
            );

            return false;
        }
    }
}
