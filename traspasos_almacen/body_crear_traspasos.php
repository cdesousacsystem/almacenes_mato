<?php
require_once "../includes/conex.php";
require_once "../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sql = "SELECT * FROM sub_almacenes";
$resultado = $conexion->query($sql);

$sql = "SELECT * FROM articulos";
$resultadoArticulos = $conexion->query($sql);

ob_start();
include 'tabla/html_articulos.php';
$html_articulos = ob_get_clean();

$hoy = date("Y-m-d");

$html= '
<form enctype="multipart/form-data" id="form_crear_traspasos">
    <input type="hidden" name="articulos">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="fecha" class="form-label">Fecha <span class="required">* </span>:</label>
                <input type="date" class="form-control" id="fecha" name="fecha" value="' . $hoy . '">
            </div>
            <div class="col-md-6 mb-3">
                <label for="select-almacen" class="form-label">Almacen origen  <span class="required">* </span>:</label>
                <select class="form-select" name="almacen_origen" id="select-almacen" data-placeholder="Elija un almacén de origen">
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="select-almacen_2" class="form-label">Almacen destino  <span class="required">* </span>:</label>
                <select class="form-select" name="almacen_destino" id="select-almacen_2" data-placeholder="Elija un almacén de destino">
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-12 mb-3">
            '.$html_articulos.'
            </div>
        </div>
    </div>
</form>';
echo json_encode(['htmlContent' => $html]);
?>