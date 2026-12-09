<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idSubTipo = $_REQUEST['id_sub_tipo'];

$sql=mysqli_query($conexion,"delete from sub_tipo where id_sub_tipo='$idSubTipo' limit 1");

if ($sql) {
    echo json_encode(array('success' => true, 'message' => '¡Sub tipo eliminado correctamente!'));
} else {
    echo json_encode(array('success' => false, 'message' => '¡Ha ocurrido un error!'));
}

?>