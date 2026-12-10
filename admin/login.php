
<?php
session_start();

// Evitar guardar el login en caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Si ya inició sesión, enviarlo al panel
if (isset($_SESSION["id_usuario"])) {
    header("Location: index.php");
    exit;
}

require_once "conexion.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = trim($_POST["usuario"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM usuarios
            WHERE usuario = ? AND estado = 1 LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {

        $datos = $resultado->fetch_assoc();

        if (password_verify($password, $datos["password"])) {

            // Crear una nueva identificación de sesión
            session_regenerate_id(true);

            $_SESSION["id_usuario"] = $datos["id_usuario"];
            $_SESSION["nombre"] = $datos["nombre"];
            $_SESSION["usuario"] = $datos["usuario"];

            header("Location: index.php");
            exit;

        } else {
            $error = "Usuario o contraseña incorrectos.";
        }

    } else {
        $error = "Usuario o contraseña incorrectos.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión | bibloz.com</title>

    <link rel="stylesheet" href="../css/login.css">
</head>

<body>

    <div class="login-container">

        <div class="login-logo">
            <h1>BLI <span>BLOZ</span></h1>
            <p>Panel administrativo</p>
        </div>

        <div class="login-form">

            <h2>Iniciar sesión</h2>
            <p class="subtitulo">Ingresa tus datos para continuar</p>

            <?php if ($error !== ""): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="form-group">
                    <label for="usuario">Usuario</label>
                    <input
                        type="text"
                        id="usuario"
                        name="usuario"
                        placeholder="Ingresa tu usuario"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Ingresa tu contraseña"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    Ingresar al panel
                </button>

            </form>

            <a href="../index.php" class="back-link">
                Volver al sitio web
            </a>

        </div>

        <div class="login-footer">
            © <?php echo date("Y"); ?> bibloz.com
        </div>

    </div>

</body>
</html>
