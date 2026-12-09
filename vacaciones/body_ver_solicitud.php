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

$fecha_inicio = $row["fecha_inicio"];
$fecha_fin = $row["fecha_fin"];
?>
<div class="card p-3">
    <input type="hidden" id="fecha_inicio_s" value="<?= $fecha_inicio; ?>">
    <input type="hidden" id="fecha_fin_s" value="<?= $fecha_fin; ?>">
    <?php
    if ($row['estado'] == "anulada" || $row['estado'] == "pendiente_a") {
        $motivo = $row["motivo_anulacion"];
        ?>
        <div class="mb-1">
            <p style="font-size: 1.3rem"><b>Motivo: </b><?= $motivo; ?></p>
        </div>
        <?php
    }
    ?>
    <div class="calendar-container">
        <div class="calendars-wrapper">
            <div id="firstMonth" class="calendar-month">
                <div class="month-header"></div>
                <div class="weekdays">
                    <div>Lun</div>
                    <div>Mar</div>
                    <div>Mié</div>
                    <div>Jue</div>
                    <div>Vie</div>
                    <div>Sáb</div>
                    <div>Dom</div>
                </div>
                <div class="days"></div>
            </div>
            <div id="secondMonth" class="calendar-month">
                <div class="month-header"></div>
                <div class="weekdays">
                    <div>Lun</div>
                    <div>Mar</div>
                    <div>Mié</div>
                    <div>Jue</div>
                    <div>Vie</div>
                    <div>Sáb</div>
                    <div>Dom</div>
                </div>
                <div class="days"></div>
            </div>
        </div>
    </div>
</div>