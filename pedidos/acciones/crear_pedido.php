<?php
session_start();
require_once "../../includes/conex.php";

$proveedor = $_REQUEST['proveedor'];
$fecha = $_REQUEST['fecha_pedido'];
$iva = $_REQUEST['iva'];
$idAlmacen = $_REQUEST['almacen'];
$idSubAlmacen = $_REQUEST['sub_almacen'];
$estado = $_REQUEST['estado'];
$mostrar_nota = $_REQUEST['mostrar_nota'] ?? 0;
$notas = $_REQUEST['notas'];

$sql = "SELECT numero_pedido FROM pedidos order by id_pedido desc";
$result = $conex->query($sql);
$row = $result->fetch_array();

$num_pedido = $row['numero_pedido'] + 1;

$sqlInsertar = "
    INSERT INTO pedidos (
                         fecha,
                         codigo_proveedor,
                         fecha_envio,
                         fecha_recepcion,
                         obs,
                         mostrar_nota,
                         iva,
                         estado,
                         origen,
                         numero_pedido,
                         id_almacen,
                         id_sub_almacen,
                         vmat,
                         vbase,
                         viva,
                         vdto,
                         total
                         )
                        VALUES (
                                '$fecha',
                                '$proveedor',
                                '',
                                '',
                                '$notas',
                                '$mostrar_nota',
                                '$iva',
                                '$estado',
                                '',
                                '$num_pedido',
                                '$idAlmacen',
                                '$idSubAlmacen',
                                '0',
                                '0',
                                '0',
                                '0',
                                '0'
                        )";
$resultInsertar = $conex->query($sqlInsertar);

if ($resultInsertar) {
    // Obtener el ID del último registro insertado
    $ultimoId = strval(mysqli_insert_id($conex));
}

echo json_encode(['success' => true, 'ultimoId' => $ultimoId]);