<?php
session_start();
require_once "../../includes/conex.php";
$idPedido = $_REQUEST['id_pedido'];
$proveedor = $_REQUEST['proveedor'];
$fecha = $_REQUEST['fecha_pedido'];
$iva = $_REQUEST['iva'];
$idAlmacen = $_REQUEST['almacen'];
$idSubAlmacen = $_REQUEST['sub_almacen'];
$estado = $_REQUEST['estado'];
$mostrar_nota = $_REQUEST['mostrar_nota'] ?? 0;
$notas = $_REQUEST['notas'];
$vmat = $_REQUEST['vmat'];
$vdto = $_REQUEST['vdto'];
$vbase = $_REQUEST['vbase'];
$viva = $_REQUEST['viva'];
$total = $_REQUEST['total'];
$estadoAnterior = $_REQUEST['estado_anterior'] ?? '';
$fechaEnvioUpdate = "";

$sqlEstadoActual = "SELECT estado FROM pedidos WHERE id_pedido = '$idPedido' LIMIT 1";
$resultEstadoActual = $conex->query($sqlEstadoActual);
if ($resultEstadoActual && $rowEstadoActual = $resultEstadoActual->fetch_assoc()) {
    $estadoAnterior = $rowEstadoActual['estado'];
}

if ($estadoAnterior === 'abierto') {
    $estado = 'enviado';
    $fechaHoy = date('Y-m-d');
    $fechaEnvioUpdate = ", fecha_envio = '$fechaHoy'";
}

$sqlUpdate = "
    UPDATE pedidos 
    SET 
        fecha = '$fecha',
        codigo_proveedor = '$proveedor',
        obs = '$notas',
        mostrar_nota = '$mostrar_nota',
        iva = '$iva',
        estado = '$estado',
        id_almacen = '$idAlmacen',
        id_sub_almacen = '$idSubAlmacen',
        vmat = '$vmat',
        vdto = '$vdto',
        vbase = '$vbase',
        viva = '$viva',
        total = '$total'
        $fechaEnvioUpdate
    WHERE id_pedido = '$idPedido'
";
$resultUpdate = $conex->query($sqlUpdate);

if ($resultUpdate) {
    echo json_encode(['success' => true, 'id_pedido' => $idPedido]);
} else {
    echo json_encode(['success' => false, 'message' => $conex->error]);
}
