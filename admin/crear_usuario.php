
<?php
require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"]);
    $usuario = trim($_POST["usuario"]);
    $password = $_POST["password"];

    if ($nombre === "" || $usuario === "" || $password === "") {
        $mensaje = "Completa todos los campos.";
    } elseif (strlen($password) < 8) {
        $mensaje = "La contraseña debe tener al menos 8 caracteres.";
    } else {

        // Comprobar si el usuario ya existe
        $consulta = $conn->prepare(
            "SELECT id_usuario FROM usuarios WHERE usuario = ?"
        );
        $consulta->bind_param("s", $usuario);
        $consulta->execute();
        $resultado = $consulta->get_result();

        if ($resultado->num_rows > 0) {
            $mensaje = "Ese nombre de usuario ya está registrado.";
        } else {

            // Cifrar la contraseña
            $password_seguro = password_hash($password, PASSWORD_DEFAULT);

            $insertar = $conn->prepare(
                "INSERT INTO usuarios (nombre, usuario, password)
                 VALUES (?, ?, ?)"
            );

            $insertar->bind_param(
                "sss",
                $nombre,
                $usuario,
                $password_seguro
            );

            if ($insertar->execute()) {
                $mensaje = "Usuario administrador creado correctamente.";
            } else {
                $mensaje = "Ocurrió un error al crear el usuario.";
            }

            $insertar->close();
        }

        $consulta->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear administrador</title>
</head>
<body>

    <h2>Crear usuario administrador</h2>

    <p><?php echo htmlspecialchars($mensaje); ?></p>

    <form method="POST">
        <label>Nombre completo:</label><br>
        <input type="text" name="nombre" required><br><br>

        <label>Usuario:</label><br>
        <input type="text" name="usuario" required><br><br>

        <label>Contraseña:</label><br>
        <input type="password" name="password" minlength="8" required><br><br>

        <button type="submit">Crear usuario</button>
    </form>

</body>
</html>
