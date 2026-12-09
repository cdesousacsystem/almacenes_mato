<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idProveedor = $_REQUEST['id_proveedor'];

$sql = mysqli_query($conexion, "UPDATE proveedores SET borrado = '1' WHERE id = '$idProveedor'");

echo json_encode(array('success' => true, 'message' => '¡Proveedor eliminado correctamente!'));
?>