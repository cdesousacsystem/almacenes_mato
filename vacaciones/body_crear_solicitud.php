<?php
session_start();
require_once "../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$dias_vacaciones = 0;

$id_usuario = $_SESSION['login_id'];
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
<form enctype="multipart/form-data" id="form_crear_solicitud">
    <input type="hidden" id="dias_seleccionados_input" name="dias_seleccionados">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-12 text-center">
                <p style="font-size: 1.5rem">Se seleccionarán <span id="dias_seleccionados"
                                                                    style="font-weight: bold">0</span> días de
                    vacaciones de <span id="dias_disponibles" style="font-weight: bold"><?= $dias_vacaciones; ?></span> días disponibles.</p>
            </div>
            <div class="col-md-12 mb-3">
                <label for="fechas" class="form-label">Fechas:</label>
                <input type="text" class="form-control" id="fechas" name="fechas" value="<?php echo date('d/m/Y') . ' - ' . date('d/m/Y'); ?>"/>
            </div>
        </div>
    </div>
</form>