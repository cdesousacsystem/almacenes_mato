<?php
require_once "../includes/conex.php";
require_once "../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idMovimiento = $_REQUEST['id_movimiento'];
$sql = "SELECT movimientos.*, sub_almacenes.id_sub_almacen as almacen FROM movimientos INNER JOIN sub_almacenes ON movimientos.almacen_origen = sub_almacenes.id_sub_almacen WHERE id_movimiento = $idMovimiento";
$resultado = $conexion->query($sql);
$row = $resultado->fetch_array();


$id_sub_almacen = $row['almacen'];


$sql = "SELECT 
    movimientos_det.id_movimiento_det,
    movimientos_det.descripcion,
    articulos.precio_compra,
    movimientos_det.pvp,
    articulos.cod_barra,
    movimientos_det.stock,
    movimientos_det.cantidad_traspasada
FROM 
    movimientos_det
LEFT JOIN 
    articulos ON articulos.id_articulo = movimientos_det.id_articulo
WHERE 
    movimientos_det.id_movimiento = $idMovimiento
";

$resultDET = mysqli_query($conexion, $sql);

$arrayArticulosDET = array();

while ($movimientoDET = mysqli_fetch_assoc($resultDET)) {
    $itemDET = [
        "id_movimiento_det" => $movimientoDET['id_movimiento_det'],
        "descripcion1"      => $movimientoDET['descripcion'],
        "cod_barra"         => $movimientoDET['cod_barra'],
        "stock"             => $movimientoDET['stock'],
        "coste"             => $movimientoDET['precio_compra'],
        "pvp"               => $movimientoDET['pvp'],
        "cantidad"          => $movimientoDET['cantidad_traspasada']
    ];

    $arrayArticulosDET[] = $itemDET;
}


$sql = "SELECT * FROM sub_almacenes";
$resultadoAlmacen = $conexion->query($sql);

$sql = "SELECT * FROM articulos";
$resultadoArticulos = $conexion->query($sql);

ob_start();
include 'tabla/html_articulos_editar.php';
$html_articulos = ob_get_clean();

$cerrado = false;
if ($row['cerrado'] == 'si') {
    $cerrado = 'disabled';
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
        $html_cerrado .='<tr>
                            <td>'.$articuloDET['cod_barra'].'</td>
                            <td>'.$articuloDET['descripcion1'].'</td>
                            <td>'.$articuloDET['stock'].'</td>
                            <td>'.$articuloDET['cantidad'].'</td>
                        </tr>';
    }
    $html_cerrado .= '</tbody>
    </table>
</div>';
}

$html = '<form enctype="multipart/form-data" id="form_editar_movimientos">
    <input type="hidden" name="articulos">
    <input type="hidden" name="id_movimiento" value="'.$idMovimiento.'">
    <input type="hidden" id="id_sub_almacen" value="' . $id_sub_almacen . '">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="fecha" class="form-label">Fecha <span class="required">* </span>:</label>
                <input type="date" class="form-control" id="fecha" name="fecha" ' . $cerrado . ' value="' . $row['fecha'] . '">
            </div>
            <div class="col-md-4 mb-3">
                <label for="almacen_origen" class="form-label">Almacen :</label>
                <select class="form-select" name="almacen_origen" id="select-almacen_e" ' . $cerrado . '>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label for="cerrado" class="form-label">Estado :</label>
                <select class="form-select" id="cerrado" name="cerrado" ' . $cerrado . '>';
if ($row['cerrado'] == 'si') {
    $html .= '<option value="no">Abierto</option>
            <option value="si" selected>Cerrado</option>';
} else {
    $html .= '<option value="no">Abierto</option><option value="si">Cerrado</option>';
}
$html .= '</select>
            </div>
            <div class="col-md-12">
                <label for="nota" class="form-label">Nota:</label>
                <textarea class="form-control" id="nota" name="nota" rows="2" ' . $cerrado . '>' . $row['nota'] . '</textarea>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-12 mb-3">
            ' . ($cerrado ? $html_cerrado : $html_articulos) . '
            </div>
        </div>
    </div>
</form>';
echo json_encode(['htmlContent' => $html, 'articulos' => $arrayArticulosDET, 'cerrado' => $cerrado]);
