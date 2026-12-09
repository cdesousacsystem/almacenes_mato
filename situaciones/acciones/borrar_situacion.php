<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idSituacion = $_REQUEST['id_situacion'];

$sql=mysqli_query($conexion,"delete from situaciones where id_situacion='$idSituacion' limit 1");

if ($sql) {
    echo json_encode(array('success' => true, 'message' => '¡Situacion eliminada correctamente!'));
} else {
    echo json_encode(array('success' => false, 'message' => '¡Ha ocurrido un error!'));
}

?>