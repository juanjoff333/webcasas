
<?php
require_once "../auth.php";
require_once "../conexion.php";

$mensaje = "";

// Obtener el ID de la imagen
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

// Buscar la imagen registrada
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

// Actualizar los datos
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $texto = trim($_POST["texto"]);
    $enlace = trim($_POST["enlace"]);
    $posicion = (int) $_POST["posicion"];
    $estado = (int) $_POST["estado"];

    if ($enlace == "" || $posicion < 1 || !in_array($estado, [0, 1], true)) {
        $mensaje = "Completa todos los campos correctamente.";
    } else {

        $nuevaImagen = $imagen["imagen"];
        $archivoSubido = false;
        $rutaDestino = "";

        // Comprobar si se seleccionó una imagen nueva
        if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES["imagen"]["error"] !== UPLOAD_ERR_OK) {
                $mensaje = "Error al subir la imagen.";
            } else {

                $tipo = mime_content_type($_FILES["imagen"]["tmp_name"]);

                $extensiones = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                if (!isset($extensiones[$tipo])) {
                    $mensaje = "Solo se permiten imágenes JPG, PNG o WEBP.";
                } else {

                    $carpeta = "../../img/carrusel/";

                    if (!is_dir($carpeta)) {
                        mkdir($carpeta, 0755, true);
                    }

                    $nombreImagen = uniqid("banner_") . "." . $extensiones[$tipo];

                    $rutaDestino = $carpeta . $nombreImagen;
                    $nuevaImagen = "img/carrusel/" . $nombreImagen;

                    if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaDestino)) {
                        $archivoSubido = true;
                    } else {
                        $mensaje = "No se pudo subir la nueva imagen.";
                    }
                }
            }
        }

        if ($mensaje == "") {

            $sql = "UPDATE carrusel
                    SET imagen = ?, texto = ?, enlace = ?, posicion = ?, estado = ?
                    WHERE id = ?";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                "sssiii",
                $nuevaImagen,
                $texto,
                $enlace,
                $posicion,
                $estado,
                $id
            );

            if ($stmt->execute()) {

                // Eliminar la imagen anterior si se subió una nueva
                if ($archivoSubido) {
                    $rutaAnterior = "../../" . $imagen["imagen"];

                    if (is_file($rutaAnterior)) {
                        unlink($rutaAnterior);
                    }
                }

                header("Location: listar.php");
                exit;

            } else {

                // Si falla la actualización, eliminar la imagen nueva
                if ($archivoSubido && is_file($rutaDestino)) {
                    unlink($rutaDestino);
                }

                $mensaje = "Error al actualizar los datos.";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar imagen del carrusel</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.0/dist/css/tabler.min.css">
</head>

<body>
<div class="page">
    <div class="page-wrapper">

        <div class="page-header d-print-none">
            <div class="container-xl">
                <h2 class="page-title">Editar imagen del carrusel</h2>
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
                                <label class="form-label">Imagen actual</label>
                                <br>
                                <img
                                    src="../../<?php echo htmlspecialchars($imagen['imagen']); ?>"
                                    width="200"
                                    alt="Imagen actual">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Cambiar imagen (opcional)</label>
                                <input type="file" name="imagen" class="form-control"
                                       accept=".jpg,.jpeg,.png,.webp">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Texto del carrusel</label>
                                <input type="text" name="texto" class="form-control"
                                       maxlength="255"
                                       value="<?php echo htmlspecialchars($imagen['texto']); ?>"
                                       >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Enlace</label>
                                <input type="text" name="enlace" class="form-control"
                                       value="<?php echo htmlspecialchars($imagen['enlace']); ?>"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Posición</label>
                                <input type="number" name="posicion" class="form-control"
                                       min="1"
                                       value="<?php echo (int)$imagen['posicion']; ?>"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Estado</label>
                                <select name="estado" class="form-select">
                                    <option value="1" <?php echo $imagen['estado'] == 1 ? 'selected' : ''; ?>>
                                        Visible
                                    </option>

                                    <option value="0" <?php echo $imagen['estado'] == 0 ? 'selected' : ''; ?>>
                                        Oculto
                                    </option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Guardar cambios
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
