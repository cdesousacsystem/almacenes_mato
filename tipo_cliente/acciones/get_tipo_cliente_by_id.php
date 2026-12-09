<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Obtener el ID de la tipo cliente
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Consulta para obtener la tipo cliente por ID
$sql = "SELECT id_tipo_cliente, nombre FROM tipos_cliente WHERE id_tipo_cliente = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

$tipo_cliente = array();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $tipo_cliente = array("id" => $row["id_tipo_cliente"], "text" => $row["nombre"]);
}

$stmt->close();
$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($tipo_cliente);
?>