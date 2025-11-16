<?php 
    require_once "Src/head.php";

    require_once "Controllers/FormController.php"; 
    $formController = new FormController();

    // Referencia a los servicios para la entidad
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Ejecuta las validaciones y operaciones
        $formController->manejarPost($_POST);

        // SI hay error, NO redirigir
        if (!empty($_SESSION['error'])) {
            // Se queda en la misma página mostrando el mensaje
        } else {
            // Si no hay error → redirigir
            header("Location: form_listado.php");
            exit;
        }
    }
?>

<main>
    <?php 
        if (!empty($_SESSION['error'])) {
            echo '<div class="alert alert-danger text-center fw-semibold">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']); // Limpia el mensaje
        }
    ?>

    <form action="form.php" method="POST">
        <label>Nombre *</label>
        <input type="text" name="nombre" >

        <label>Apellido *</label>
        <input type="text" name="apellido" >

        <label>Email *</label>
        <input type="email" name="email" >

        <label>Teléfono</label>
        <input type="text" name="telefono">

        <label>Mensaje</label>
        <textarea name="mensaje" placeholder="Escribe tu consulta o pedido"></textarea>

        <button type="submit" name="crearItem">Registrar</button>
    </form>
</main>

<?php require_once "Src/footer.php"; ?>

