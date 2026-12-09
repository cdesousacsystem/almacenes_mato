<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$codigo_proveedor = $_POST['proveedor'] ?? '';
$numeroAlbaran = $_POST['numero_albaran'] ?? '';
$totalAlbaran = 0;
$fecha = $_POST['fecha'] ?? '';
$idPedido = 0;
$facturado = 'no';
$idPago = 0;

$sql = "INSERT INTO albaranes_pedidos (
            codigo_proveedor,
            id_pedido,
            numero_albaran,
            total_albaran,
            fecha,
            facturado,
            id_pago
        ) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("iisdssi", $codigo_proveedor, $idPedido, $numeroAlbaran, $totalAlbaran,
    $fecha, $facturado, $idPago);
$resultado = $stmt->execute();

if ($resultado) {
    echo json_encode(array('success' => true, 'ultimoId' => strval($conexion->insert_id)));
} else {
    echo json_encode(array('success' => false, 'message' => $conexion->error));
}

$stmt->close();
$conexion->close();
?>
