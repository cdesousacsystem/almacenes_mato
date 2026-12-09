<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$id_movimiento = $_REQUEST['id_movimiento'];

$sql=mysqli_query($conexion,"DELETE from movimientos where id_movimiento='$id_movimiento'");
$sql2=mysqli_query($conexion,"DELETE from movimientos_det where id_movimiento='$id_movimiento'");

if ($sql && $sql2) {
    echo json_encode(array('success' => true, 'message' => '¡Movimiento eliminado correctamente!'));
} else {
    echo json_encode(array('success' => false, 'message' => '¡Ha ocurrido un error!'));
}

?>