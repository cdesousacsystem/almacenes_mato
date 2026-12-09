<?php
require_once "../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");
$idSubTipo = $_REQUEST['id_sub_tipo'];
$sql = "SELECT * FROM sub_tipo WHERE id_sub_tipo = '$idSubTipo'";
$result = $conexion->query($sql);
$row = $result->fetch_array();
?>
<form enctype="multipart/form-data" id="form_editar_sub_tipo">
    <input type="hidden" name="id_sub_tipo" value="<?php echo $row['id_sub_tipo']; ?>">
    <input type="hidden" id="tipo" value="<?php echo $row['id_tipo']; ?>">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="nombre_e" class="form-label">Nombre <span class="required">* </span>:</label>
                <input type="text" class="form-control" id="nombre_e" name="nombre" value="<?php echo $row['nombre']; ?>">
            </div>
            <div class="col-md-12 mb-3">
                <label for="select-tipo_e" class="form-label">Tipo <span class="required">* </span>:</label>
                <select class="form-select" id="select-tipo_e" name="tipo" data-placeholder="Elija una tipo">
                </select>
            </div>
            <div class="col-md-12">
                <label for="descripcion_e" class="form-label">Descripción:</label>
                <textarea class="form-control" id="descripcion_e" name="descripcion" rows="3"><?php echo $row['descripcion']; ?></textarea>
            </div>
        </div>
    </div>
</form>