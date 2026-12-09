<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Obtener el ID de la valor_iva
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Consulta para obtener la valor_iva por ID
$sql = "SELECT valor FROM tipos_iva WHERE valor = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

$valor_iva = array();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $valor_iva = array("valor" => $row["valor"]);
}

$stmt->close();
$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($valor_iva);
?>