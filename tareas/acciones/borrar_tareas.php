<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$id_tarea = $_REQUEST['id_tarea'];

$sql = mysqli_query($conexion, "delete from tareas where id_tarea='$id_tarea' limit 1");
$sql = mysqli_query($conexion, "delete from tareas_det where id_tarea='$id_tarea'");

if ($sql) {
    echo json_encode(array('success' => true, 'message' => '¡Tarea eliminada correctamente!'));
} else {
    echo json_encode(array('success' => false, 'message' => '¡Ha ocurrido un error!'));
}

?>