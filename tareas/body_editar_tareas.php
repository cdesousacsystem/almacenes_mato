<?php
require_once "../includes/conex.php";
require_once "../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idTarea = $_REQUEST['id_tarea'];
$sql = "SELECT * FROM tareas WHERE id_tarea = $idTarea";
$resultado = $conexion->query($sql);
$row = $resultado->fetch_array();

$sql = "SELECT * FROM tareas_det WHERE id_tarea = $idTarea";
$resultadoDET = $conexion->query($sql);
$ItemDescripcion = array();

ob_start();
include 'html_descripcion.php';
$html_descripcion = ob_get_clean();

$sql = "SELECT * FROM usuarios";
$resultadoUSER = $conexion->query($sql);
$html= '<form enctype="multipart/form-data" id="form_editar_tareas">
    <div class="card p-2">
        <input type="hidden" name="id_tarea" value="'.$row['id_tarea'].'" id="id_tarea">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nombre_e" class="form-label">Nombre <span class="required">* </span>:</label>
                <input type="text" class="form-control" id="nombre_e" name="nombre" value="'.$row['nombre'].'">
            </div>
            <div class="col-md-6 mb-3">
                <label for="telefono_e" class="form-label">Telefono :</label>
                <input type="text" class="form-control" id="telefono_e" name="telefono" value="'.$row['telefono'].'">
            </div>
            <div class="col-md-3 mb-3">
                <label for="fecha_ini_e" class="form-label">Fecha Inicio :</label>
                <input type="date" class="form-control" id="fecha_ini_e" name="fecha_ini" value="'.$row['fecha_ini'].'">
            </div>
            <div class="col-md-3 mb-3">
                <label for="hora_ini_e" class="form-label">Hora Inicio :</label>
                <input type="time" class="form-control" id="hora_ini_e" name="hora_ini" value="'.$row['hora_ini'].'">
            </div>
            <div class="col-md-3 mb-3">
                <label for="fecha_fin_e" class="form-label">Fecha Fin :</label>
                <input type="date" class="form-control" id="fecha_fin_e" name="fecha_fin" value="'.$row['fecha_fin'].'">
            </div>
            <div class="col-md-3 mb-3">
                <label for="hora_fin_e" class="form-label">Hora Fin :</label>
                <input type="time" class="form-control" id="hora_fin_e" name="hora_fin" value="'.$row['hora_fin'].'">
            </div>
            <div class="col-md-4 mb-3">
                <label for="responsable_e" class="form-label">Responsable :</label>
                <select class="form-select" name="responsable" id="responsable_e">
                    <option value="">Sin Asignar</option>';
$clientes = [];
while ($fila = $resultadoUSER->fetch_assoc()) {
    $clientes[$fila['id_usuario']] = $fila;
    $seleccionado = ($fila['id_usuario'] == $row['responsable']) ? ' selected' : '';
    $html .= "<option value='" . $fila['id_usuario'] . "'$seleccionado>" . $fila['nombre'] . "</option>";
}
if($row['estado']=='abierto'){
    $selectEstado = '<option value="abierto" selected>Abierto</option><option value="cerrado">Cerrado</option>';
} else{
    $selectEstado = '<option value="abierto">Abierto</option><option value="cerrado" selected>Cerrado</option>';
}


$html.='</select>
            </div>
            <div class="col-md-3 mb-3">
                <label for="estado_e" class="form-label">Estado Tarea :</label>
                <select class="form-select" name="estado" id="estado_e">
                    '.$selectEstado.'
                </select>
            </div>
            <div class="col-md-12">
                <label for="obs_e" class="form-label">Observaciones :</label>
                <textarea class="form-control" id="obs_e" name="obs" rows="1" style="height: 100px;">'.$row['obs'].'</textarea>
            </div>
        </div>
    '.$html_descripcion.'
    </div>
</form>';
echo json_encode(['htmlContent' => $html]);
?>