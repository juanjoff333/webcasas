<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "casas";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Comprobar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Configurar la codificación UTF-8 para manejar caracteres especiales
$conn->set_charset("utf8");

?>
