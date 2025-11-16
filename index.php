<?php require_once "Src/head.php"; ?>

<main class="container my-5">

    <!-- Banner principal -->
    <section class="p-5 text-center bg-primary text-white rounded-4 shadow mb-5">
        <h1 class="fw-bold">¡Bienvenido a Repo Sublimación RD!</h1>
        <p class="lead mb-4">Los mejores productos personalizados con la máxima calidad.</p>
        <a href="catalogo.php" class="btn btn-light btn-lg fw-semibold">
            Ver Catálogo
        </a>
    </section>

    <!-- Productos Destacados -->
    <section>
        <h2 class="text-center mb-4 fw-bold">Productos Destacados</h2>

        <div class="row g-4">

            <!-- Producto 1 -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4">
                    <img src="Src/img/tasa.jpg" class="card-img-top rounded-top-4" alt="Taza Personalizada">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold">Taza Personalizada</h5>
                        <p class="text-muted">Diseño único a tu gusto.</p>
                        <span class="fw-bold fs-5 text-primary">$12.50</span>
                    </div>
                </div>
            </div>

            <!-- Producto 2 -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4">
                    <img src="Src/img/camisa.jpg" class="card-img-top rounded-top-4" alt="Camiseta Sublimada">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold">Camiseta Sublimada</h5>
                        <p class="text-muted">Estampado a elección.</p>
                        <span class="fw-bold fs-5 text-primary">$18.00</span>
                    </div>
                </div>
            </div>

            <!-- Producto 3 -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4">
                    <img src="Src/img/llavero.jpg" class="card-img-top rounded-top-4" alt="Llavero Personalizado">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold">Llavero Personalizado</h5>
                        <p class="text-muted">Recuerdo único y original.</p>
                        <span class="fw-bold fs-5 text-primary">$8.00</span>
                    </div>
                </div>
            </div>

        </div>
    </section>

</main>


<?php require_once "Src/footer.php"; ?>
