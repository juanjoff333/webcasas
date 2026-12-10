
<?php
require_once __DIR__ . "/../auth.php";
require_once "../conexion.php";

$mensaje = "";
$propiedad = null;

// Obtener el ID de la propiedad
$id = 0;

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
} elseif (isset($_POST['id'])) {
    $id = (int) $_POST['id'];
}

if ($id <= 0) {
    die("ID de propiedad no válido.");
}

// Si se confirmó la eliminación
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verificar si existen clientes relacionados
    $sql_clientes = "SELECT COUNT(*) AS total FROM clientes WHERE id_casa = ?";
    $stmt_clientes = $conn->prepare($sql_clientes);
    $stmt_clientes->bind_param("i", $id);
    $stmt_clientes->execute();

    $total_clientes = $stmt_clientes->get_result()->fetch_assoc()['total'];
    $stmt_clientes->close();

    if ($total_clientes > 0) {
        $mensaje = "No se puede trasladar esta propiedad porque tiene clientes relacionados.";
    } else {

        // Buscar los datos de la propiedad
        $sql = "SELECT * FROM info_casas WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $propiedad = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$propiedad) {
            die("La propiedad no existe.");
        }

        // Iniciar una transacción
        $conn->begin_transaction();

        try {

            // Guardar la propiedad en la papelera
            $sql_insertar = "INSERT INTO papelera_propiedades
                (id_casa_original, imagen, titulo, precio, descripcion, estado)
                VALUES (?, ?, ?, ?, ?, ?)";

            $stmt_insertar = $conn->prepare($sql_insertar);

            $stmt_insertar->bind_param(
                "issdsi",
                $propiedad['id'],
                $propiedad['imagen'],
                $propiedad['titulo'],
                $propiedad['precio'],
                $propiedad['descripcion'],
                $propiedad['estado']
            );

            if (!$stmt_insertar->execute()) {
                throw new Exception("No se pudo guardar la propiedad en la papelera.");
            }

            $stmt_insertar->close();

            // Eliminar la propiedad de la tabla original
            $sql_eliminar = "DELETE FROM info_casas WHERE id = ?";
            $stmt_eliminar = $conn->prepare($sql_eliminar);
            $stmt_eliminar->bind_param("i", $id);

            if (!$stmt_eliminar->execute() || $stmt_eliminar->affected_rows !== 1) {
                throw new Exception("No se pudo eliminar la propiedad original.");
            }

            $stmt_eliminar->close();

            // Confirmar ambas operaciones
            $conn->commit();

            header("Location: listar.php?mensaje=papelera");
            exit;

        } catch (Exception $e) {
            $conn->rollback();
            $mensaje = "Error al trasladar la propiedad: " . $e->getMessage();
        }
    }
}

// Obtener los datos para mostrar la confirmación
if (!$propiedad) {
    $sql = "SELECT * FROM info_casas WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $propiedad = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if (!$propiedad && $mensaje === "") {
    die("La propiedad no existe.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar propiedad</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.0/dist/css/tabler.min.css">
</head>

<body>
<div class="page">
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <h2 class="page-title">Eliminar propiedad</h2>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">

                <?php if ($mensaje !== ""): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <?php if ($propiedad): ?>

                    <div class="card">
                        <div class="card-body">

                            <h3>¿Estás seguro de trasladar esta propiedad a la papelera?</h3>

                            <p>
                                La propiedad permanecerá en la papelera durante un año.
                                Después podrá eliminarse definitivamente.
                            </p>

                            <img
                                src="../../<?php echo htmlspecialchars($propiedad['imagen'], ENT_QUOTES, 'UTF-8'); ?>"
                                alt="Imagen de la propiedad"
                                style="width: 250px; max-width: 100%; border-radius: 8px;"
                            >

                            <h3 class="mt-3">
                                <?php echo htmlspecialchars($propiedad['titulo'], ENT_QUOTES, 'UTF-8'); ?>
                            </h3>

                            <p>
                                Precio: Bs.
                                <?php echo htmlspecialchars($propiedad['precio'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>

                            <p>
                                <?php echo htmlspecialchars($propiedad['descripcion'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                            </p>

                            <form method="POST">
                                <input type="hidden" name="id" value="<?php echo (int)$propiedad['id']; ?>">

                                <button type="submit" class="btn btn-danger">
                                    Sí, trasladar a la papelera
                                </button>

                                <a href="listar.php" class="btn btn-secondary">
                                    Cancelar
                                </a>
                            </form>

                        </div>
                    </div>

                <?php endif; ?>

            </div>
        </div>
    </div>
</div>
</body>
</html>
