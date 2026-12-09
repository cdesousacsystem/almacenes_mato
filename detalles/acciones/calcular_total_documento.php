<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

mysqli_set_charset($conex, "utf8");

$tipo = $_POST['tipo'];
$id = $_POST['id'];
$id_documento = intval($id);
$iva = $_POST['iva'] ?? 21;
$recargos = (float)$_POST['recargos'] ?? 0;
$dto1 = (float)$_POST['dto1'] ?? 0;
$dto2 = (float)$_POST['dto2'] ?? 0;
$dto3 = (float)$_POST['dto3'] ?? 0;
$dto4 = (float)$_POST['dto4'] ?? 0;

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

$total_materiales = 0;
$total_descuentos = 0;
$base_imponible = 0;
$iva_importe = 0;
$total_con_iva = 0;

$sqlDetalles = "SELECT * FROM $bdet WHERE $idbd = '$id'";
$resultadoDetalles = $conex->query($sqlDetalles);

while ($filaDetalles = $resultadoDetalles->fetch_assoc()) {
    $total_materiales += round((float)$filaDetalles['importe'], 4);
}

$base_imponible = $total_materiales - $total_descuentos;

foreach ([$dto1, $dto2, $dto3, $dto4] as $dto) {
    if ($dto > 0) {
        $descuento = $base_imponible * ($dto / 100);
        $base_imponible -= $descuento;
        $total_descuentos += $descuento;
    }
}

$iva_importe = $base_imponible * ($iva / 100);

$recargo_importe = $base_imponible * ($recargos / 100);

$total_con_iva = $base_imponible + $iva_importe + $recargo_importe;

if ($bd != "albaranes_pedidos") {
    $sql_update = "UPDATE $bd SET total='$total_con_iva', vbase = '$base_imponible', viva = '$iva_importe', 
                 vrecargos = '$recargo_importe', vdto = '$total_descuentos', vmat = '$total_materiales' WHERE $idbd='$id'";
    $conex->query($sql_update);
} else {
    $sql_update = "UPDATE albaranes_pedidos SET total_albaran = '$total_con_iva' WHERE id='$id'";
    $conex->query($sql_update);
}

echo json_encode([
    "total_materiales" => $total_materiales,
    "total_descuentos" => $total_descuentos,
    "base_imponible" => $base_imponible,
    "iva" => $iva_importe,
    "recargo" => $recargo_importe,
    "total" => $total_con_iva
]);
