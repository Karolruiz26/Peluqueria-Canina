<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "peluqueria_caanina";

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

mysqli_set_charset($conexion, "utf8mb4"); // Para que tu "ñ" siga viva
?>