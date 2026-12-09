<?php
require_once "../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idManoObra = $_REQUEST["id_mano_obra"];
$sql = "SELECT * FROM mano_obra WHERE id_mano_obra = '$idManoObra'";
$result = $conexion->query($sql);
$row = $result->fetch_array();
?>
<form enctype="multipart/form-data" id="form_editar_mano_obra">
    <input type="hidden" id="id_mano_obra" name="id_mano_obra" value="<?php echo $idManoObra; ?>">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="nombre_e" class="form-label">Nombre <span class="required">* </span>:</label>
                <input type="text" class="form-control" id="nombre_e" name="nombre" value="<?php echo $row['nombre']; ?>">
            </div>
            <div class="col-md-12">
                <label for="descripcion_e" class="form-label">Descripción:</label>
                <textarea class="form-control" id="descripcion_e" name="descripcion" rows="3"><?php echo $row['descripcion']; ?></textarea>
            </div>
            <div class="col-md-12 mb-3">
                <label for="valor_e" class="form-label">Valor <span class="required">* </span>:</label>
                <input type="number" class="form-control" id="valor_e" name="valor" value="<?php echo $row['valor']; ?>" step=0.01 min="0">
            </div>
        </div>
    </div>
</form>