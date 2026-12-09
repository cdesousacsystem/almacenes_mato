<?php
//conexion a la base de datos
require_once '../../includes/conex.php';

$id_cliente = $_POST['id_cliente'];
$id_articulo = $_POST['id_articulo'];
$fecha = $_POST['fecha'] != '' ? $_POST['fecha'] : date('Y-m-d');

//si no tiene precio en la obra se busca en el cliente
$sql = "SELECT * FROM ofertas WHERE id_articulo = '$id_articulo' AND codigo_cliente = '$id_cliente'
                        AND fecha_inicio <= '$fecha' AND fecha_fin >= '$fecha'";
$resultado = mysqli_query($conex, $sql);
$row = mysqli_fetch_array($resultado);

if ($row["precio_fijo"] != 0) {
    echo json_encode(["success" => true, "precio_fijo" => $row["precio_fijo"]]);
} elseif ($row["cantidad_base"] != 0 && $row["bonificadas"] != 0) {
    echo json_encode(["success" => true, "cantidad_base" => $row["cantidad_base"], "bonificadas" => $row["bonificadas"]]);
} elseif ($row["dto1"] != 0) {
    $dto1 = $row["dto1"];
    $dto2 = $row["dto2"];
    $dto3 = $row["dto3"];

    echo json_encode(["success" => true, "dto1" => $dto1, "dto2" => $dto2, "dto3" => $dto3]);
} else {
    echo json_encode(["success" => false]);
}