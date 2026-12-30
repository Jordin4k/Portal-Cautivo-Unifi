<?php

include("conexion.php");
require_once __DIR__ . "/config.php";
include("logs.php");
include("mail/enviarCorreo.php");

$nombre = trim($_POST["nombre"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$correo = trim($_POST["correo"] ?? "");

$ip = trim($_POST["ip"] ?? $_SERVER["REMOTE_ADDR"]);

$mac = trim($_POST["mac"] ?? "");
$cliente = trim($_POST["id"] ?? "");

if ($mac === "") {
    $mac = $cliente;
}

$ssid = trim($_POST["ssid"] ?? "");
$ap = trim($_POST["ap"] ?? "");
$redirect = trim($_POST["url"] ?? "");

escribirLog(
    "Datos UniFi recibidos -> MAC: " . $mac .
    " | ID: " . $cliente .
    " | AP: " . $ap .
    " | SSID: " . $ssid
);

$token = bin2hex(random_bytes(32));
$estado = "pendiente";

$sql = "INSERT INTO visitantes
(
    nombre,
    telefono,
    correo,
    ip,
    mac,
    ssid,
    ap,
    redirect_url,
    unifi_client_id,
    token,
    estado
)
VALUES
(
    ?,?,?,?,?,?,?,?,?,?,?
)";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    escribirLog("Error preparando INSERT: " . $conexion->error);
    exit("Error interno al preparar el registro.");
}

$stmt->bind_param(
    "sssssssssss",
    $nombre,
    $telefono,
    $correo,
    $ip,
    $mac,
    $ssid,
    $ap,
    $redirect,
    $cliente,
    $token,
    $estado
);

if ($stmt->execute()) {

    escribirLog("Nuevo registro: " . $correo);

    if (enviarCorreo($correo, $nombre, $token)) {
        escribirLog("Correo de validación enviado: " . $correo);
    } else {
        escribirLog("No fue posible enviar el correo: " . $correo);
    }

    header("Location: gracias.php");
    exit;
}

escribirLog(
    "Error registrando " . $correo .
    " -> " . $stmt->error
);

echo "Error al registrar.";
