
<?php
require_once "../auth.php";
require_once "../conexion.php";

// Obtener el ID
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

// Buscar la imagen
$sql = "SELECT * FROM carrusel WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();
$imagen = $resultado->fetch_assoc();
$stmt->close();

if (!$imagen) {
    die("La imagen no existe.");
}

// Eliminar cuando se confirme
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $sql = "DELETE FROM carrusel WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        // Eliminar también el archivo de imagen
        $rutaImagen = "../../" . $imagen["imagen"];

        if (is_file($rutaImagen)) {
            unlink($rutaImagen);
        }

        header("Location: listar.php");
        exit;

    } else {
        $mensaje = "No se pudo eliminar la imagen.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Eliminar imagen</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.0/dist/css/tabler.min.css">
</head>

<body>
<div class="page">
    <div class="page-wrapper">

        <div class="page-header d-print-none">
            <div class="container-xl">
                <h2 class="page-title">Eliminar imagen del carrusel</h2>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">

                <div class="card">
                    <div class="card-body">

                        <?php if (!empty($mensaje)): ?>
                            <div class="alert alert-danger">
                                <?php echo htmlspecialchars($mensaje); ?>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <img
                                src="../../<?php echo htmlspecialchars($imagen['imagen']); ?>"
                                width="250"
                                alt="Imagen del carrusel">
                        </div>

                        <h3>
                            ¿Estás seguro de eliminar esta imagen?
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($imagen['texto']); ?>
                        </p>

                        <form method="POST">

                            <button type="submit" class="btn btn-danger">
                                Sí, eliminar
                            </button>

                            <a href="listar.php" class="btn btn-secondary">
                                Cancelar
                            </a>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
</body>
</html>
