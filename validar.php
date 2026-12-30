<?php

require_once __DIR__ . "/conexion.php";
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/logs.php";
require_once __DIR__ . "/unifi.php";

$token = trim($_GET["token"] ?? "");

$tipo = "danger";
$titulo = "No se pudo completar el acceso";
$mensaje = "Ocurrió un problema durante la validación.";
$autorizado = false;

if ($token === "") {

    $titulo = "Enlace de validación inválido";

    $mensaje =
        "El enlace de validación no contiene un token válido. " .
        "Revisa que hayas abierto el enlace completo recibido en tu correo.";

} else {

    $sqlBuscar = "
        SELECT
            id,
            nombre,
            correo,
            mac,
            ap,
            validado
        FROM visitantes
        WHERE token = ?
        LIMIT 1
    ";

    $stmtBuscar = $conexion->prepare($sqlBuscar);

    if (!$stmtBuscar) {

        escribirLog(
            "Error preparando consulta de validación: " .
            $conexion->error
        );

        $titulo = "Error interno";

        $mensaje =
            "No fue posible procesar la solicitud de validación. " .
            "Por favor, inténtalo nuevamente.";

    } else {

        $stmtBuscar->bind_param("s", $token);
        $stmtBuscar->execute();

        $resultado = $stmtBuscar->get_result();
        $fila = $resultado->fetch_assoc();

        $stmtBuscar->close();

        if (!$fila) {

            $titulo = "Enlace no válido";

            $mensaje =
                "El enlace de validación es inválido, ya no existe " .
                "o no corresponde a ningún registro.";

        } else {

            /*
             * Marcar el correo como validado.
             */
            if ((int) $fila["validado"] === 0) {

                $sqlActualizar = "
                    UPDATE visitantes
                    SET
                        validado = 1,
                        estado = 'validado',
                        fecha_validacion = NOW()
                    WHERE id = ?
                ";

                $stmtActualizar = $conexion->prepare(
                    $sqlActualizar
                );

                if ($stmtActualizar) {

                    $stmtActualizar->bind_param(
                        "i",
                        $fila["id"]
                    );

                    $stmtActualizar->execute();
                    $stmtActualizar->close();

                    escribirLog(
                        "Correo validado: " . $token
                    );

                } else {

                    escribirLog(
                        "Error preparando actualización: " .
                        $conexion->error
                    );
                }
            }

            $mac = strtolower(
                trim((string) ($fila["mac"] ?? ""))
            );

            $apMac = strtolower(
                trim((string) ($fila["ap"] ?? ""))
            );

            if ($mac === "") {

                escribirLog(
                    "Registro validado sin MAC asociada: " .
                    $token
                );

                $titulo = "Correo validado, pero falta el dispositivo";

                $mensaje =
                    "Tu correo fue validado correctamente, pero no fue " .
                    "posible identificar la dirección MAC del dispositivo. " .
                    "Conéctate nuevamente a la red WiFi e inténtalo otra vez.";

            } else {

                try {

                    $unifi = new UniFiPortal();

                    $autorizado = $unifi->autorizarCliente(
                        $mac,
                        $apMac !== "" ? $apMac : null
                    );

                } catch (Throwable $e) {

                    $autorizado = false;

                    escribirLog(
                        "Excepción autorizando la MAC " .
                        $mac .
                        ": " .
                        $e->getMessage()
                    );
                }

                if ($autorizado) {

                    escribirLog(
                        "Autorización completada correctamente para: " .
                        $mac
                    );

                    $tipo = "success";

                    $titulo = "¡Acceso concedido!";

                    $mensaje =
                        "Tu correo fue validado correctamente y tu dispositivo " .
                        "ya fue autorizado para utilizar la red WiFi. " .
                        "Ya puedes comenzar a navegar por Internet.";

                } else {

                    escribirLog(
                        "No fue posible autorizar la MAC: " .
                        $mac
                    );

                    $tipo = "danger";

                    $titulo = "No se pudo completar el acceso";

                    $mensaje =
                        "Tu correo fue validado correctamente, pero no fue " .
                        "posible autorizar tu dispositivo en UniFi. " .
                        "Verifica que continúes conectado a la red WiFi " .
                        "e inténtalo nuevamente. Si el problema continúa, " .
                        "contacta al administrador de la red.";
                }
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Validación del Portal WiFi
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>

        body {
            min-height: 100vh;
            background:
                linear-gradient(
                    135deg,
                    #eef3f8,
                    #ffffff
                );
        }

        .validation-container {
            max-width: 680px;
        }

        .validation-card {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
        }

        .status-icon {
            width: 95px;
            height: 95px;
            margin: 0 auto 22px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            font-size: 46px;
            font-weight: bold;
        }

        .status-icon.success {
            color: #146c43;
            background: #d1e7dd;
        }

        .status-icon.danger {
            color: #b02a37;
            background: #f8d7da;
        }

        .message-box {
            border-radius: 12px;
            line-height: 1.7;
        }

        .btn-navegar {
            min-width: 230px;
            padding: 13px 25px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
        }

    </style>

</head>

<body>

<div class="container validation-container py-5">

    <div class="card validation-card shadow-lg">

        <div class="card-body text-center p-4 p-md-5">

            <?php if ($tipo === "success"): ?>

                <div class="status-icon success">
                    ✓
                </div>

                <h1 class="text-success fw-bold mb-3">
                    <?= htmlspecialchars(
                        $titulo,
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </h1>

                <div class="alert alert-success message-box mt-4">

                    <p class="fs-5 mb-2">
                        <strong>
                            ¡Tu conexión fue autorizada correctamente!
                        </strong>
                    </p>

                    <p class="mb-0">
                        <?= htmlspecialchars(
                            $mensaje,
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>
                    </p>

                </div>

                <a
                    href="https://www.google.com"
                    class="btn btn-success btn-navegar mt-4"
                    target="_self"
                    rel="noopener noreferrer"
                >
                    🌐 Navegar
                </a>

                <p class="text-muted small mt-4 mb-0">
                    Si Google no abre de inmediato, espera unos segundos
                    y vuelve a presionar el botón.
                </p>

            <?php else: ?>

                <div class="status-icon danger">
                    !
                </div>

                <h1 class="text-danger fw-bold mb-3">
                    <?= htmlspecialchars(
                        $titulo,
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </h1>

                <div class="alert alert-danger message-box mt-4">

                    <p class="fs-5 mb-2">
                        <strong>
                            ⚠️ La conexión no fue autorizada
                        </strong>
                    </p>

                    <p class="mb-0">
                        <?= htmlspecialchars(
                            $mensaje,
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>
                    </p>

                </div>

                <div class="alert alert-light border mt-4 mb-0">

                    <strong>Recomendaciones:</strong>

                    <p class="mb-1 mt-2">
                        Verifica que continúes conectado a la red WiFi.
                    </p>

                    <p class="mb-0">
                        Si el problema continúa, solicita ayuda
                        al administrador de la red.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>

</html>
