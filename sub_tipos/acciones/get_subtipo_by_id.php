<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Obtener el ID del tipo
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Consulta para obtener la tipo por ID
$sql = "SELECT id_sub_tipo, nombre FROM sub_tipo WHERE id_sub_tipo = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

$subTipo = array();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $subTipo = array("id" => $row["id_sub_tipo"], "text" => $row["nombre"]);
}

$stmt->close();
$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($subTipo);
?>