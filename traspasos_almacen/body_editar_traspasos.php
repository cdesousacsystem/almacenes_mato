<?php
require_once "../includes/conex.php";
require_once "../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idTraspaso = $_REQUEST['id_traspaso'];
$sql = "SELECT * FROM traspaso WHERE id_traspaso = $idTraspaso";
$resultado = $conexion->query($sql);
$row = $resultado->fetch_array();

$sqlDet = "SELECT td.*, a.cod_barra FROM traspaso_det td LEFT JOIN articulos a ON a.id_articulo = td.id_articulo WHERE td.id_traspaso = '$idTraspaso'";

$resultDet = mysqli_query($conexion, $sqlDet);

$arrayArticulosDET = array();

while ($movimientoDET = mysqli_fetch_assoc($resultDet)) {
    $itemDET = [
        "descripcion1" => $movimientoDET['descripcion'],
        "cod_barra" => $movimientoDET['cod_barra'] ?? '',
        "stock" => $movimientoDET['stock'],
        "cantidad" => $movimientoDET['cantidad_traspasada']
    ];

    $arrayArticulosDET[] = $itemDET;
}

$cerrado = "disabled";
$html_cerrado = '<hr>
<div class="p-3 row">
    <table class="table">
        <thead>
            <tr>
                <th>Codigo de Barras</th>
                <th>Descripción</th>
                <th>Stock</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>';
foreach ($arrayArticulosDET as $articuloDET) {
    $html_cerrado .= '<tr>
                            <td>' . $articuloDET['cod_barra'] . '</td>
                            <td>' . $articuloDET['descripcion1'] . '</td>
                            <td>' . $articuloDET['stock'] . '</td>
                            <td>' . $articuloDET['cantidad'] . '</td>
                        </tr>';
}
$html_cerrado .= '</tbody>
    </table>
</div>';

$html = '<form enctype="multipart/form-data" id="form_editar_movimientos">
    <input type="hidden" name="articulos">
    <input type="hidden" name="id_traspaso" value="' . $idTraspaso . '">
    <input type="hidden" id="id_sub_almacen" value="' . $row['almacen_origen'] . '">
    <input type="hidden" id="id_sub_almacen_2" value="' . $row['almacen_destino'] . '">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="fecha_e" class="form-label">Fecha <span class="required">* </span>:</label>
                <input type="date" class="form-control" id="fecha_e" name="fecha" ' . $cerrado . ' value="' . $row['fecha'] . '">
            </div>
            <div class="col-md-6 mb-3">
                <label for="almacen_origen" class="form-label">Almacen origen  <span class="required">* </span></label>
                <select class="form-select" name="almacen_origen" id="select-almacen_e" ' . $cerrado . '>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="almacen_origen" class="form-label">Almacen destino  <span class="required">* </span>:</label>
                <select class="form-select" name="almacen_origen" id="select-almacen_2_e" ' . $cerrado . '>
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-12 mb-3">
            ' . $html_cerrado . '
            </div>
        </div>
    </div>
</form>';
echo json_encode(['htmlContent' => $html, 'articulos' => $arrayArticulosDET, 'cerrado' => $cerrado]);
