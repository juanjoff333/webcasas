<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Evitar que el navegador guarde páginas privadas en caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Comprobar si existe una sesión iniciada
if (!isset($_SESSION["id_usuario"])) {
    header("Location: /webcasas/admin/login.php");
    exit;
}
?>
