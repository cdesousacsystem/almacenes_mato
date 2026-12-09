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
    $sql = "SELECT id_tipo_cliente, nombre FROM tipos_clientes WHERE nombre LIKE ?";
    $stmt = $conexion->prepare($sql);
    $searchTerm = "%$searchTerm%";
    $stmt->bind_param("s", $searchTerm);
} else {
    $sql = "SELECT * FROM tipos_cliente";
    $stmt = $conexion->prepare($sql);
}

$stmt->execute();
$resultado = $stmt->get_result();

$familias = array();

if ($resultado->num_rows > 0) {
    // Obtener datos de cada fila
    while($row = $resultado->fetch_assoc()) {
        $familias[] = array("id" => $row["id_tipo_cliente"], "text" => $row["nombre"]);
    }
}

$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($familias);