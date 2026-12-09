<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$codigo_proveedor = $_POST['proveedor'] ?? '';
$idAlbaran = $_POST['id_albaran'] ?? 0;
$numeroAlbaran = $_POST['numero_albaran'] ?? '';
$totalAlbaran = $_POST['total'] ?? '';
$fecha = $_POST['fecha'] ?? '';

$sql = "UPDATE albaranes_pedidos SET
            codigo_proveedor = ?,
            numero_albaran = ?,
            total_albaran = ?,
            fecha = ?
        WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("isdsi", $codigo_proveedor, $numeroAlbaran, $totalAlbaran, $fecha, $idAlbaran);
$resultado = $stmt->execute();

if ($resultado) {
    echo json_encode(array('success' => true));
} else {
    echo json_encode(array('success' => false, 'message' => $conexion->error));
}

$stmt->close();
$conexion->close();
?>
