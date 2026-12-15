
<?php
require_once "../auth.php";
require_once "../conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $texto = trim($_POST["texto"]);
    $enlace = trim($_POST["enlace"]);
    $posicion = (int) $_POST["posicion"];
    $estado = (int) $_POST["estado"];

    // Comprobar que se haya seleccionado una imagen
    if (!isset($_FILES["imagen"]) || $_FILES["imagen"]["error"] !== UPLOAD_ERR_OK) {
        $mensaje = "Debes seleccionar una imagen.";
    } elseif ($enlace == "" || $posicion < 1) {
        $mensaje = "Completa todos los campos correctamente.";
    } else {

        // Comprobar el tipo de imagen
        $tipo = mime_content_type($_FILES["imagen"]["tmp_name"]);

        $extensiones = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp"
        ];

        if (!isset($extensiones[$tipo])) {
            $mensaje = "Solo se permiten imágenes JPG, PNG o WEBP.";
        } else {

            // Carpeta donde se guardarán las imágenes
            $carpeta = "../../img/carrusel/";

            if (!is_dir($carpeta)) {
                mkdir($carpeta, 0755, true);
            }

            // Crear un nombre único para la imagen
            $nombreImagen = uniqid("banner_") . "." . $extensiones[$tipo];

            $rutaDestino = $carpeta . $nombreImagen;
            $rutaBD = "img/carrusel/" . $nombreImagen;

            if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaDestino)) {

                // Registrar los datos en la base de datos
                $sql = "INSERT INTO carrusel (imagen, texto, enlace, posicion, estado)
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssii", $rutaBD, $texto, $enlace, $posicion, $estado);

                if ($stmt->execute()) {
                    header("Location: listar.php");
                    exit;
                } else {
                    unlink($rutaDestino);
                    $mensaje = "Error al registrar la imagen.";
                }

                $stmt->close();

            } else {
                $mensaje = "No se pudo subir la imagen.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrar imagen del carrusel</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.0/dist/css/tabler.min.css">
</head>

<body>
<div class="page">
    <div class="page-wrapper">

        <div class="page-header d-print-none">
            <div class="container-xl">
                <h2 class="page-title">Registrar imagen del carrusel</h2>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">

                <div class="card">
                    <div class="card-body">

                        <?php if ($mensaje != ""): ?>
                            <div class="alert alert-danger">
                                <?php echo htmlspecialchars($mensaje); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label class="form-label">Seleccionar imagen</label>
                                <input type="file" name="imagen" class="form-control"
                                       accept=".jpg,.jpeg,.png,.webp" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Texto del carrusel</label>
                                <input type="text" name="texto" class="form-control"
                                       placeholder="Ejemplo: Encuentra tu nuevo hogar"
                                       maxlength="255">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Enlace</label>
                                <input type="text" name="enlace" class="form-control"
                                       value="index.php" required>
                                <small class="form-hint">
                                    Página a la que dirigirá al hacer clic en la imagen.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Posición</label>
                                <input type="number" name="posicion" class="form-control"
                                       value="1" min="1" required>
                                <small class="form-hint">
                                    Las imágenes se mostrarán según este número.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Estado</label>
                                <select name="estado" class="form-select">
                                    <option value="1">Visible</option>
                                    <option value="0">Oculto</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Guardar imagen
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
