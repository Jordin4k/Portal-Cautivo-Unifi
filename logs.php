<?php

function escribirLog($mensaje)
{
    $fecha = date('Y-m-d H:i:s');

    file_put_contents(
        LOG_FILE,
        "[$fecha] $mensaje" . PHP_EOL,
        FILE_APPEND
    );
}