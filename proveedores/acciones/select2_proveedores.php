<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Obtener el término de búsqueda si existe
$searchTerm = isset($_GET['q']) ? $_GET['q'] : '';

// Consulta para obtener los proveedores
if ($searchTerm != '') {
    $sql = "SELECT id, nombre_fiscal, numero_proveedor FROM proveedores WHERE borrado = 0 AND (nombre_fiscal LIKE ? OR numero_proveedor LIKE ?) ORDER BY nombre_fiscal";
    $stmt = $conexion->prepare($sql);
    $searchTerm = "%$searchTerm%";
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
} else {
    $sql = "SELECT * FROM proveedores WHERE borrado = 0 ORDER BY nombre_fiscal ASC";
    $stmt = $conexion->prepare($sql);
}

$stmt->execute();
$resultado = $stmt->get_result();

$proveedores = array();

if ($resultado->num_rows > 0) {
    // Obtener datos de cada fila
    while($row = $resultado->fetch_assoc()) {
        $texto = $row["numero_proveedor"] . " - " . $row["nombre_fiscal"];
        $proveedores[] = array("id" => $row["id"], "text" => $texto);
    }
}

$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($proveedores);