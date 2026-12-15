
<?php
require_once "../auth.php";
require_once "../conexion.php";

// Obtener las imágenes del carrusel
$sql = "SELECT * FROM carrusel ORDER BY posicion ASC, id ASC";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrar carrusel</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.0/dist/css/tabler.min.css">
</head>

<body>
<div class="page">

    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row align-items-center">
                    <div class="col">
                        <h2 class="page-title">
                            Administrar carrusel
                        </h2>
                    </div>

                    <div class="col-auto">
                        <a href="registrar.php" class="btn btn-primary">
                            Agregar imagen
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">

                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Imagen</th>
                                    <th>Texto</th>
                                    <th>Enlace</th>
                                    <th>Posición</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if ($resultado && $resultado->num_rows > 0): ?>

                                    <?php while ($row = $resultado->fetch_assoc()): ?>

                                        <tr>
                                            <td>
                                                <?php echo $row['id']; ?>
                                            </td>

                                            <td>
                                                <img
                                                    src="../../<?php echo htmlspecialchars($row['imagen']); ?>"
                                                    width="120"
                                                    alt="Imagen del carrusel">
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($row['texto']); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($row['enlace']); ?>
                                            </td>

                                            <td>
                                                <?php echo $row['posicion']; ?>
                                            </td>

                                            <td>
                                                <?php if ($row['estado'] == 1): ?>
                                                    <span class="badge bg-success">
                                                        Visible
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">
                                                        Oculto
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <a href="editar.php?id=<?php echo $row['id']; ?>"
                                                   class="btn btn-sm btn-warning">
                                                    Editar
                                                </a>

                                                <a href="eliminar.php?id=<?php echo $row['id']; ?>"
                                                   class="btn btn-sm btn-danger">
                                                    Eliminar
                                                </a>
                                            </td>
                                        </tr>

                                    <?php endwhile; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="7" class="text-center">
                                            Todavía no hay imágenes registradas.
                                        </td>
                                    </tr>

                                <?php endif; ?>
                            </tbody>

                        </table>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="../index.php" class="btn btn-secondary">
                        Volver al panel
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
</body>
</html>
