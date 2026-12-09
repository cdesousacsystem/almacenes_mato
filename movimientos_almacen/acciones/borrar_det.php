<?php
require_once "../../includes/conex.php";

$id = $_REQUEST['id_detalle'];

$sql=mysqli_query($conex,"delete from movimientos_det where id_movimiento_det='$id' limit 1");

if ($sql) {
    echo json_encode(array('success' => true, 'message' => '¡Registro eliminado correctamente!'));
} else {
    echo json_encode(array('success' => false, 'message' => '¡Ha ocurrido un error!'));
}

?>