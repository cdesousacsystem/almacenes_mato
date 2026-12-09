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
$sql = "SELECT id_articulo, descripcion1 FROM articulos WHERE id_articulo = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

$articulo = array();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $articulo = array("id" => $row["id_articulo"], "text" => $row["descripcion1"]);
}

$stmt->close();
$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($articulo);
?>