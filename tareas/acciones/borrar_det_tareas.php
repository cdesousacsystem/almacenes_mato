<?php
require_once "../../includes/conex.php";

mysqli_set_charset($conex, "utf8");

$id_det = $_POST['idDet'];

// Remove debug output in production
// var_dump($id_det);

$sql = mysqli_query($conex, "DELETE FROM tareas_det WHERE id_det='" . mysqli_real_escape_string($conex, $id_det) . "'");

if ($sql) {
    echo json_encode(array('success' => true, 'message' => '¡Tarea eliminada correctamente!'));
} else {
    echo json_encode(array('success' => false, 'message' => '¡Ha ocurrido un error!'));
}

?>