
<?php
require_once __DIR__ . "/../auth.php";
require_once "../conexion.php";

$mensaje = "";

// RESTAURAR UNA PROPIEDAD
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['restaurar'])) {

    $id_papelera = (int) $_POST['id_papelera'];

    if ($id_papelera > 0) {

        $conn->begin_transaction();

        try {
            // Buscar la propiedad en la papelera
            $sql = "SELECT * FROM papelera_propiedades WHERE id_papelera = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id_papelera);
            $stmt->execute();

            $propiedad = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$propiedad) {
                throw new Exception("La propiedad no se encuentra en la papelera.");
            }

            // Comprobar si el ID original está disponible
            $sql = "SELECT id FROM info_casas WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $propiedad['id_casa_original']);
            $stmt->execute();

            $existe = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($existe) {
                // Si el ID original ya está ocupado, MySQL asignará uno nuevo
                $sql = "INSERT INTO info_casas
                    (imagen, titulo, precio, descripcion, estado)
                    VALUES (?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param(
                    "ssdsi",
                    $propiedad['imagen'],
                    $propiedad['titulo'],
                    $propiedad['precio'],
                    $propiedad['descripcion'],
                    $propiedad['estado']
                );

            } else {
                // Si el ID original está libre, conservarlo
                $sql = "INSERT INTO info_casas
                    (id, imagen, titulo, precio, descripcion, estado)
                    VALUES (?, ?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param(
                    "issdsi",
                    $propiedad['id_casa_original'],
                    $propiedad['imagen'],
                    $propiedad['titulo'],
                    $propiedad['precio'],
                    $propiedad['descripcion'],
                    $propiedad['estado']
                );
            }

            if (!$stmt->execute()) {
                throw new Exception("No se pudo restaurar la propiedad.");
            }

            $stmt->close();

            // Eliminar el registro de la papelera
            $sql = "DELETE FROM papelera_propiedades WHERE id_papelera = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id_papelera);
            $stmt->execute();
            $stmt->close();

            // Confirmar los cambios
            $conn->commit();

            header("Location: papelera.php?mensaje=restaurada");
            exit;

        } catch (Exception $e) {
            $conn->rollback();
            $mensaje = "Error: " . $e->getMessage();
        }
    }
}

// Mensaje después de restaurar
if (isset($_GET['mensaje']) && $_GET['mensaje'] === "restaurada") {
    $mensaje = "La propiedad fue restaurada correctamente.";
}

// Obtener propiedades de la papelera
$sql = "SELECT * FROM papelera_propiedades ORDER BY fecha_eliminacion DESC";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Papelera de propiedades</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.0/dist/css/tabler.min.css">
</head>

<body>
<div class="page">
    <div class="page-wrapper">

        <div class="page-header d-print-none">
            <div class="container-xl">
                <h2 class="page-title">Papelera de reciclaje</h2>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">

                <?php if ($mensaje !== ""): ?>
                    <div class="alert alert-info">
                        <?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Propiedades eliminadas</h3>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Imagen</th>
                                    <th>Título</th>
                                    <th>Precio</th>
                                    <th>Fecha de eliminación</th>
                                    <th>Tiempo transcurrido</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php if ($resultado->num_rows > 0): ?>

                                <?php while ($row = $resultado->fetch_assoc()): ?>

                                    <?php
                                    $fecha = new DateTime($row['fecha_eliminacion']);
                                    $hoy = new DateTime();
                                    $tiempo = $fecha->diff($hoy);
                                    ?>

                                    <tr>
                                        <td>
                                            <img
                                                src="../../<?php echo htmlspecialchars($row['imagen'], ENT_QUOTES, 'UTF-8'); ?>"
                                                alt="Propiedad"
                                                style="width: 100px; border-radius: 5px;"
                                            >
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($row['titulo'], ENT_QUOTES, 'UTF-8'); ?>
                                        </td>

                                        <td>
                                            Bs. <?php echo htmlspecialchars($row['precio'], ENT_QUOTES, 'UTF-8'); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($row['fecha_eliminacion'], ENT_QUOTES, 'UTF-8'); ?>
                                        </td>

                                        <td>
                                            <?php echo $tiempo->format('%a días'); ?>
                                        </td>

                                        <td>
                                            <form method="POST"
                                                  onsubmit="return confirm('¿Deseas restaurar esta propiedad?');">

                                                <input type="hidden"
                                                       name="id_papelera"
                                                       value="<?php echo (int)$row['id_papelera']; ?>">

                                                <button type="submit"
                                                        name="restaurar"
                                                        value="1"
                                                        class="btn btn-success btn-sm">
                                                    Restaurar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="6" class="text-center">
                                        La papelera está vacía.
                                    </td>
                                </tr>

                            <?php endif; ?>

                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="listar.php" class="btn btn-secondary">
                        Volver a propiedades
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>
</body>
</html>
