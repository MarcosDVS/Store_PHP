<?php 
    require_once "Src/head.php"; 

    require_once "Controllers/ProductoController.php"; 
    $productoController = new ProductoController();

    // Referencia a los servicios para la entidad
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Ejecuta las validaciones y operaciones
        $productoController->manejarPost($_POST, $_FILES);

        // SI hay error, NO redirigir
        if (!empty($_SESSION['error'])) {
            // Se queda en la misma página mostrando el mensaje
        } else {
            // Si no hay error → redirigir
            header("Location: catalogo.php");
            exit;
        }
    }
?>

<main>
    <h2>Registrar Nuevo Producto</h2>

    <?php 
        if (!empty($_SESSION['error'])) {
            echo '<div class="alert alert-danger text-center fw-semibold">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']); // Limpia el mensaje
        }
    ?>

    <form action="producto.php" method="POST" enctype="multipart/form-data">
        <label>Nombre *</label>
        <input type="text" name="nombre" required>

        <label>Descripción</label>
        <textarea name="descripcion" placeholder="Descripción del producto"></textarea>

        <label>Precio *</label>
        <input type="number" name="precio" step="0.01" required>

        <label>Stock *</label>
        <input type="number" name="stock" required>

        <label>Imagen</label>
        <input type="file" name="imagen" accept="image/*">

        <button type="submit" name="crearProducto">Registrar Producto</button>
    </form>
</main>

<?php require_once "Src/footer.php"; ?>
