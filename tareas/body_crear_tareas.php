<?php
require_once "../includes/conex.php";
require_once "../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sql = "SELECT * FROM usuarios";
$resultado = $conexion->query($sql);
$html= '<form enctype="multipart/form-data" id="form_crear_tareas">
    <div class="card p-2">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nombre" class="form-label">Nombre <span class="required">* </span>:</label>
                <input type="text" class="form-control" id="nombre" name="nombre">
            </div>
            <div class="col-md-6 mb-3">
                <label for="telefono" class="form-label">Telefono :</label>
                <input type="text" class="form-control" id="telefono" name="telefono">
            </div>
            <div class="col-md-3 mb-3">
                <label for="fecha_ini" class="form-label">Fecha Inicio :</label>
                <input type="date" class="form-control" id="fecha_ini" name="fecha_ini">
            </div>
            <div class="col-md-3 mb-3">
                <label for="hora_ini" class="form-label">Hora Inicio :</label>
                <input type="time" class="form-control" id="hora_ini" name="hora_ini">
            </div>
            <div class="col-md-3 mb-3">
                <label for="fecha_fin" class="form-label">Fecha Fin :</label>
                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin">
            </div>
            <div class="col-md-3 mb-3">
                <label for="hora_fin" class="form-label">Hora Fin :</label>
                <input type="time" class="form-control" id="hora_fin" name="hora_fin">
            </div>
            <div class="col-md-4 mb-3">
                <label for="responsable" class="form-label">Responsable :</label>
                <select class="form-select" name="responsable" id="responsable">
                    <option value="">Sin Asignar</option>';
$clientes = [];
while ($fila = $resultado->fetch_assoc()) {
    $clientes[$fila['id_usuario']] = $fila;
    $html .= "<option value='" . $fila['id_usuario'] . "'>" . $fila['nombre'] . "</option>";
}
$html.='</select>
            </div>
            <div class="col-md-3 mb-3">
                <label for="estado" class="form-label">Estado Tarea :</label>
                <select class="form-select" name="estado" id="estado">
                    <option value="abierto">Abierto</option>
                    <option value="cerrado">Cerrado</option>
                </select>
            </div>
            <div class="col-md-12">
                <label for="obs" class="form-label">Observaciones :</label>
                <textarea class="form-control" id="obs" name="obs" rows="3"></textarea>
            </div>
        </div>
    </div>
</form>';
echo json_encode(['htmlContent' => $html]);
?>