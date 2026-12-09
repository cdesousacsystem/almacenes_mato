<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

$fecha_inicio = $_REQUEST['fecha_inicio'];
$fecha_fin = $_REQUEST['fecha_fin'];
$proveedor = $_REQUEST['proveedor'];

$criterios = "";

if ($proveedor != '' && $proveedor != null) {
    $criterios = "and codigo_proveedor = $proveedor";
}

$sql = "SELECT * FROM pedidos WHERE fecha BETWEEN '$fecha_inicio' AND '$fecha_fin' $criterios";
$resultado = $conex->query($sql);

$data = array();

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $row['fecha'] = formatearFechaDmy($row['fecha']);
        $row['fecha_recepcion'] = $row['fecha_recepcion'] != '0000-00-00' ? formatearFechaDmy($row['fecha_recepcion']) : '';
        $data[] = $row;
    }
}

foreach ($data as $key => $value) {
    $sqlProv = "SELECT nombre_fiscal FROM proveedores WHERE id = " . $value['codigo_proveedor'];
    $resultProv = $conex->query($sqlProv);

    $row = $resultProv->fetch_assoc();
    $data[$key]['proveedor'] = $row['nombre_fiscal'];

    $data[$key]['estado'] = $value['estado'] != 'r' ? ucfirst($value['estado']) : 'Recibido';
}

$conex->close();

echo json_encode(array("data" => $data));
?>