<?php
// Requiere autenticacion
require_once "auth.php";

// Incluir conexión
require_once "conexion.php";

// Contar todas las propiedades
$sql_total = "SELECT COUNT(*) AS total FROM info_casas";
$resultado_total = $conn->query($sql_total);
$total = $resultado_total->fetch_assoc()['total'];

// Contar propiedades disponibles
$sql_disponibles = "SELECT COUNT(*) AS total FROM info_casas WHERE estado = 1";
$resultado_disponibles = $conn->query($sql_disponibles);
$disponibles = $resultado_disponibles->fetch_assoc()['total'];

// Contar propiedades vendidas
$sql_vendidas = "SELECT COUNT(*) AS total FROM info_casas WHERE estado = 0";
$resultado_vendidas = $conn->query($sql_vendidas);
$vendidas = $resultado_vendidas->fetch_assoc()['total'];

?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Panel administrativo | bibloz.com</title>

    <!-- Estilos de Tabler -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.0/dist/css/tabler.min.css">

</head>

<body>

<div class="page">

    <!-- MENÚ LATERAL -->
    <aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">

        <div class="container-fluid">

            <!-- Nombre del sistema -->
            <h1 class="navbar-brand navbar-brand-autodark">
                <a href="index.php" style="text-decoration: none; color: white;">
                    BIBLOZ
                </a>
            </h1>

            <!-- Opciones del menú -->
            <div class="collapse navbar-collapse show">

                <ul class="navbar-nav pt-lg-3">

                    <li class="nav-item active">
                        <a class="nav-link" href="index.php">
                            <span class="nav-link-icon">
                                <i class="ti ti-dashboard"></i>
                            </span>
                            <span class="nav-link-title">
                                Dashboard
                            </span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="propiedades/listar.php">
                            <span class="nav-link-icon">
                                <i class="ti ti-building"></i>
                            </span>
                            <span class="nav-link-title">
                                Propiedades
                            </span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="clientes/listar.php">
                            <span class="nav-link-icon">
                                <i class="ti ti-users"></i>
                            </span>
                            <span class="nav-link-title">
                                Clientes
                            </span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="propiedades/papelera.php">
                            <span class="nav-link-icon">
                                <i class="ti ti-logout"></i>
                            </span>
                            <span class="nav-link-title">
                                Papelera
                            </span>
                        </a>
                    </li>


                    <li class="nav-item">
                        <a class="nav-link" href="carrusel/listar.php">
                            <span class="nav-link-icon">
                                <i class="ti ti-photo"></i>
                            </span>
                            <span class="nav-link-title">
                                Carrusel
                            </span>
                        </a>
                    </li>


                    <li class="nav-item">
                        <a class="nav-link" href="cerrar_sesion.php">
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
                    Panel de administración
                </h2>

                <div class="navbar-nav flex-row order-md-last">

                    <span class="nav-link">
                        Administrador
                    </span>

                </div>

            </div>

        </header>


        <!-- CONTENIDO DEL DASHBOARD -->
        <div class="page-body">

            <div class="container-xl">

                <!-- Título -->
                <div class="page-header d-print-none mb-3">

                    <div>
                        <h2 class="page-title">
                            Dashboard
                        </h2>

                        <div class="text-secondary mt-1">
                            Bienvenido al panel administrativo de Red Cat.
                        </div>
                    </div>

                </div>


                <!-- TARJETAS DE ESTADÍSTICAS -->
                <div class="row row-cards">

                    <!-- Propiedades -->
                    <div class="col-sm-6 col-lg-4">

                        <div class="card">

                            <div class="card-body">

                                <div class="subheader">
                                    Propiedades registradas
                                </div>

                                <div class="h1 mb-3">
                                    <?php echo $total; ?>
                                </div>

                                <div class="text-secondary">
                                    Total de inmuebles
                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- Disponibles -->
                    <div class="col-sm-6 col-lg-4">

                        <div class="card">

                            <div class="card-body">

                                <div class="subheader">
                                    Propiedades disponibles
                                </div>

                                    <div class="h1 mb-3 text-success">
                                        <?php echo $disponibles; ?>
                                    </div>

                                <div class="text-secondary">
                                    Inmuebles disponibles para la venta
                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- Vendidas -->
                    <div class="col-sm-6 col-lg-4">

                        <div class="card">

                            <div class="card-body">

                                <div class="subheader">
                                    Propiedades vendidas
                                </div>

                                    <div class="h1 mb-3 text-danger">
                                        <?php echo $vendidas; ?>
                                    </div>

                                <div class="text-secondary">
                                    Inmuebles vendidos
                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- SECCIÓN DE ACCESOS -->
                    <div class="col-12">

                        <div class="card">

                            <div class="card-header">
                                <h3 class="card-title">
                                    Accesos rápidos
                                </h3>
                            </div>

                            <div class="card-body">

                                <div class="row g-3">

                                    <div class="col-md-6">

                                        <a href="propiedades/listar.php"
                                           class="btn btn-primary w-100">

                                            Gestionar propiedades

                                        </a>

                                    </div>

                                    <div class="col-md-6">

                                        <a href="clientes/listar.php"
                                           class="btn btn-outline-primary w-100">

                                            Gestionar clientes

                                        </a>

                                    </div>

                                </div>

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
