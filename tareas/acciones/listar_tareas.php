<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");
$estado = $_POST['estado'] ?? 'abierto';
session_start();
$login_id = $_SESSION['login_id'] ?? 0;

if ($login_id == 1) {
    // Administrador ve todas las tareas
    $sql = "SELECT id_tarea, tareas.nombre AS tarea, CONCAT(fecha_ini, ' ', hora_ini) AS fecha_hora_ini, CONCAT(fecha_fin, ' ', hora_fin) AS fecha_hora_fin, usuarios.nombre AS responsable, tareas.obs, tareas.estado, tareas.telefono AS telefono FROM tareas LEFT JOIN usuarios on tareas.responsable=usuarios.id_usuario WHERE estado = '$estado' ORDER BY id_tarea";
} else {
    // Usuario normal ve solo sus tareas y las que no tienen responsable
    $sql = "SELECT id_tarea, tareas.nombre AS tarea, CONCAT(fecha_ini, ' ', hora_ini) AS fecha_hora_ini, CONCAT(fecha_fin, ' ', hora_fin) AS fecha_hora_fin, usuarios.nombre AS responsable, tareas.obs, tareas.estado, tareas.telefono AS telefono FROM tareas LEFT JOIN usuarios on tareas.responsable=usuarios.id_usuario WHERE estado = '$estado' AND (tareas.responsable = $login_id OR tareas.responsable = 0) ORDER BY id_tarea";
}
$resultado = $conexion->query($sql);
$data = array();

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $data[] = $row;
    }
}

$conexion->close();

echo json_encode(array("data" => $data));
?>