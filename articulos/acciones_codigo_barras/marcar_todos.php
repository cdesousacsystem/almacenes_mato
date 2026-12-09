<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$gama = $_REQUEST['gama'];
$familia = $_REQUEST['familia'];
$sub_familia = $_REQUEST['subfamilia'];

$criterios = "";

if ($gama != '' && $gama != null) {
    $criterios .= " and gama = $gama";
}
if ($familia != '' && $familia != null) {
    $criterios .= " and familia = $familia";
}
if ($sub_familia != '' && $sub_familia != null) {
    $criterios .= " and subfamilia = $sub_familia";
}

$sql = "SELECT id_articulo FROM articulos WHERE cod_barra = '' $criterios";
$resultado = $conexion->query($sql);

$data = array();

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $data[] = $row;
    }
}

$conexion->close();

echo json_encode(array("data" => $data));