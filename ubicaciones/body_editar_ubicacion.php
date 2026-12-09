<?php
require_once "../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idUbicacion = $_REQUEST["id_ubicacion"];
$sql = "SELECT * FROM ubicaciones WHERE id_ubicacion = '$idUbicacion'";
$result = $conexion->query($sql);
$row = $result->fetch_array();
?>
<form enctype="multipart/form-data" id="form_editar_ubicacion">
    <input type="hidden" id="id_ubicacion" name="id_ubicacion" value="<?php echo $idUbicacion; ?>">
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
        </div>
    </div>
</form>