
<?php
require_once __DIR__ . "/../auth.php";
// Conectar con la base de datos
require_once "../conexion.php";

// Consultar todas las propiedades
$sql = "SELECT * FROM info_casas ORDER BY id DESC";
$resultado = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Propiedades | bibloz.com</title>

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
                        <a class="nav-link" href="../carrusel/listar.php">
                            <span class="nav-link-icon">
                                <i class="ti ti-photo"></i>
                            </span>
                            <span class="nav-link-title">
                                Carrusel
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
                    Administración de propiedades
                </h2>

                <div class="navbar-nav flex-row ms-auto">
                    <span class="nav-link">
                        Administrador
                    </span>
                </div>

            </div>

        </header>


        <!-- CONTENIDO -->
        <div class="page-body">

            <div class="container-xl">

                <!-- TÍTULO Y BOTÓN -->
                <div class="page-header d-print-none mb-3">

                    <div class="row align-items-center">

                        <div class="col">

                            <h2 class="page-title">
                                Propiedades registradas
                            </h2>

                            <div class="text-secondary mt-1">
                                Consulta y administra los inmuebles de Red Cat.
                            </div>

                        </div>

                        <div class="col-auto">

                            <a href="registrar.php" class="btn btn-primary">
                                <i class="ti ti-plus"></i>
                                Nueva propiedad
                            </a>

                        </div>

                    </div>

                </div>


                <!-- TABLA DE PROPIEDADES -->
                <div class="card">

                    <div class="table-responsive">

                        <table class="table table-vcenter card-table">

                            <thead>

                                <tr>
                                    <th>Imagen</th>
                                    <th>Título</th>
                                    <th>Precio</th>
                                    <th>Estado</th>
                                    <th class="text-center">Acciones</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php if ($resultado && $resultado->num_rows > 0): ?>

                                    <?php while ($row = $resultado->fetch_assoc()): ?>

                                        <tr>

                                            <!-- Imagen -->
                                            <td>
                                                <img
                                                    src="../../<?php echo htmlspecialchars($row['imagen'], ENT_QUOTES, 'UTF-8'); ?>"
                                                    alt="Propiedad"
                                                    width="90"
                                                    height="65"
                                                    style="object-fit:cover; border-radius:5px;"
                                                >
                                            </td>

                                            <!-- Título -->
                                            <td>
                                                <?php echo htmlspecialchars($row['titulo'], ENT_QUOTES, 'UTF-8'); ?>
                                            </td>

                                            <!-- Precio -->
                                            <td>
                                                Bs <?php echo number_format((float)$row['precio'], 0, '.', ''); ?>
                                            </td>

                                            <!-- Estado -->
                                            <td>

                                                <?php if ((int)$row['estado'] === 1): ?>

                                                    <span class="badge bg-success text-white">
                                                        Disponible
                                                    </span>

                                                <?php else: ?>

                                                    <span class="badge bg-danger text-white">
                                                        Vendido
                                                    </span>

                                                <?php endif; ?>

                                            </td>

                                            <!-- Acciones -->
                                            <td class="text-center">

                                                <a
                                                    href="editar.php?id=<?php echo (int)$row['id']; ?>"
                                                    class="btn btn-sm btn-outline-primary"
                                                >
                                                    <i class="ti ti-edit"></i>
                                                    Editar
                                                </a>

                                                <a
                                                    href="eliminar.php?id=<?php echo (int)$row['id']; ?>"
                                                    class="btn btn-sm btn-outline-danger"
                                                >
                                                    <i class="ti ti-trash"></i>
                                                    Eliminar
                                                </a>

                                            </td>

                                        </tr>

                                    <?php endwhile; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="5" class="text-center text-secondary py-4">
                                            No hay propiedades registradas.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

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
