<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../vendor/autoload.php';

function enviarCorreo($correo, $nombre, $token)
{

    $mail = new PHPMailer(true);

    try{

        $mail->isSMTP();

        $mail->Host = portalEnv("SMTP_HOST");

        $mail->SMTPAuth = true;

        $mail->Username = portalEnv("SMTP_USERNAME");

        $mail->Password = portalEnv("SMTP_PASSWORD");

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

        $mail->Port = (int) portalEnv("SMTP_PORT", "587");

        $mail->CharSet = 'UTF-8';

        $mail->setFrom(portalEnv("SMTP_FROM"), portalEnv("SMTP_FROM_NAME", "Portal WiFi"));

        $mail->addAddress($correo, $nombre);

        $mail->isHTML(true);

        $mail->Subject = '📶 Confirma tu acceso a la red WiFi';

	$link = BASE_URL . "/validar.php?token=" . urlencode($token);

        $mail->Body = "

        <div style='
            max-width:650px;
            margin:auto;
            font-family:Arial,Helvetica,sans-serif;
            background:#ffffff;
            border-radius:12px;
            overflow:hidden;
            box-shadow:0 5px 20px rgba(0,0,0,.15);
        '>

            <div style='
                background:#0d6efd;
                color:white;
                padding:30px;
                text-align:center;
            '>

                <h1 style='margin:0;'>
                    📶 Portal WiFi
                </h1>

                <p style='margin-top:10px;font-size:18px;'>

                    Bienvenido a nuestra red

                </p>

            </div>

            <div style='padding:35px;'>

                <h2 style='color:#0d6efd;'>

                    ¡Hola, $nombre! 👋

                </h2>

                <p style='font-size:16px;color:#444;'>

                    Gracias por registrarte para acceder a nuestra red WiFi.

                </p>

                <p style='font-size:16px;color:#444;'>

                    Para garantizar la seguridad de nuestros usuarios,
                    necesitamos confirmar que este correo electrónico
                    realmente te pertenece.

                </p>

                <div style='text-align:center;margin:40px 0;'>

                    <a
                        href='$link'
                        style='
                            background:#0d6efd;
                            color:white;
                            text-decoration:none;
                            padding:16px 35px;
                            border-radius:8px;
                            font-size:18px;
                            font-weight:bold;
                            display:inline-block;
                        '>

                        ✅ Validar mi correo

                    </a>

                </div>

                <p style='color:#666;'>

                    Una vez validado tu correo,
                    el acceso a Internet será habilitado automáticamente.

                </p>

                <hr style='margin:30px 0;'>

                <p style='font-size:13px;color:#888;'>

                    Si el botón anterior no funciona,
                    copia y pega el siguiente enlace en tu navegador:

                </p>

                <p style='
                    word-break:break-all;
                    color:#0d6efd;
                    font-size:13px;
                '>

                    $link

                </p>

            </div>

            <div style='
                background:#f5f5f5;
                padding:20px;
                text-align:center;
                color:#666;
                font-size:13px;
            '>

                📍 Portal WiFi<br>

                Gracias por utilizar nuestros servicios.<br><br>

                <strong>Este es un correo automático, por favor no responder.</strong>

            </div>

        </div>

        ";

        $mail->send();

        return true;

    }catch(Exception $e){

        return false;

    }

}
