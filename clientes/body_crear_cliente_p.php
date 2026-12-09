<?php
require_once "../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sqlTc = "SELECT * FROM tipos_cliente";
$resultadoTc = $conexion->query($sqlTc);

$sqlTc2 = "SELECT * FROM sub_tipo";
$resultadoTc2 = $conexion->query($sqlTc2);
?>
<form enctype="multipart/form-data" id="form_crear_cliente">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-8 mb-3">
                <label for="nombre_fiscal" class="form-label">Nombre fiscal <span
                            class="required">* </span>:</label>
                <input type="text" class="form-control" id="nombre_fiscal" name="nombre_fiscal">
            </div>
            <div class="col-md-4 mb-3">
                <label for="cif_cliente" class="form-label">CIF:</label>
                <input type="text" class="form-control" id="cif_cliente" name="cif">
            </div>
            <div class="col-md-4 mb-4">
                <label for="telefono" class="form-label">Teléfono:</label>
                <input type="text" class="form-control" id="telefono" name="telefono">
            </div>
            <div class="col-md-4 mb-3">
                <label for="tipo_cliente" class="form-label">Tipo:</label>
                <select class="form-select" id="tipo_cliente" name="tipo_cliente">
                    <?php
                    while ($fila = $resultadoTc->fetch_assoc()) {
                        echo "<option value='" . $fila["id_tipo_cliente"] . "'>" . $fila["nombre"] . "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label for="tipo_cliente" class="form-label">Tipo:</label>
                <select class="form-select" id="tipo_cliente" name="tipo_cliente">
                    <?php
                    while ($fila2 = $resultadoTc2->fetch_assoc()) {
                        echo "<option value='" . $fila2["id_sub_tipo"] . "'>" . $fila2["nombre"] . "</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
    </div>
</form>