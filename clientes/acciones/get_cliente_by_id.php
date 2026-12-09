<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Obtener el ID de la familia
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Consulta para obtener la familia por ID
$sql = "SELECT codigo_cliente, nombre_fiscal FROM clientes WHERE codigo_cliente = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

$cliente = array();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $cliente = array("id" => $row["codigo_cliente"], "text" => $row["nombre_fiscal"]);
}

$stmt->close();
$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($cliente);
?>