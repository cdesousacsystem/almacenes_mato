<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

mysqli_set_charset($conex, "utf8");

$detalle = json_decode($_POST['detalle'], true);
$tipo = $_POST['tipo'];
$id_detalle = $_POST['id_detalle'];
$almacen = $_POST['almacen'] ?? '1';
$sub_almacen = $_POST['sub_almacen'] ?? '1';

switch ($tipo) {
    case 'albaran':
        $bd = "albaranes";
        $bdet = "albaranes_det";
        $idbd = "id_albaran";
        $idbdet = "id_albaran_det";
        break;
    case 'factura_simplificada':
        $bd = "facturas_simplificadas";
        $bdet = "facturas_simplificadas_det";
        $idbd = "id_factura";
        $idbdet = "id_factura_det";
        break;
    case 'factura':
        $bd = "facturas";
        $bdet = "facturas_det";
        $idbd = "id_factura";
        $idbdet = "id_factura_det";
        break;
    case 'factura_r':
        $bd = "facturas_rect";
        $bdet = "facturas_rect_det";
        $idbd = "id_factura";
        $idbdet = "id_factura_det";
        break;
    case 'presupuesto':
        $bd = "presupuestos";
        $bdet = "presupuestos_det";
        $idbd = "id_presupuesto";
        $idbdet = "id_presupuesto_det";
        break;
    case 'pedido':
        $bd = "pedidos";
        $bdet = "pedidos_det";
        $idbd = "id_pedido";
        $idbdet = "id_pedido_det";
        break;
    case 'albaran_pedido':
        $bd = "albaranes_pedidos";
        $bdet = "albaranes_pedidos_det";
        $idbd = "id_albaran_pedido";
        $idbdet = "id_albaranp_det";
        break;
}

$sqlDet = "SELECT * FROM $bdet WHERE $idbdet = '$id_detalle'";
$resultDet = mysqli_query($conex, $sqlDet);
$rowDet = mysqli_fetch_array($resultDet);
$id_articulo = $rowDet['id_articulo'];
$cantidadOld = $rowDet['cantidad'];
$id = $rowDet[$idbd];
$coste_old = $rowDet['coste'];
$precio_old = $rowDet['precio_uni'];
$importe_old = $rowDet['importe'];

$actualizarDescuentos = '';
if (array_key_exists('descuento2', $detalle) && array_key_exists('descuento3', $detalle)) {
    $actualizarDescuentos = "dto2 = '" . $detalle['descuento2'] . "',
        dto3 = '" . $detalle['descuento3'] . "',";
}

// Preparar la consulta SQL para actualizar los datos
$sql = "UPDATE $bdet SET 
        descripcion = '" . $detalle['descripcion'] . "',
        cantidad = '" . $detalle['cantidad'] . "',
        coste = '" . $detalle['coste'] . "',
        precio_uni = '" . $detalle['precio'] . "', 
        dto = '" . $detalle['descuento'] . "',
        $actualizarDescuentos
        importe = '" . $detalle['importe'] . "'
        WHERE $idbdet = '$id_detalle'";

$result = mysqli_query($conex, $sql);

$cantidad = $detalle['cantidad'];

if ($tipo != 'presupuesto' && $tipo != 'pedido' && $tipo != 'albaran_pedido') {
    $sqlStock = "UPDATE stock set cantidad = (cantidad + $cantidadOld -$cantidad) WHERE id_articulo = '$id_articulo' AND id_almacen = '$almacen' and id_sub_almacen = '$sub_almacen'";
    $resultStock = mysqli_query($conex, $sqlStock);
}
// Cerrar la conexión
$conex->close();


if ($result) {
    echo json_encode(['success' => true, "tabla" => $bdet, "columna" => $idbd, "columna2" => $idbdet, "id" => $id]);
} else {
    echo json_encode(['success' => false, 'message' => $conex->error]);
}
?>
