<?php
require_once "../includes/conex.php";
require_once "../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$id = $_REQUEST["id"];
$sql = "SELECT * FROM vacaciones WHERE id = '$id'";
$result = $conexion->query($sql);
$row = $result->fetch_array();

$fecha_inicio = formatearFechaDmy($row["fecha_inicio"]);
$fecha_fin = formatearFechaDmy($row["fecha_fin"]);

$sqlUsuario = "SELECT dias_vacaciones FROM usuarios WHERE id_usuario = " . $row["id_usuario"];
$resultUsuario = $conexion->query($sqlUsuario);
$rowUsuario = $resultUsuario->fetch_array();
$dias_vacaciones = $rowUsuario["dias_vacaciones"];
?>
<form enctype="multipart/form-data" id="form_editar_solicitud">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <input type="hidden" id="usuario" value="<?php echo $row['id_usuario']; ?>">
    <input type="hidden" id="fecha_inicio_v" value="<?= $fecha_inicio; ?>">
    <input type="hidden" id="fecha_fin_v" value="<?= $fecha_fin; ?>">
    <input type="hidden" id="dias_inicial" value="<?= $row['dias_seleccionados']; ?>">
    <input type="hidden" id="dias_seleccionados_input_e" name="dias_seleccionados" value="<?= $row['dias_seleccionados']; ?>">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="select-empleado2_e" class="form-label">Empleado:</label>
                <select class="form-select" id="select-empleado2_e" name="empleado"
                        data-placeholder="Elija un empleado"
                        onchange="mostrarLoaderFecha(false), cargarDatePicker(false)">
                </select>
            </div>
            <div class="col-md-6 mb-3" style="margin-top: 2rem !important;">
                <p style="font-size: 1.1rem">Se seleccionarán <span id="dias_seleccionados_e"
                                                                    style="font-weight: bold"><?= $row['dias_seleccionados']; ?></span> días de
                    vacaciones de <span id="dias_disponibles_e" style="font-weight: bold"><?= $dias_vacaciones; ?></span> días disponibles.</p>
            </div>
            <div class="col-md-12 mb-3">
                <label for="fechas_e" class="form-label">Fechas:</label>
                <div id="contenedor-fechas_e">
                    <input type="text" class="form-control" id="fechas_e" name="fechas"/>
                </div>
            </div>
        </div>
    </div>
</form>