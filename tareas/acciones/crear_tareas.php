<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");


$nombre = $_REQUEST["nombre"];
$fecha_ini = $_REQUEST["fecha_ini"];
$hora_ini = $_REQUEST["hora_ini"];
$fecha_fin = $_REQUEST["fecha_fin"];
$hora_fin = $_REQUEST["hora_fin"];
$responsable = $_REQUEST["responsable"];
$estado = $_REQUEST["estado"];
$obs = $_REQUEST["obs"];
$telefono = $_REQUEST["telefono"];

$sqlInsertar = "INSERT INTO tareas (nombre, fecha_ini, hora_ini, fecha_fin, hora_fin, responsable, estado, obs, telefono) 
VALUES ('$nombre', '$fecha_ini', '$hora_ini', '$fecha_fin', '$hora_fin', '$responsable', '$estado', '$obs', '$telefono')";

$resultInsertar = mysqli_query($conexion, $sqlInsertar);

if ($resultInsertar) {
    // Obtener el ID del último registro insertado
    $ultimoId = strval(mysqli_insert_id($conexion));

    // Enviar la respuesta como JSON
    echo json_encode(['success' => true, 'ultimoId' => $ultimoId]);
} else {
    // En caso de error, también puedes enviar un mensaje de error
    echo json_encode(['success' => false, 'message' => 'Error al insertar tarea.']);
}