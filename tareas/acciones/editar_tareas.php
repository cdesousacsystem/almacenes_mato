<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idTarea = $_REQUEST["id_tarea"];
$nombre = $_REQUEST["nombre"];
$fecha_ini = $_REQUEST["fecha_ini"];
$hora_ini = $_REQUEST["hora_ini"];
$fecha_fin = $_REQUEST["fecha_fin"];
$hora_fin = $_REQUEST["hora_fin"];
$responsable = $_REQUEST["responsable"];
$estado = $_REQUEST["estado"];
$obs = $_REQUEST["obs"];
$telefono = $_REQUEST["telefono"];
$fechaActual = date("Y-m-d");
$horaActual = date("H:i:s");
$username = $_POST["username"];

// Corrección: Falta una coma después de 'fecha'
$sqlInsertar = "UPDATE tareas SET 
    nombre='$nombre', 
    fecha='$fechaActual',
    fecha_ini='$fecha_ini', 
    hora_ini='$hora_ini', 
    fecha_fin='$fecha_fin', 
    hora_fin='$hora_fin', 
    responsable='$responsable', 
    estado='$estado', 
    obs='$obs', 
    telefono='$telefono' 
    WHERE id_tarea='$idTarea'";

// Obtener la lista de IDs de descripciones existentes en la base de datos para la tarea actual
$queryExistentes = "SELECT id_det FROM tareas_det WHERE id_tarea = $idTarea";
$resultExistentes = mysqli_query($conexion, $queryExistentes);
$idsExistentes = [];

while ($row = mysqli_fetch_assoc($resultExistentes)) {
    $idsExistentes[] = $row['id_det'];
}

$resultActualizacionTarea = mysqli_query($conexion, $sqlInsertar);

if ($resultActualizacionTarea && isset($_POST['descripcion']) && is_array($_POST['descripcion'])) {
    $descripciones = $_POST['descripcion']; // Array con las descripciones enviadas
    $idsProcesados = [];

    foreach ($descripciones as $id => $descripcion) {
        $descripcionLimpia = trim($descripcion);

        if (!empty($descripcionLimpia)) {
            if (strpos($id, 'new_') === 0) {
                // Insertar en la base de datos
                $queryInsertar = "INSERT INTO tareas_det (id_tarea,fecha,hora,usuario,descripcion) VALUES ($idTarea,'$fechaActual','$horaActual','$username','$descripcionLimpia')";
                $resultInsertarDescripcion = mysqli_query($conexion, $queryInsertar);
            } else {
                // Convertir ID a número entero
                $idNumerico = intval($id);
                
                // Actualizar en la base de datos
                $queryActualizar = "UPDATE tareas_det SET descripcion = '$descripcionLimpia' WHERE id_det = $idNumerico";
                $resultActualizarDescripcion = mysqli_query($conexion, $queryActualizar);
                $idsProcesados[] = $idNumerico; // Añadir a la lista de procesados
            }
        }
    }

    // Eliminar descripciones que no están en el formulario
    $idsParaEliminar = array_diff($idsExistentes, $idsProcesados);

    if (!empty($idsParaEliminar)) {
        $idsParaEliminarStr = implode(',', $idsParaEliminar);
        $queryEliminar = "DELETE FROM tareas_det WHERE id_det IN ($idsParaEliminarStr)";
        $resultEliminar = mysqli_query($conexion, $queryEliminar);
    }
}