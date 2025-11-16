<?php
require_once "Config/Conexion.php";

class FormController {
    private $conn;

    public function __construct() {
        $database = new Conexion();
        $this->conn = $database->conectar();
    }

    // Método para manejar las clientes POST
    public function manejarPost($postData) {

        // --- Si es eliminar, NO validar nada ---
        if (isset($postData['eliminarItem'])) {
            $this->Eliminar($postData['id']);
            return;
        }

        // --- Validar campos obligatorios ---
        $camposRequeridos = ['nombre', 'apellido', 'email', 'telefono', 'mensaje'];

        foreach ($camposRequeridos as $campo) {
            if (empty($postData[$campo])) {
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['error'] = "Debe completar todos los campos antes de continuar.";
                return; // No continúa → NO crea, NO edita
            }
        }

        // --- Operaciones ---
        if (isset($postData['crearItem'])) {
            $this->Crear(
                $postData['nombre'],
                $postData['apellido'],
                $postData['email'],
                $postData['telefono'],
                $postData['mensaje'],
                $postData['fecha_registro'] ?? date('Y-m-d')
            );
        }
        elseif (isset($postData['editarItem'])) {
            $this->Editar(
                $postData['id'],
                $postData['nombre'],
                $postData['apellido'],
                $postData['email'],
                $postData['telefono'],
                $postData['mensaje'],
                $postData['fecha_registro']
            );
        }
    }

    public function Consultar() {
        $query = "SELECT * FROM clientes";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function Crear($nombre, $apellido, $email, $telefono, $mensaje, $fecha_registro) {
        $query = "INSERT INTO clientes (Nombre, Apellido, Email, Telefono, Mensaje, Fecha_registro) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$nombre, $apellido, $email, $telefono, $mensaje, $fecha_registro]);
    }

    public function Editar($id, $nombre, $apellido, $email, $telefono, $mensaje, $fecha_registro) {
        $query = "UPDATE clientes SET Nombre = ?, Apellido = ?, Email = ?, Telefono = ?, Mensaje = ?, Fecha_registro = ? WHERE Id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$nombre, $apellido, $email, $telefono, $mensaje, $fecha_registro, $id]);
    }

    public function Eliminar($id) {
        $query = "DELETE FROM clientes WHERE Id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
    }
}
?>
