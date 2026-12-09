<?php
require_once "../includes/conex.php";

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");
$id = $_REQUEST['id_detalle'];
$tipo = $_REQUEST['tipo'];
$almacen = $_POST['almacen'] ?? '1';
$sub_almacen = $_POST['sub_almacen'] ?? '1';

switch ($tipo) {
    case 'presupuesto':
        $table = 'presupuestos_det';
        $id_table = 'id_presupuesto_det';
        break;
    case 'albaran':
        $table = 'albaranes_det';
        $id_table = 'id_albaran_det';
        break;
    case 'factura_simplificada':
        $table = "facturas_simplificadas_det";
        $id_table = "id_factura_det";
        break;
    case 'factura':
        $table = 'facturas_det';
        $id_table = 'id_factura_det';
        break;
    case 'factura_rect':
        $table = 'facturas_rect_det';
        $id_table = 'id_factura_det';
        break;
    case 'pedido':
        $table = 'pedidos_det';
        $id_table = 'id_pedido_det';
        break;
    case 'albaran_pedido':
        $table = 'albaranes_pedidos_det';
        $id_table = 'id_albaranp_det';
        break;
}

if ($tipo != 'presupuesto' && $tipo != 'pedido') {
//treemos el detalle y obtenemos todos los datos de su registro
    $sqlDatos = "SELECT * FROM $table WHERE $id_table = '$id'";
    $resultDatos = $conex->query($sqlDatos);
    $rowDatos = $resultDatos->fetch_array();

    $sqlStock = "UPDATE stock SET
                cantidad = cantidad + '{$rowDatos['cantidad']}'
                WHERE id_articulo = '{$rowDatos['id_articulo']}'
                AND id_almacen = '$almacen'
                AND id_sub_almacen = '$sub_almacen'";
    $resultStock = $conex->query($sqlStock);
}
// Obtenemos el detalle y su campo idorigen
$sqlDetalle = "SELECT coste, precio_uni, importe FROM $table WHERE $id_table = '$id' LIMIT 1";

$resultDetalle = $conex->query($sqlDetalle);
$rowDetalle = $resultDetalle ? $resultDetalle->fetch_assoc() : null;

$sql = mysqli_query($conex, "delete from $table where $id_table='$id' limit 1");


if ($sql) {
    echo json_encode(array('success' => true, 'message' => '¡Registro eliminado correctamente!'));
} else {
    echo json_encode(array('success' => false, 'message' => '¡Ha ocurrido un error!'));
}

?>