<?php
require_once __DIR__ . "/../auth.php";
require_once "../conexion.php";

// Consultar clientes y sus propiedades relacionadas
$sql = "SELECT
            c.id_cliente,
            c.nombre,
            c.telefono,
            c.fecha_registro,
            c.id_casa,
            i.titulo AS propiedad
        FROM clientes c
        LEFT JOIN info_casas i ON c.id_casa = i.id
        ORDER BY c.id_cliente DESC";

$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar clientes</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.0/dist/css/tabler.min.css">
</head>

<body>

<div class="page">
    <div class="page-wrapper">

        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row align-items-center">
                    <div class="col">
                        <h2 class="page-title">Administrar clientes</h2>
                        <div class="text-secondary mt-1">
                            Listado de clientes registrados
                        </div>
                    </div>

                    <div class="col-auto">
                        <a href="registrar.php" class="btn btn-primary">
                            Registrar cliente
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Clientes registrados</h3>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">

                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Teléfono</th>
                                    <th>Propiedad</th>
                                    <th>Fecha de registro</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if ($resultado && $resultado->num_rows > 0): ?>

                                    <?php while ($row = $resultado->fetch_assoc()): ?>

                                        <tr>
                                            <td>
                                                <?php echo (int)$row['id_cliente']; ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($row['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($row['telefono'], ENT_QUOTES, 'UTF-8'); ?>
                                            </td>

                                            <td>
                                                <?php
                                                if ($row['propiedad'] !== null) {
                                                    echo htmlspecialchars($row['propiedad'], ENT_QUOTES, 'UTF-8');
                                                } else {
                                                    echo "Sin propiedad relacionada";
                                                }
                                                ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($row['fecha_registro'], ENT_QUOTES, 'UTF-8'); ?>
                                            </td>
                                        </tr>

                                    <?php endwhile; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="5" class="text-center">
                                            No hay clientes registrados.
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
