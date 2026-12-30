<?php

include("config.php");

$mac = trim($_GET["mac"] ?? "");
$id = trim($_GET["id"] ?? "");

if ($mac === "") {
    $mac = $id;
}

$ip = trim($_GET["ip"] ?? "");
$ssid = trim($_GET["ssid"] ?? "");
$ap = trim($_GET["ap"] ?? "");
$url = trim($_GET["url"] ?? "");

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Portal WiFi</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="overlay">

    <div class="card portal">

        <div class="text-center">

            <h2>Portal WiFi</h2>

            <p class="text-muted">
                👋 Bienvenido.
                Complete la siguiente información para acceder a Internet.
            </p>

        </div>

        <form action="guardar.php" method="POST">

            <input
                type="hidden"
                name="mac"
                value="<?= htmlspecialchars($mac, ENT_QUOTES, 'UTF-8') ?>">

            <input
                type="hidden"
                name="ip"
                value="<?= htmlspecialchars($ip, ENT_QUOTES, 'UTF-8') ?>">

            <input
                type="hidden"
                name="ssid"
                value="<?= htmlspecialchars($ssid, ENT_QUOTES, 'UTF-8') ?>">

            <input
                type="hidden"
                name="ap"
                value="<?= htmlspecialchars($ap, ENT_QUOTES, 'UTF-8') ?>">

            <input
                type="hidden"
                name="url"
                value="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>">

            <input
                type="hidden"
                name="id"
                value="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>">

            <div class="mb-3">

                <label class="form-label">
                    Nombre completo 👤
                </label>

                <input
                    type="text"
                    class="form-control"
                    name="nombre"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Número celular 📱
                </label>

                <input
                    type="text"
                    class="form-control"
                    name="telefono"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Correo electrónico 📧
                </label>

                <input
                    type="email"
                    class="form-control"
                    name="correo"
                    required>

            </div>

            <div class="form-check mb-4">

                <input
                    class="form-check-input"
                    type="checkbox"
                    id="terminos"
                    required>

                <label
                    class="form-check-label"
                    for="terminos">

                    Acepto los términos y condiciones.

                </label>

            </div>

            <button
                type="submit"
                class="btn btn-primary w-100">

                Conectarse

            </button>

        </form>

    </div>

</div>

<script src="js/app.js"></script>

</body>
</html>
