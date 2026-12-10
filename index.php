<?php 

// Incluir conexión
require_once "admin/conexion.php";

// Inicializar variables
$search = "";

// Manejar búsqueda
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM info_casas WHERE titulo LIKE '%$search%' OR precio LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM info_casas";
}

$result = $conn->query($sql);

if (!$result) {
    die("Error ejecutando la consulta: " . $conn->error);
}


// Obtener las casas vendidas
$casas_vendidas = [];
$ventas_result = $conn->query("SELECT id_casa FROM clientes");
while ($row = $ventas_result->fetch_assoc()) {
    $casas_vendidas[] = $row['id_casa'];
}



?>



<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>bibloz.com | Venta de Inmuebles</title>

    <!-- Hoja de estilos -->
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

<!-- CONTENEDOR DEL ENCABEZADO Y MENÚ -->
<div class="top-container">

    <!-- ENCABEZADO -->
    <header class="header">

        <div class="logo">
            <img src="img/logo.png" alt="Logo bibloz.com">
            <h1>bibloz.com</h1>
        </div>

        <!-- Buscador -->
        <div class="search-bar">
         <form method="GET" action="#propiedades">
            <input
            type="search" name="search"
            placeholder="Buscar por título o precio..."
            value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
            
            <button type="submit">
                <img src="img/lupa.png" alt="Buscar">
            </button>

         </form>
        </div>
     <!-- modo dia y noche -->
        <button type="button" id="btn-tema" class="boton-modo">☀️ Modo día</button>

    </header>

    <!-- MENÚ DE NAVEGACIÓN -->
    <nav class="navbar">
        <ul>
            <li><a href="index.php" class="active">Inicio</a></li>
            <li><a href="#casas">Casas</a></li>
            <li><a href="#propiedades">Propiedades</a></li>
            <li><a href="#nosotros">Nosotros</a></li>
            <li><a href="#contacto">Contacto</a></li>
        </ul>
    </nav>

</div>

    <!-- =====================================
         3. BANNER PRINCIPAL / CARRUSEL
    ====================================== -->
    <section class="hero">

        <a id="image-link" href="index.php">

            <div class="hero-overlay">

                
                

            </div>

            <img id="image1" src="img/1.jpg" alt="Casa moderna">

            <img id="image2" src="img/2.jpg"
                 class="hidden" alt="Casa en venta">

        </a>

    </section>



<!-- =====================================
     4. SECCIÓN DE PROPIEDADES DESTACADAS
====================================== -->

    <main>

    <section class="properties" id="propiedades">

        <div class="section-title">
            <h2>Ofertas</h2>
            <p>Conoce algunas de nuestras mejores opciones.</p>
        </div>

        <div class="properties-container">

            <?php if ($result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()):

                    // Comprobar si la propiedad está vendida
                    $vendido = ((int)$row['estado'] === 0);

                ?>

                    <!-- Tarjeta de propiedad -->
                    <article class="property-card" id="casas">

                        <div class="property-image">

                            <?php if (!$vendido): ?>

                                <a href="casas.php?id=<?php echo (int)$row['id']; ?>">

                                    <img
                                        src="<?php echo htmlspecialchars($row['imagen']); ?>"
                                        alt="<?php echo htmlspecialchars($row['titulo']); ?>"
                                    >

                                </a>

                            <?php else: ?>

                                <img
                                    src="<?php echo htmlspecialchars($row['imagen']); ?>"
                                    alt="Casa vendida"
                                >

                                <span class="sold-stamp">VENDIDO</span>

                            <?php endif; ?>

                        </div>

                        <div class="property-info">

                            <h3>
                                <?php echo htmlspecialchars($row['titulo']); ?>
                            </h3>

                            <h3>
                                Precio: $ <?php echo number_format($row['precio'], 2); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($row['descripcion']); ?>
                            </p>

                            <div class="buttons">

                                <?php if ($vendido): ?>

                                    <button class="property-button btn-disabled" disabled>
                                        Vendido
                                    </button>

                                <?php else: ?>

                                    <a
                                        href="casas.php?id=<?php echo (int)$row['id']; ?>"
                                        class="property-button"
                                    >
                                        Ver detalles
                                    </a>

                                <?php endif; ?>

                            </div>

                        </div>

                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <p>
                    No se encontraron propiedades para la búsqueda
                    "<?php echo htmlspecialchars($search); ?>"
                </p>

            <?php endif; ?>

        </div>

    </section>



        <!-- =====================================
             5. SECCIÓN SOBRE NOSOTROS
        ====================================== -->
        <section class="about" id="nosotros">

            <h2>Sobre bibloz.com</h2>

            <p>
                En bibloz.com ofrecemos un espacio para encontrar
                propiedades inmobiliarias, facilitando la búsqueda
                de casas y otros inmuebles mediante información
                organizada y accesible.
            </p>

        </section>

    </main>


    <!-- =====================================
         6. PIE DE PÁGINA (FOOTER)
    ====================================== -->
    <footer class="footer" id="contacto">

        <div class="footer-container">

            <!-- Información de la empresa -->
            <div class="footer-section">

                <h3>bibloz.com</h3>

                <p>
                    Tu espacio para encontrar la propiedad
                    que estás buscando.
                </p>

            </div>


            <!-- Enlaces rápidos -->
            <div class="footer-section">

                <h3>Enlaces rápidos</h3>

                <ul>
                    <li><a href="index.html">Inicio</a></li>
                    <li><a href="#casas">Casas</a></li>
                    <li><a href="#propiedades">Propiedades</a></li>
                    <li><a href="#nosotros">Nosotros</a></li>
                </ul>

            </div>


            <!-- Información de contacto -->
            <div class="footer-section">

                <h3>Contacto</h3>

                <p>Correo: contacto@redcat.com</p>
                <p>Teléfono: +591 00000000</p>
                <p>Ubicación: Bolivia</p>

            </div>


        </div>

        <!-- Derechos reservados -->
        <div class="footer-bottom">

            <p>
                &copy; 2026 bibloz.com
                Todos los derechos reservados.
            </p>

        </div>

    </footer>


    <!-- =====================================
         7. JAVASCRIPT DEL CARRUSEL
    ====================================== -->
    <script>

        const images = [
            {
                src: "img/1.jpg",
                link: "index.php",
                text: "Casa Moderna y Espaciosa"
            },
            {
                src: "img/2.jpg",
                link: "index.php",
                text: "Encuentra tu nuevo hogar"
            }
        ];

        let currentIndex = 0;

        const image1 = document.getElementById("image1");
        const image2 = document.getElementById("image2");

        const imageLink = document.getElementById("image-link");
        const imageText = document.getElementById("image-text");

        const imageElements = [image1, image2];

        setInterval(() => {

            currentIndex = (currentIndex + 1) % images.length;

            imageElements[0].classList.toggle("hidden");
            imageElements[1].classList.toggle("hidden");

            imageLink.href = images[currentIndex].link;

            imageText.textContent = images[currentIndex].text;

        }, 9000);

    </script>

      <!-- El script va al FINAL, justo antes de cerrar el body:
       así el navegador ya leyó todo el HTML y querySelector
       sí encuentra los botones. Si lo pones arriba, no los halla. -->
  <script src="script.js"></script>

</body>
</html>
