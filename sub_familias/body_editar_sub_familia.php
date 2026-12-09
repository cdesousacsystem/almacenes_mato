<?php
require_once "../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");
$idSubFamilia = $_REQUEST['id_sub_familia'];
$sql = "SELECT * FROM sub_familia WHERE id_sub_familia = '$idSubFamilia'";
$result = $conexion->query($sql);
$row = $result->fetch_array();
?>
<form enctype="multipart/form-data" id="form_editar_sub_familia">
    <input type="hidden" name="id_sub_familia" value="<?php echo $row['id_sub_familia']; ?>">
    <input type="hidden" id="familia" value="<?php echo $row['id_familia']; ?>">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="nombre_e" class="form-label">Nombre <span class="required">* </span>:</label>
                <input type="text" class="form-control" id="nombre_e" name="nombre" value="<?php echo $row['nombre']; ?>">
            </div>
            <div class="col-md-12">
                <label for="select-familia_e" class="form-label">Familia <span class="required">* </span>:</label>
                <select class="form-select" id="select-familia_e" name="familia" data-placeholder="Elija una familia">
                </select>
            </div>
        </div>
    </div>
</form>