<?php
require_once "admin/conexion.php";

// Obtener el ID de la propiedad
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = isset($_POST['id_casa']) ? (int)$_POST['id_casa'] : 0;
}

// Buscar la propiedad seleccionada
$sql = "SELECT * FROM info_casas WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$propiedad = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Verificar que la propiedad exista
if (!$propiedad) {
    die("La propiedad solicitada no existe.");
}

$mensaje = "";
$registro_exitoso = false;

// Registrar al interesado
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST['nombre'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');

    // Validar que la propiedad siga disponible
    if ((int)$propiedad['estado'] !== 1) {

        $mensaje = "Esta propiedad ya no se encuentra disponible.";

    } elseif ($nombre === "" || $telefono === "") {

        $mensaje = "Por favor, complete todos los campos.";

    } elseif (strlen($nombre) < 3 || strlen($nombre) > 100) {

        $mensaje = "El nombre debe tener entre 3 y 100 caracteres.";

    } elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $telefono)) {

        $mensaje = "Ingrese un número de celular válido.";

    } else {

        // Guardar el cliente vinculado con la propiedad
        $sql_insertar = "INSERT INTO clientes
            (nombre, telefono, id_casa, fecha_registro)
            VALUES (?, ?, ?, NOW())";

        $stmt_insertar = $conn->prepare($sql_insertar);
        $stmt_insertar->bind_param("ssi", $nombre, $telefono, $id);

        if ($stmt_insertar->execute()) {
            $registro_exitoso = true;
        } else {
            $mensaje = "No se pudieron enviar sus datos. Intente nuevamente.";
        }

        $stmt_insertar->close();
    }
}

$search = "";
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Red Cat | Detalles de la propiedad</title>

    <!-- Estilos de la página principal -->
    <link rel="stylesheet" href="css/styles.css">

    <!-- Estilos de los detalles -->
    <link rel="stylesheet" href="css/casas.css">
</head>

<body>

<!-- =====================================
     ENCABEZADO Y MENÚ
====================================== -->

<div class="top-container">

    <header class="header">

        <div class="logo">
            <img src="img/logo.png" alt="Logo Red Cat">
            <h1>Red Cat</h1>
        </div>

        <div class="search-bar">
            <form method="GET" action="index.php#propiedades">

                <input
                    type="search"
                    name="search"
                    placeholder="Buscar por título o precio..."
                >

                <button type="submit">
                    <img src="img/lupa.png" alt="Buscar">
                </button>

            </form>
        </div>

        <button type="button" id="btn-tema" class="boton-modo">
            ☀️ Modo día
        </button>

    </header>

    <nav class="navbar">
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="index.php#casas">Casas</a></li>
            <li><a href="index.php#propiedades">Propiedades</a></li>
            <li><a href="index.php#nosotros">Nosotros</a></li>
            <li><a href="index.php#contacto">Contacto</a></li>
        </ul>
    </nav>

</div>


<!-- =====================================
     DETALLES DE LA PROPIEDAD
====================================== -->

