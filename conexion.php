<?php

require_once __DIR__ . "/config.php";

$host = portalEnv("DB_HOST", "localhost");
$usuario = portalEnv("DB_USER");
$password = portalEnv("DB_PASSWORD");
$baseDatos = portalEnv("DB_NAME");

$conexion = new mysqli($host, $usuario, $password, $baseDatos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
