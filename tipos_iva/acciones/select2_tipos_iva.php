<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Obtener el término de búsqueda si existe
$searchTerm = isset($_GET['q']) ? $_GET['q'] : '';

// Consulta para obtener las tipo iva
if ($searchTerm != '') {
    $sql = "SELECT valor FROM tipos_iva WHERE descripcion LIKE ?";
    $stmt = $conexion->prepare($sql);
    $searchTerm = "%$searchTerm%";
    $stmt->bind_param("s", $searchTerm);
} else {
    $sql = "SELECT * FROM tipos_iva";
    $stmt = $conexion->prepare($sql);
}

$stmt->execute();
$resultado = $stmt->get_result();

$tipo_iva = array();

if ($resultado->num_rows > 0) {
    // Obtener datos de cada fila
    while($row = $resultado->fetch_assoc()) {
        $tipo_iva[] = array("id" => $row["valor"], "text" => $row["valor"]."%", );
    }
}

$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($tipo_iva);