<main class="details-main">

    <section class="details-container">

        <div class="details-title">
            <h2>Detalles de la propiedad</h2>
            <p>Conoce más información sobre este inmueble.</p>
        </div>

        <div class="details-card">

            <!-- Imagen de la propiedad -->

            <div class="details-image">

                <img
                    src="<?php echo htmlspecialchars($propiedad['imagen'], ENT_QUOTES, 'UTF-8'); ?>"
                    alt="<?php echo htmlspecialchars($propiedad['titulo'], ENT_QUOTES, 'UTF-8'); ?>"
                >

            </div>


            <!-- Información de la propiedad -->

            <div class="details-info">

                <h2>
                    <?php echo htmlspecialchars($propiedad['titulo'], ENT_QUOTES, 'UTF-8'); ?>
                </h2>

                <h3>
                    Precio: $ <?php echo number_format($propiedad['precio'], 2); ?>
                </h3>

                <p>
                    <?php echo nl2br(htmlspecialchars($propiedad['descripcion'], ENT_QUOTES, 'UTF-8')); ?>
                </p>

                <?php if ((int)$propiedad['estado'] === 1): ?>

                    <span class="available-label">
                        Propiedad disponible
                    </span>

                <?php else: ?>

                    <span class="sold-label">
                        Propiedad vendida
                    </span>

                <?php endif; ?>

            </div>

        </div>


        <!-- =====================================
             INSTRUCCIONES PARA EL INTERESADO
        ====================================== -->

        <div class="instructions-box">

            <h2>¿Cómo solicitar información sobre esta propiedad?</h2>

            <div class="instruction-item">
                <span>1</span>
                <p>
                    <strong>Conozca la propiedad:</strong>
                    Revise las fotografías, el precio y las características
                    del inmueble para conocer sus principales detalles.
                </p>
            </div>

            <div class="instruction-item">
                <span>2</span>
                <p>
                    <strong>Proporcione sus datos:</strong>
                    Complete el formulario con su nombre y número de celular
                    para que nuestro equipo pueda comunicarse con usted.
                </p>
            </div>

            <div class="instruction-item">
                <span>3</span>
                <p>
                    <strong>Envíe su solicitud:</strong>
                    Presione el botón "Enviar solicitud" para registrar
                    sus datos junto con la propiedad de su interés.
                </p>
            </div>

            <div class="instruction-item">
                <span>4</span>
                <p>
                    <strong>Reciba nuestra atención:</strong>
                    Nuestro equipo se pondrá en contacto con usted para
                    brindarle información adicional y coordinar una posible
                    visita al inmueble.
                </p>
            </div>

            <p class="instructions-note">
                El envío de esta solicitud no representa una reserva
                ni un compromiso de compra.
            </p>

        </div>


        <!-- =====================================
             FORMULARIO DE CONTACTO
        ====================================== -->

        <div class="contact-form-container">

            <h2>Solicitar información</h2>

            <p>
                Déjenos sus datos y nos comunicaremos con usted.
            </p>

            <?php if ($mensaje !== ""): ?>

                <div class="form-message error-message">
                    <?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?>
                </div>

            <?php endif; ?>


            <?php if ($registro_exitoso): ?>

                <div class="success-message" id="confirmacion">

                    <h3>¡Gracias por contactarnos!</h3>

                    <p>
                        Sus datos fueron registrados correctamente.
                        Nuestro equipo se comunicará con usted para
                        brindarle información sobre esta propiedad.
                    </p>

                    <a href="index.php#propiedades" class="details-button">
                        Volver a propiedades
                    </a>

                </div>

            <?php elseif ((int)$propiedad['estado'] === 1): ?>

                <form method="POST" action="casas.php?id=<?php echo $id; ?>#confirmacion">

                    <input
                        type="hidden"
                        name="id_casa"
                        value="<?php echo $id; ?>"
                    >

                    <div class="form-group">

                        <label for="nombre">Nombre completo</label>

                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            placeholder="Ingrese su nombre completo"
                            maxlength="100"
                            value="<?php echo htmlspecialchars($_POST['nombre'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="telefono">Número de celular</label>

                        <input
                            type="tel"
                            id="telefono"
                            name="telefono"
                            placeholder="Ej. 70000000"
                            maxlength="20"
                            value="<?php echo htmlspecialchars($_POST['telefono'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >

                    </div>

                    <button type="submit" class="details-button">
                        Enviar solicitud
                    </button>

                </form>

            <?php else: ?>

                <div class="form-message error-message">
                    Esta propiedad ya fue vendida y no está disponible
                    para nuevas solicitudes.
                </div>

            <?php endif; ?>

        </div>

    </section>


    <!-- =====================================
         SOBRE RED CAT
    ====================================== -->

    <section class="about" id="nosotros">

        <h2>Sobre Red Cat</h2>

        <p>
            En Red Cat ofrecemos un espacio para encontrar
            propiedades inmobiliarias, facilitando la búsqueda
            de casas y otros inmuebles mediante información
            organizada y accesible.
        </p>

    </section>

</main>


<!-- =====================================
     PIE DE PÁGINA
====================================== -->

<footer class="footer" id="contacto">

    <div class="footer-container">

        <div class="footer-section">

            <h3>Red Cat</h3>

            <p>
                Tu espacio para encontrar la propiedad
                que estás buscando.
            </p>

        </div>


        <div class="footer-section">

            <h3>Enlaces rápidos</h3>

            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="index.php#casas">Casas</a></li>
                <li><a href="index.php#propiedades">Propiedades</a></li>
                <li><a href="index.php#nosotros">Nosotros</a></li>
            </ul>

        </div>


        <div class="footer-section">

            <h3>Contacto</h3>

            <p>Correo: contacto@redcat.com</p>
            <p>Teléfono: +591 00000000</p>
            <p>Ubicación: Bolivia</p>

        </div>

    </div>

    <div class="footer-bottom">

        <p>
            &copy; 2026 Red Cat.
            Todos los derechos reservados.
        </p>

    </div>

</footer>

<script src="script.js"></script>

</body>
</html>
