<?php
require_once "Src/head.php";
require_once "Controllers/ProductoController.php";
$productoController = new ProductoController();
$productos = $productoController->Consultar();
?>

<main class="container py-4">

    <h2 class="mb-4 text-center fw-bold">Catálogo de Productos</h2>

    <?php if (empty($productos)): ?>

        <div class="alert alert-info text-center">
            No hay productos disponibles.
        </div>

    <?php else: ?>

        <div class="row g-4">
            <?php foreach ($productos as $prod): ?>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 h-100">

                        <!-- Imagen -->
                        <?php if(!empty($prod['Img'])): ?>
                            <img src="<?php echo $prod['Img']; ?>" 
                                 class="card-img-top" 
                                 style="height: 200px; object-fit: cover;"
                                 alt="<?php echo htmlspecialchars($prod['Nombre']); ?>">
                        <?php else: ?>
                            <div class="bg-light d-flex justify-content-center align-items-center"
                                 style="height: 200px;">
                                <span class="text-muted">Sin imagen</span>
                            </div>
                        <?php endif; ?>

                        <div class="card-body">
                            <h5 class="card-title fw-semibold">
                                <?php echo htmlspecialchars($prod['Nombre']); ?>
                            </h5>

                            <p class="card-text text-muted">
                                <?php echo htmlspecialchars($prod['Descripcion']); ?>
                            </p>

                            <p class="mb-1">
                                <strong>Precio:</strong> 
                                $<?php echo number_format($prod['Precio'], 2); ?>
                            </p>

                            <p class="mb-3">
                                <strong>Stock:</strong> 
                                <?php echo $prod['Stock']; ?>
                            </p>

                            <!-- <a href="editar_producto.php?id=<?php echo $prod['Id']; ?>" 
                               class="btn btn-primary btn-sm">
                                Editar
                            </a> -->

                            <form action="producto.php" method="POST" 
                                  class="d-inline">
                                <input type="hidden" name="id" value="<?php echo $prod['Id']; ?>">
                                <button type="submit" name="eliminarProducto" 
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Seguro que deseas eliminar este producto?');">
                                    Eliminar
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

</main>

<?php require_once "Src/footer.php"; ?>
