<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idCliente = $_REQUEST['id_cliente'];

$sql = mysqli_query($conexion, "delete from clientes where codigo_cliente='$idCliente' limit 1");
$sqlContactos = mysqli_query($conexion, "delete from contactos_cli where codigo_cliente='$idCliente'");
$sqlDtoFam = mysqli_query($conexion, "delete from clientes_familias where codigo_cliente='$idCliente'");
$sqlDtoArt = mysqli_query($conexion, "delete from clientes_articulos where codigo_cliente='$idCliente'");

if ($sql) {
    echo json_encode(array('success' => true, 'message' => '¡Cliente eliminado correctamente!'));
} else {
    echo json_encode(array('success' => false, 'message' => '¡Ha ocurrido un error!'));
}

?>