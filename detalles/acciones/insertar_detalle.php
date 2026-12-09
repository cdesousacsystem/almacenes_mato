<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

mysqli_set_charset($conex, "utf8");

$detalle = json_decode($_POST['detalle'], true);
$tipo = $_POST['tipo'];
$id = $_POST['id'];
$iva = $_POST['iva'];
$almacen = $_POST['almacen'] ?? '1';
$sub_almacen = $_POST['sub_almacen'] ?? '1';

switch ($tipo) {
    case 'albaran':
        $bd = "albaranes";
        $bdet = "albaranes_det";
        $idbd = "id_albaran";
        $idbdet = "id_albaran_det";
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

$sqlInsertarDetalle = "INSERT INTO $bdet (
                                            $idbd,
                                            id_articulo,
                                            descripcion,
                                            coste,
                                            cantidad,
                                            precio_uni,
                                            dto,
                                            importe,
                                            iva
                                        ) VALUES (
                                            '$id',
                                            '" . $detalle['id_articulo'] . "',
                                            '" . $detalle['descripcion'] . "',
                                            '" . $detalle['coste'] . "',
                                            '" . $detalle['cantidad'] . "',
                                            '" . $detalle['precio'] . "',
                                            '" . $detalle['dto'] . "',
                                            '" . $detalle['importe'] . "',
                                            '$iva'
                                        )";
$resultInsertarDetalle = $conex->query($sqlInsertarDetalle);

if ($tipo != 'presupuesto' && $tipo != 'pedido' && $tipo != 'albaran_pedido') {
    //consulta para restar stock de los articulos
    // Verifica si el registro existe en la tabla stock
    $sqlCheckStock = "SELECT COUNT(*) as count FROM stock 
                                    WHERE id_articulo = '" . $detalle['id_articulo'] . "' 
                                    AND id_almacen = '$almacen' 
                                    AND id_sub_almacen = '$sub_almacen'";
    $resultCheckStock = $conex->query($sqlCheckStock);
    $rowCheckStock = $resultCheckStock->fetch_assoc();

    if ($rowCheckStock['count'] > 0) {
        // Si el registro existe, actualiza la cantidad
        $sqlStock = "UPDATE stock SET
                            cantidad = cantidad - '" . $detalle['cantidad'] . "'
                            WHERE id_articulo = '" . $detalle['id_articulo'] . "'
                            AND id_almacen = '$almacen'
                            AND id_sub_almacen = '$sub_almacen'";
        $resultStock = $conex->query($sqlStock);
    } else {
        // Si el registro no existe, inserta un nuevo registro con cantidad inicial 0
        $sqlInsertStock = "INSERT INTO stock (
                            id_articulo, 
                            id_almacen, 
                            id_sub_almacen, 
                            cantidad
                        ) VALUES (
                            '" . $detalle['id_articulo'] . "', 
                            '$almacen', 
                            '$sub_almacen', 
                            0
                        )";
        $resultInsertStock = $conex->query($sqlInsertStock);

        // Luego actualiza la cantidad
        $sqlStock = "UPDATE stock SET
                            cantidad = cantidad - '" . $detalle['cantidad'] . "'
                            WHERE id_articulo = '" . $detalle['id_articulo'] . "'
                            AND id_almacen = '$almacen'
                            AND id_sub_almacen = '$sub_almacen'";
        $resultStock = $conex->query($sqlStock);
    }
}

if ($resultInsertarDetalle) {
    echo json_encode(['success' => true, "tabla" => $bdet, "columna" => $idbd, "columna2" => $idbdet, "id" => $id]);
} else {
    echo json_encode(['success' => false, 'message' => $conex->error]);
}
