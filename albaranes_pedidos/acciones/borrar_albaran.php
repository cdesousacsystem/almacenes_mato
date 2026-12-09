<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idAlbaran = $_POST['id_albaran'] ?? 0;

$sql = "DELETE FROM albaranes_pedidos WHERE id = ? LIMIT 1";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idAlbaran);
$resultado = $stmt->execute();

if ($resultado) {
    echo json_encode(array('success' => true, 'message' => 'Registro eliminado correctamente.'));
} else {
    echo json_encode(array('success' => false, 'message' => 'Ha ocurrido un error.'));
}

$stmt->close();
$conexion->close();
?>
