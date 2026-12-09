<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idSubFamilia = $_REQUEST['id_sub_familia'];

$sql=mysqli_query($conexion,"delete from sub_familia where id_sub_familia='$idSubFamilia' limit 1");

if ($sql) {
    echo json_encode(array('success' => true, 'message' => '¡Sub familia eliminada correctamente!'));
} else {
    echo json_encode(array('success' => false, 'message' => '¡Ha ocurrido un error!'));
}

?>