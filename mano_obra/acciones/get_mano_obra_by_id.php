<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Obtener el ID de la almacen
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Consulta para obtener la almacen por ID
$sql = "SELECT id_mano_obra, nombre FROM mano_obra WHERE id_mano_obra = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

$almacen = array();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $almacen = array("id" => $row["id_mano_obra"], "text" => $row["nombre"]);
}

$stmt->close();
$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($almacen);
?>