<?php
require_once "../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idFormaPago = $_REQUEST["forma_pago"];
$sql = "SELECT * FROM formas_pago WHERE forma_pago = '$idFormaPago'";
$result = $conexion->query($sql);
$row = $result->fetch_array();
?>
<form enctype="multipart/form-data" id="form_editar_formas_pago">
    <input type="hidden" id="forma_pago" name="forma_pago" value="<?php echo $idFormaPago; ?>">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="nombre_e" class="form-label">Nombre <span class="required">* </span>:</label>
                <input type="text" class="form-control" id="nombre_e" name="nombre" value="<?php echo $row['nombre']; ?>">
            </div>
            <div class="col-md-12 mb-3">
                <label for="veces" class="form-label">Vencimientos <span class="required">* </span>:</label>
                <input type="number" class="form-control" id="veces" name="veces" value="<?php echo $row['veces']; ?>">
            </div>
            <!-- Fila para p1, p2, p3 -->
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="p1" class="form-label">Dias vencimiento 1 :</label>
                    <input type="number" class="form-control" id="p1" name="p1" value="<?php echo $row['p1']; ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="p2" class="form-label">Dias vencimiento 2 :</label>
                    <input type="number" class="form-control" id="p2" name="p2" value="<?php echo $row['p2']; ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="p3" class="form-label">Dias vencimiento 3 :</label>
                    <input type="number" class="form-control" id="p3" name="p3" value="<?php echo $row['p3']; ?>">
                </div>
            </div>
            <!-- Fila para p4, p5, p6 -->
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="p4" class="form-label">Dias vencimiento 4 :</label>
                    <input type="number" class="form-control" id="p4" name="p4" value="<?php echo $row['p4']; ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="p5" class="form-label">Dias vencimiento 5 :</label>
                    <input type="number" class="form-control" id="p5" name="p5" value="<?php echo $row['p5']; ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="p6" class="form-label">Dias vencimiento 6 :</label>
                    <input type="number" class="form-control" id="p6" name="p6" value="<?php echo $row['p6']; ?>">
                </div>
            </div>
        </div>
</form>
