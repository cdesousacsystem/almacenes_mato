<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Obtener el ID de la ubicacion
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Consulta para obtener la ubicacion por ID
$sql = "SELECT id, nombre_fiscal, numero_proveedor FROM proveedores WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

$proveedor = array();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $texto = $row["numero_proveedor"] . " - " . $row["nombre_fiscal"];
    $proveedor = array("id" => $row["id"], "text" => $texto);
}

$stmt->close();
$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($proveedor);
?>