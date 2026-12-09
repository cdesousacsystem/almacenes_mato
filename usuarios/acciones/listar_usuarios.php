<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sql = "SELECT * FROM usuarios";

$resultado = $conexion->query($sql);

$data = array();


if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $data[] = $row;
    }
}

foreach ($data as $key => $value) {
    $data[$key]['fecha_nac'] = formatearFechaDmy($value['fecha_nac']);
    $data[$key]['n_telefonos'] = $value['telefonos'] . '-' . $value['movil'];
    if ($data[$key]['admin'] == 's') {
        $data[$key]['admin'] = 'Si';
    } else {
        $data[$key]['admin'] = 'No';
    }
}
$conexion->close();

echo json_encode(array("data" => $data));
?>