<?php
require_once "../includes/conex.php";
require_once "../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$dias_vacaciones = 0;

$id = $_REQUEST["id"];
$sql = "SELECT * FROM vacaciones WHERE id = '$id'";
$result = $conexion->query($sql);
$row = $result->fetch_array();

$fecha_inicio = formatearFechaDmy($row["fecha_inicio"]);
$fecha_fin = formatearFechaDmy($row["fecha_fin"]);
$dias_seleccionados = $row["dias_seleccionados"];

$id_usuario = $row["id_usuario"];
$sql = "SELECT dias_vacaciones FROM usuarios WHERE id_usuario = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();

$stmt->bind_result($dias);

if ($stmt->fetch()) {
    $dias_vacaciones = $dias;
}

$stmt->close();
$conexion->close();
?>
<form enctype="multipart/form-data" id="form_editar_solicitud">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <input type="hidden" id="dias_seleccionados_input_e" name="dias_seleccionados" value="<?= $row['dias_seleccionados']; ?>">
    <input type="hidden" id="fecha_inicio_v" value="<?= $fecha_inicio; ?>">
    <input type="hidden" id="fecha_fin_v" value="<?= $fecha_fin; ?>">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-12 text-center">
                <p style="font-size: 1.5rem">Se seleccionarán <span id="dias_seleccionados_e"
                                                                    style="font-weight: bold"><?= $dias_seleccionados?></span> días de
                    vacaciones de <span id="dias_disponibles_e" style="font-weight: bold"><?= $dias_vacaciones; ?></span> días disponibles.</p>
            </div>
            <div class="col-md-12 mb-3">
                <label for="fechas_e" class="form-label">Fechas:</label>
                <input type="text" class="form-control" id="fechas_e" name="fechas" value="<?php echo $fecha_inicio . ' - ' . $fecha_fin; ?>"/>
            </div>
        </div>
    </div>
</form>