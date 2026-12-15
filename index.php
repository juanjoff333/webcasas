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


// Obtener las imágenes visibles del carrusel
$sqlCarrusel = "SELECT imagen, texto, enlace
                FROM carrusel
                WHERE estado = 1
                ORDER BY posicion ASC, id ASC";

$resultadoCarrusel = $conn->query($sqlCarrusel);

$imagenes = [];

if ($resultadoCarrusel) {
    while ($fila = $resultadoCarrusel->fetch_assoc()) {
        $imagenes[] = $fila;
    }
}


?>



<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>bibloz.com | Venta de Productos</title>

    <!-- Icono de la pestaña -->
    <link rel="icon" type="image/png" href="img/logo.png">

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
            <li><a href="#propiedades">Productos</a></li>
            <li><a href="#nosotros">Nosotros</a></li>
            <li><a href="#contacto">Contacto</a></li>
        </ul>
    </nav>

</div>

    <!-- =====================================
         3. BANNER PRINCIPAL / CARRUSEL
    ====================================== -->

<section class="hero">

    <?php if (count($imagenes) > 0): ?>

        <a id="image-link"
           href="<?php echo htmlspecialchars($imagenes[0]['enlace']); ?>">

            <div class="hero-overlay">
                <h2 id="image-text">
                    <?php echo htmlspecialchars($imagenes[0]['texto']); ?>
                </h2>
            </div>

            <img
                id="image1"
                src="<?php echo htmlspecialchars($imagenes[0]['imagen']); ?>"
                alt="<?php echo htmlspecialchars($imagenes[0]['texto']); ?>">

            <img
                id="image2"
                src=""
                class="hidden"
                alt="Imagen del carrusel">

        </a>

    <?php else: ?>

        <div class="hero-overlay">
            <h2>No hay imágenes disponibles</h2>
        </div>

    <?php endif; ?>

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
                                Precio: Bs <?php echo number_format($row['precio'], 0, '.', ''); ?>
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
                bibloz.com es un lugar donde puedes encontrar lo
                que buscas, ofrecemos (bastantes) productos, compra el
                que tu quieras.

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
                    Tu espacio para encontrar los productos
                    que estás buscando.
                </p>

            </div>


            <!-- Enlaces rápidos -->
            <div class="footer-section">

                <h3>Enlaces rápidos</h3>

                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="#propiedades">Productos</a></li>
                    <li><a href="#nosotros">Nosotros</a></li>
                </ul>

            </div>


            <!-- Información de contacto -->
            <div class="footer-section">

                <h3>Contacto</h3>

                <p>Correo: biblozmail@gmail.com</p>
                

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


        const images = <?php echo json_encode(
            $imagenes,
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_HEX_TAG |
            JSON_HEX_APOS |
            JSON_HEX_AMP |
            JSON_HEX_QUOT
        ); ?>;

        if (images.length > 1) {

            let currentIndex = 0;
            let showingFirst = true;

            const image1 = document.getElementById("image1");
            const image2 = document.getElementById("image2");
            const imageLink = document.getElementById("image-link");
            const imageText = document.getElementById("image-text");

            setInterval(() => {

                currentIndex = (currentIndex + 1) % images.length;

                const siguiente = images[currentIndex];

                if (showingFirst) {

                    image2.src = siguiente.imagen;
                    image2.alt = siguiente.texto;

                    image2.classList.remove("hidden");
                    image1.classList.add("hidden");

                } else {

                    image1.src = siguiente.imagen;
                    image1.alt = siguiente.texto;

                    image1.classList.remove("hidden");
                    image2.classList.add("hidden");

                }

                imageLink.href = siguiente.enlace;
                imageText.textContent = siguiente.texto;

                showingFirst = !showingFirst;

            }, 9000);

        }


    </script>

      <!-- El script va al FINAL, justo antes de cerrar el body:
       así el navegador ya leyó todo el HTML y querySelector
       sí encuentra los botones. Si lo pones arriba, no los halla. -->
  <script src="script.js"></script>

</body>
</html>
