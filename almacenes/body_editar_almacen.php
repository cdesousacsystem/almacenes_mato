<?php
require_once "../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idAlmacen = $_REQUEST["id_sub_almacen"];
$sql = "SELECT * FROM sub_almacenes WHERE id_sub_almacen = '$idAlmacen'";
$result = $conexion->query($sql);
$row = $result->fetch_array();
?>
<form enctype="multipart/form-data" id="form_editar_almacen">
    <input type="hidden" id="id_sub_almacen" name="id_sub_almacen" value="<?php echo $idAlmacen; ?>">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="nombre_e" class="form-label">Nombre <span class="required">* </span>:</label>
                <input type="text" class="form-control" id="nombre_e" name="nombre" value="<?php echo $row['nombre']; ?>">
            </div>
            <div class="col-md-12">
                <label for="obs_e" class="form-label">Descripción:</label>
                <textarea class="form-control" id="obs_e" name="obs" rows="3"><?php echo $row['obs']; ?></textarea>
            </div>
        </div>
    </div>
</form>