<?php
require_once "../../includes/conex.php";


mysqli_set_charset($conex, "utf8");

$id = $_REQUEST['id'];

$sql=mysqli_query($conex,"delete from roles where id='$id' limit 1");



if (!$sql) {
    echo json_encode(array('success' => false, 'message' => 'Error al eliminar el rol'));
    exit;
}

echo json_encode(array('success' => true, 'message' => '¡Rol eliminado correctamente!'));

?>