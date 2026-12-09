<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Obtener el término de búsqueda si existe
$searchTerm = isset($_GET['q']) ? $_GET['q'] : '';

// Consulta para obtener las familias
if ($searchTerm != '') {
    $sql = "SELECT forma_pago, nombre FROM formas_pago WHERE nombre LIKE ?";
    $stmt = $conexion->prepare($sql);
    $searchTerm = "%$searchTerm%";
    $stmt->bind_param("s", $searchTerm);
} else {
    $sql = "SELECT * FROM formas_pago";
    $stmt = $conexion->prepare($sql);
}

$stmt->execute();
$resultado = $stmt->get_result();

$formasPago = array();

if ($resultado->num_rows > 0) {
    // Obtener datos de cada fila
    while($row = $resultado->fetch_assoc()) {
        $formasPago[] = array("id" => $row["forma_pago"], "text" => $row["nombre"]);
    }
}

$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($formasPago);