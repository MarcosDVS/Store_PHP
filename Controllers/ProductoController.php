<?php
require_once "Config/Conexion.php";

class ProductoController {
    private $conn;
    private $uploadDir = "uploads/"; // Carpeta donde se guardan las imágenes

    public function __construct() {
        $database = new Conexion();
        $this->conn = $database->conectar();
    }

    // ------------------------------------------------------------------
    // MANEJAR POST
    // ------------------------------------------------------------------
    public function manejarPost($postData, $fileData) {

        // Eliminar
        if (isset($postData['eliminarProducto'])) {
            $this->Eliminar($postData['id']);
            return;
        }

        // Validaciones obligatorias
        $campos = ['nombre', 'descripcion', 'stock', 'precio'];
        foreach ($campos as $campo) {
            if (empty($postData[$campo])) {
                $this->crearError("Debe completar todos los campos obligatorios.");
                return;
            }
        }

        // Crear
        if (isset($postData['crearProducto'])) {
            $this->Crear(
                $postData['nombre'],
                $postData['descripcion'],
                $postData['stock'],
                $postData['precio'],
                $fileData['imagen']
            );
            return;
        }

        // Editar
        if (isset($postData['editarProducto'])) {
            $this->Editar(
                $postData['id'],
                $postData['nombre'],
                $postData['descripcion'],
                $postData['stock'],
                $postData['precio'],
                $fileData['imagen']
            );
            return;
        }
    }

    private function crearError($mensaje) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['error'] = $mensaje;
    }

    // ------------------------------------------------------------------
    // CONSULTAR
    // ------------------------------------------------------------------
    public function Consultar() {
        $query = "SELECT * FROM productos ORDER BY Id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ------------------------------------------------------------------
    // CREAR
    // ------------------------------------------------------------------
    public function Crear($nombre, $descripcion, $stock, $precio, $imagen) {

        // Insertar sin imagen primero
        $query = "INSERT INTO productos (Nombre, Descripcion, Stock, Precio, Img)
                VALUES (?, ?, ?, ?, '')";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([$nombre, $descripcion, $stock, $precio]);

        // Obtener ID
        $id = $this->conn->lastInsertId();

        // Si hay imagen → procesarla
        if (!empty($imagen['tmp_name'])) {
            $rutaImg = $this->guardarImagen($imagen, $id);

            // Guardar ruta final
            $query = "UPDATE productos SET Img = ? WHERE Id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$rutaImg, $id]);
        }
    }


    // ------------------------------------------------------------------
    // EDITAR
    // ------------------------------------------------------------------
    public function Editar($id, $nombre, $descripcion, $stock, $precio, $imagen) {

        // Actualizar datos normales
        $query = "UPDATE productos 
                    SET Nombre = ?, Descripcion = ?, Stock = ?, Precio = ?
                  WHERE Id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$nombre, $descripcion, $stock, $precio, $id]);

        // Si subió nueva imagen → reemplazar
        if (!empty($imagen['tmp_name'])) {
            $this->eliminarImagenProducto($id); // Elimina imagen anterior

            $rutaImg = $this->guardarImagen($imagen, $id);

            $query = "UPDATE productos SET Img = ? WHERE Id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$rutaImg, $id]);
        }
    }

    // ------------------------------------------------------------------
    // ELIMINAR
    // ------------------------------------------------------------------
    public function Eliminar($id) {

        // Eliminar imagen física
        $this->eliminarImagenProducto($id);

        // Eliminar registro
        $query = "DELETE FROM productos WHERE Id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
    }

    // ------------------------------------------------------------------
    // GUARDAR IMAGEN
    // ------------------------------------------------------------------
    private function guardarImagen($imagen, $id) {

        $ext = strtolower(pathinfo($imagen['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, ["png", "jpg", "jpeg"])) {
            return "";
        }

        // Crear carpeta si no existe
        if (!file_exists($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }

        $nombreFinal = "producto_" . $id . "." . $ext;
        $rutaFinal = $this->uploadDir . $nombreFinal;

        move_uploaded_file($imagen['tmp_name'], $rutaFinal);

        return $rutaFinal;
    }

    // ------------------------------------------------------------------
    // ELIMINAR IMAGEN EN DISCO
    // ------------------------------------------------------------------
    private function eliminarImagenProducto($id) {
        $query = "SELECT Img FROM productos WHERE Id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!empty($row['Img']) && file_exists($row['Img'])) {
            unlink($row['Img']);
        }
    }
}
?>

