
<?php
require_once __DIR__ . "/../auth.php";
require_once "../conexion.php";

$mensaje = "";

// Obtener el ID de la propiedad
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("Identificador de propiedad no válido.");
}

// Consultar la propiedad
$sql = "SELECT * FROM info_casas WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    die("La propiedad no existe.");
}

$propiedad = $resultado->fetch_assoc();

$stmt->close();


// Comprobar si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Obtener los datos
    $titulo = trim($_POST['titulo']);
    $precio = $_POST['precio'];
    $descripcion = trim($_POST['descripcion']);
    $estado = $_POST['estado'];

    // Mantener la imagen actual
    $imagen = $propiedad['imagen'];

    if ($titulo == "" || !is_numeric($precio) || $precio < 0 || !in_array($estado, ['0', '1'], true)) {

        $mensaje = "Verifica los datos ingresados.";

    } else {

        // Comprobar si se seleccionó una nueva imagen
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {

                $mensaje = "Ocurrió un error al subir la fotografía.";

            } else {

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

                } else {

                    // Generar un nombre único
                    $extension = $tipos_permitidos[$tipo];
                    $nombre_imagen = uniqid('casa_') . '.' . $extension;

                    // Guardar en la carpeta img
                    $carpeta_imagenes = "../../img/";
                    $ruta_destino = $carpeta_imagenes . $nombre_imagen;

                    if (move_uploaded_file($nombre_temporal, $ruta_destino)) {

                        $imagen = "img/" . $nombre_imagen;

                    } else {

                        $mensaje = "No se pudo guardar la nueva fotografía.";

                    }

                }

            }

        }

        // Actualizar si no hubo errores
        if ($mensaje == "") {

            $sql = "UPDATE info_casas
                    SET imagen = ?, titulo = ?, precio = ?,
                        descripcion = ?, estado = ?
                    WHERE id = ?";

            $stmt = $conn->prepare($sql);

            $precio = (float)$precio;
            $estado = (int)$estado;

            $stmt->bind_param(
                "ssdsii",
                $imagen,
                $titulo,
                $precio,
                $descripcion,
                $estado,
                $id
            );

            if ($stmt->execute()) {

                header("Location: listar.php");
                exit();

            } else {

                $mensaje = "Error al actualizar: " . $conn->error;

            }

            $stmt->close();

        }

    }

    // Mantener los datos ingresados si hubo algún error
    $propiedad['titulo'] = $titulo;
    $propiedad['precio'] = $precio;
    $propiedad['descripcion'] = $descripcion;
    $propiedad['estado'] = $estado;
    $propiedad['imagen'] = $imagen;

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Editar propiedad | bibloz.com</title>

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
                    Editar propiedad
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
                                    Modificar datos de la propiedad
                                </h3>
                            </div>

                            <div class="card-body">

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
                                            value="<?php echo htmlspecialchars($propiedad['titulo']); ?>"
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
                                            value="<?php echo htmlspecialchars((string)$propiedad['precio']); ?>"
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
                                        ><?php echo htmlspecialchars($propiedad['descripcion']); ?></textarea>

                                    </div>


                                    <!-- Imagen actual -->
                                    <div class="mb-3">

                                        <label class="form-label">
                                            Fotografía actual
                                        </label>

                                        <div class="mb-2">

                                            <img
                                                src="../../<?php echo htmlspecialchars($propiedad['imagen']); ?>"
                                                alt="Fotografía actual"
                                                width="180"
                                                style="border-radius:8px; object-fit:cover;"
                                            >

                                        </div>

                                        <label class="form-label">
                                            Seleccionar nueva fotografía (opcional)
                                        </label>

                                        <input
                                            type="file"
                                            name="imagen"
                                            class="form-control"
                                            accept="image/jpeg,image/png,image/webp"
                                        >

                                        <small class="form-hint">
                                            Si no seleccionas otra imagen, se conservará la actual.
                                        </small>

                                    </div>


                                    <!-- Estado -->
                                    <div class="mb-3">

                                        <label class="form-label">
                                            Estado de la propiedad
                                        </label>

                                        <select name="estado" class="form-select" required>

                                            <option value="1"
                                                <?php echo ((int)$propiedad['estado'] === 1) ? 'selected' : ''; ?>>
                                                Disponible
                                            </option>

                                            <option value="0"
                                                <?php echo ((int)$propiedad['estado'] === 0) ? 'selected' : ''; ?>>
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
                                            Guardar cambios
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
