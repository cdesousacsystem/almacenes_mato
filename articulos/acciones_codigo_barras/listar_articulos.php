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
    $criterios .= " and sub_familia = $sub_familia";
}

$sql = "SELECT id_articulo, descripcion1, gama, familia, sub_familia FROM articulos WHERE cod_barra = '' $criterios";
$resultado = $conexion->query($sql);

$data = array();

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $data[] = $row;
    }
}

foreach ($data as $key => $value) {
    if ($value['gama'] != '') {
        $sql_gama = "SELECT * FROM gamas WHERE id_gama = '" . $value['gama'] . "'";
        $resultado_gama = $conexion->query($sql_gama);
        $row_gama = $resultado_gama->fetch_assoc();
        $data[$key]['nombre_gama'] = $row_gama['nombre'];
    } else {
        $data[$key]['nombre_gama'] = '';
    }
    if ($value['familia'] != '') {
        $sql_familia = "SELECT * FROM familias WHERE id_familia = '" . $value['familia'] . "'";
        $resultado_familia = $conexion->query($sql_familia);
        $row_familia = $resultado_familia->fetch_assoc();
        $data[$key]['nombre_familia'] = $row_familia['nombre'];
    } else {
        $data[$key]['nombre_familia'] = '';
    }
    if ($value['sub_familia'] != '') {
        $sql_subfamilia = "SELECT * FROM sub_familia WHERE id_sub_familia = '" . $value['sub_familia'] . "'";
        $resultado_subfamilia = $conexion->query($sql_subfamilia);
        $row_subfamilia = $resultado_subfamilia->fetch_assoc();
        $data[$key]['nombre_subfamilia'] = $row_subfamilia['nombre'];
    } else {
        $data[$key]['nombre_subfamilia'] = '';
    }
}

$conexion->close();

echo json_encode(array("data" => $data));
