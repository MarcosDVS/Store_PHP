<?php
    include_once "Src/head.php";
    include_once "Controllers/FormController.php";
    $formController = new FormController();
    $Clientes = $formController->Consultar();

    // Referencia a los servicios para la entidad contacto
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $formController->manejarPost($_POST); // Llamada al nuevo método
        header("Location: form_listado.php");
        exit;
    }
?>

    <hr class="my-4">

<h2 class="text-center mb-3">📋 Registros Guardados</h2>

<?php 
    $registros = $formController->Consultar();

    if (count($registros) == 0) {
        echo '<p class="text-center text-muted">No hay registros aún.</p>';
    } else {
?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Mensaje</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($Clientes as $row): ?>
                    <tr>
                        <td><?= $row['Id'] ?></td>
                        <td><?= $row['Nombre'] . " " . $row['Apellido'] ?></td>
                        <td><?= $row['Email'] ?></td>
                        <td><?= $row['Telefono'] ?></td>
                        <td><?= $row['Mensaje'] ?></td>
                        <td><?= $row['Fecha_registro'] ?></td>

                        <td>
                            <form method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este registro?');">
                                <input type="hidden" name="id" value="<?= $row['Id'] ?>">
                                <button class="btn btn-danger btn-sm" name="eliminarItem">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php } ?>


<?php 
    include_once "Src/footer.php";
?>