<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idAlmacen = $_REQUEST['id_iva'];

$sql=mysqli_query($conexion,"delete from tipos_iva where id_iva='$idAlmacen' limit 1");

if ($sql) {
    echo json_encode(array('success' => true, 'message' => '¡Registro eliminado correctamente!'));
} else {
    echo json_encode(array('success' => false, 'message' => '¡Ha ocurrido un error!'));
}

?>