<?php
session_start();

// Evitar mostrar páginas privadas desde la caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Eliminar todas las variables de sesión
$_SESSION = array();

// Destruir la sesión
session_destroy();

// Regresar al login
header("Location: login.php");
exit;
?>
