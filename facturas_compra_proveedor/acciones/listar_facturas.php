<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

$sql = "SELECT p.*, pr.nombre_fiscal AS proveedor FROM pagos_facturas_proveedor p INNER JOIN proveedores pr ON p.codigo_proveedor = pr.id";
$resultado = $conex->query($sql);
$data = array();

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $data[] = $row;
    }
}

foreach ($data as $key => $value) {
    $data[$key]['fecha_factura_formateada'] = "<div><span style='display: none'>" . $value['fecha_factura'] . "</span>" . formatearFechaDmy($value['fecha_factura']) . "</div>";
}

$conex->close();

echo json_encode(array("data" => $data));
?>