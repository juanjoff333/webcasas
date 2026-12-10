
<?php
require_once __DIR__ . "/../auth.php";
// Conectar con la base de datos
require_once "../conexion.php";

$mensaje = "";

// Comprobar si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Obtener los datos del formulario
    $titulo = trim($_POST['titulo']);
    $precio = $_POST['precio'];
    $descripcion = trim($_POST['descripcion']);
    $estado = $_POST['estado'];

    // Comprobar que se seleccionó una imagen
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {

        // Obtener la extensión del archivo
        $nombre_temporal = $_FILES['imagen']['tmp_name'];

        // Comprobar el tipo de imagen
        $tipo = mime_content_type($nombre_temporal);

        $tipos_permitidos = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($tipos_permitidos[$tipo])) {

            $mensaje = "Solo se permiten imágenes JPG, PNG o WEBP.";

        } elseif ($titulo == "" || !is_numeric($precio) || $precio < 0) {

            $mensaje = "Verifica el título y el precio.";

        } else {

            // Crear un nombre único para la imagen
            $extension = $tipos_permitidos[$tipo];
            $nombre_imagen = uniqid('casa_') . '.' . $extension;

            // Ruta donde se guardará la imagen
            $carpeta_imagenes = "../../img/";

            $ruta_destino = $carpeta_imagenes . $nombre_imagen;

            // Mover la imagen a la carpeta img
            if (move_uploaded_file($nombre_temporal, $ruta_destino)) {

                // Guardar la ruta de la imagen en la base de datos
                $imagen = "img/" . $nombre_imagen;

                // Insertar los datos en info_casas
                $sql = "INSERT INTO info_casas
                        (imagen, titulo, precio, descripcion, estado)
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

                $precio = (float)$precio;
                $estado = (int)$estado;

                $stmt->bind_param(
                    "ssdsi",
                    $imagen,
                    $titulo,
                    $precio,
                    $descripcion,
                    $estado
                );

                if ($stmt->execute()) {

                    header("Location: listar.php");
                    exit();

                } else {

                    $mensaje = "Error al guardar la propiedad: " . $conn->error;

                    // Eliminar la imagen si no se guardaron los datos
                    unlink($ruta_destino);

                }

                $stmt->close();

            } else {

                $mensaje = "No se pudo subir la fotografía.";

            }

        }

    } else {

        $mensaje = "Debes seleccionar una fotografía.";

    }

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Registrar propiedad | bibloz.com</title>

    <!-- Estilos de Tabler -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.0/dist/css/tabler.min.css">

</head>

<body>

<div class="page">

    <!-- MENÚ LATERAL -->
    <aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">

        <div class="container-fluid">

            <h1 class="navbar-brand navbar-brand-autodark">
                <a href="../index.php" style="color:white; text-decoration:none;">
                    BIBLOZ
                </a>
            </h1>

            <div class="collapse navbar-collapse show">

                <ul class="navbar-nav pt-lg-3">

                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">
                            <span class="nav-link-icon">
                                <i class="ti ti-dashboard"></i>
                            </span>
                            <span class="nav-link-title">
                                Dashboard
                            </span>
                        </a>
                    </li>

                    <li class="nav-item active">
                        <a class="nav-link" href="listar.php">
                            <span class="nav-link-icon">
                                <i class="ti ti-building"></i>
                            </span>
                            <span class="nav-link-title">
                                Propiedades
                            </span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../clientes/listar.php">
                            <span class="nav-link-icon">
                                <i class="ti ti-users"></i>
                            </span>
                            <span class="nav-link-title">
                                Clientes
                            </span>
                        </a>
                    </li>


                    <li class="nav-item">
                        <a class="nav-link" href="papelera.php">
                            <span class="nav-link-icon">
                                <i class="ti ti-logout"></i>
                            </span>
                            <span class="nav-link-title">
                                Papelera
                            </span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../cerrar_sesion.php">
                            <span class="nav-link-icon">
                                <i class="ti ti-logout"></i>
                            </span>
                            <span class="nav-link-title">
                                Cerrar sesión
                            </span>
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </aside>


    <!-- CONTENIDO PRINCIPAL -->
    <div class="page-wrapper">

        <!-- ENCABEZADO -->
        <header class="navbar navbar-expand-md d-print-none">

            <div class="container-xl">

                <h2 class="navbar-brand mb-0">
                    Registrar propiedad
                </h2>

            </div>

        </header>


        <!-- FORMULARIO -->
        <div class="page-body">

            <div class="container-xl">

                <div class="row row-cards">

                    <div class="col-md-8 col-lg-7 mx-auto">

                        <div class="card">

                            <div class="card-header">
                                <h3 class="card-title">
                                    Datos de la propiedad
                                </h3>
                            </div>

                            <div class="card-body">

                                <!-- Mensajes de error -->
                                <?php if ($mensaje != ""): ?>

                                    <div class="alert alert-danger">
                                        <?php echo htmlspecialchars($mensaje); ?>
                                    </div>

                                <?php endif; ?>


                                <form method="POST" enctype="multipart/form-data">

                                    <!-- Título -->
                                    <div class="mb-3">

                                        <label class="form-label">
                                            Título de la propiedad
                                        </label>

                                        <input
                                            type="text"
                                            name="titulo"
                                            class="form-control"
                                            placeholder="Ej. Casa en el centro"
                                            required
                                        >

                                    </div>


                                    <!-- Precio -->
                                    <div class="mb-3">

                                        <label class="form-label">
                                            Precio (Bs)
                                        </label>

                                        <input
                                            type="number"
                                            name="precio"
                                            class="form-control"
                                            min="0"
                                            step="0.01"
                                            placeholder="Ej. 85000"
                                            required
                                        >

                                    </div>


                                    <!-- Descripción -->
                                    <div class="mb-3">

                                        <label class="form-label">
                                            Descripción
                                        </label>

                                        <textarea
                                            name="descripcion"
                                            class="form-control"
                                            rows="4"
                                            placeholder="Describe las características de la propiedad..."
                                        ></textarea>

                                    </div>


                                    <!-- Imagen -->
                                    <div class="mb-3">

                                        <label class="form-label">
                                            Fotografía de la propiedad
                                        </label>

                                        <input
                                            type="file"
                                            name="imagen"
                                            class="form-control"
                                            accept="image/jpeg,image/png,image/webp"
                                            required
                                        >

                                        <small class="form-hint">
                                            Formatos permitidos: JPG, PNG y WEBP.
                                        </small>

                                    </div>


                                    <!-- Estado -->
                                    <div class="mb-3">

                                        <label class="form-label">
                                            Estado de la propiedad
                                        </label>

                                        <select name="estado" class="form-select" required>

                                            <option value="1">
                                                Disponible
                                            </option>

                                            <option value="0">
                                                Vendido
                                            </option>

                                        </select>

                                    </div>


                                    <!-- Botones -->
                                    <div class="d-flex justify-content-end gap-2">

                                        <a href="listar.php" class="btn btn-outline-secondary">
                                            Cancelar
                                        </a>

                                        <button type="submit" class="btn btn-primary">
                                            <i class="ti ti-device-floppy"></i>
                                            Guardar propiedad
                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- PIE DE PÁGINA -->
        <footer class="footer footer-transparent d-print-none">

            <div class="container-xl">

                <div class="text-center text-secondary">
                    bibloz.com © 2026 - Panel administrativo
                </div>

            </div>

        </footer>

    </div>

</div>


<!-- JavaScript de Tabler -->
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.0/dist/js/tabler.min.js"></script>

</body>
</html>
