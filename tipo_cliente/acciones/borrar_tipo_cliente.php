<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idTipoCliente = $_REQUEST['id_tipo_cliente'];

$sql=mysqli_query($conexion,"delete from tipos_cliente where id_tipo_cliente='$idTipoCliente' limit 1");

if ($sql) {
    echo json_encode(array('success' => true, 'message' => '¡Tipo de cliente eliminado correctamente!'));
} else {
    echo json_encode(array('success' => false, 'message' => '¡Ha ocurrido un error!'));
}

?>