<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die(json_encode([
        "success" => false,
        "message" => "Error de conexión: " . $conexion->connect_error
    ]));
}

mysqli_set_charset($conexion, "utf8");

$where = "WHERE p.contado =  '0'";

// Cliente
$cliente = $_POST['cliente'] ?? '';
if ($cliente !== '') {
    $where .= " AND p.codigo_cliente = '$cliente'";
}

// Fecha desde / hasta
$fechaDesde = $_POST['fecha_desde'] ?? '';
$fechaHasta = $_POST['fecha_hasta'] ?? '';

if ($fechaDesde !== '' && $fechaHasta !== '') {
    $fechaDesde = $conexion->real_escape_string($fechaDesde);
    $fechaHasta = $conexion->real_escape_string($fechaHasta);

    $where .= " AND p.fecha BETWEEN '$fechaDesde' AND '$fechaHasta'";
} elseif ($fechaDesde !== '') {
    $fechaDesde = $conexion->real_escape_string($fechaDesde);

    $where .= " AND p.fecha >= '$fechaDesde'";
} elseif ($fechaHasta !== '') {
    $fechaHasta = $conexion->real_escape_string($fechaHasta);

    $where .= " AND p.fecha <= '$fechaHasta'";
}

$where .= " AND p.id_albaran NOT IN (SELECT id_albaran FROM convertidos WHERE id_factura != 0)";

$sql = "SELECT p.id_albaran
        FROM albaranes p
        LEFT JOIN clientes c ON p.codigo_cliente = c.codigo_cliente
        $where";

$resultado = $conexion->query($sql);

$data = [];

if ($resultado) {
    while ($row = $resultado->fetch_assoc()) {
        $data[] = [
            "id_albaran" => $row["id_albaran"]
        ];
    }
}

$conexion->close();

echo json_encode([
    "success" => true,
    "data" => $data
]);
?>