<?php
require_once "../../includes/conex.php";

$id = $_REQUEST['id'];
$id_prov = $_REQUEST['id_prov'];
$add_albaran = isset($_REQUEST['add_albaran']) ? $_REQUEST['add_albaran'] : 'n';
$numero_albaran_p = $_REQUEST['numero_albaran_p'];
$fecha_albaran_p = $_REQUEST['fecha_albaran_p'];
$total_p = $_REQUEST['total_p'];

if ($_REQUEST['apvp'] == 's')
    $apvp = $_REQUEST['apvp'];
else
    $apvp = 'n';

$fecha = date("Y-m-d");

$num = $_REQUEST['num'];
$itemsAlbaran = [];

for ($i = 0; $i <= $num; $i++) {
    $precio = $_REQUEST['precio_' . $i];
    $dto = $_REQUEST['dto_' . $i];

    $cant = $_REQUEST['cantidad_' . $i];
    $imat = $_REQUEST['mat_' . $i];
    $item = isset($_REQUEST['item_' . $i]) ? $_REQUEST['item_' . $i] : '';
    $idd = $_REQUEST['idd_' . $i];

    if ($item == "si") {
        $itemsAlbaran[] = [
            'id_pedido_det' => $idd,
            'cantidad' => $cant
        ];

        $up = mysqli_query($conex, "UPDATE pedidos_det SET cantidad_recibido = cantidad_recibido + '$cant', dto='$dto', 
                                            fecha_recepcion='$fecha', estado='r' WHERE id_pedido_det='$idd'");

        $up3 = mysqli_query($conex, "update pedidos set estado='r', fecha_recepcion='$fecha' where id_pedido='$id'");

        $sqluni22 = "select * from articulos where id_articulo = '$imat'";
        $resuni22 = mysqli_query($conex, $sqluni22);
        $filauni22 = mysqli_fetch_array($resuni22);
        $id_articulo22 = $imat;

        //ver almacenes
        $sqla = "select * from pedidos where id_pedido='$id' ";
        $resa = mysqli_query($conex, $sqla);
        $filaa = mysqli_fetch_array($resa);
        $id_almacen = $filaa['id_almacen'];
        $id_sub_almacen = $filaa['id_sub_almacen'];

        //crear en stock
        $sqlver = "select count(id_stock) as num from stock
                   where id_articulo='" . $id_articulo22 . "'
                   and id_almacen='$id_almacen'
                   and id_sub_almacen='$id_sub_almacen'";

        $resver = mysqli_query($conex, $sqlver);
        $filaver = mysqli_fetch_array($resver);

        if ($filaver['num'] == 0) {
            $sqlin = "insert into stock
                        (
                            id_articulo,
                            id_almacen,
                            id_sub_almacen,
                            cantidad
                        )
                        values
                        (
                            '" . $id_articulo22 . "',
                            '$id_almacen',
                            '$id_sub_almacen',
                            '0'
                        )";
            $resin = mysqli_query($conex, $sqlin);
        }

/////////////////////***************////////////////////////

        $sql3 = "update stock set cantidad=(cantidad + $cant) where id_articulo='$id_articulo22' 
                    and id_almacen='$id_almacen' and id_sub_almacen='$id_sub_almacen'";
        // echo $sql3;
        $qry3 = mysqli_query($conex, $sql3);

        // si se modifica valores o no
        $nocambia = isset($_REQUEST['no_cambia_' . $i]) ? $_REQUEST['no_cambia_' . $i] : '';
        if ($nocambia != 'si') {
            $up3 = mysqli_query($conex, "UPDATE articulos SET precio_compra = '$precio' WHERE id_articulo = '$id_articulo22'");
        }
    }
}

if ($add_albaran != 'n') {
    $total_p = $total_p * 1.21;
    $sql_albaran = "INSERT INTO albaranes_pedidos (
                               codigo_proveedor,
                               id_pedido,
                               numero_albaran,
                               total_albaran,
                               fecha,
                               facturado,
                               id_pago
                               ) VALUES (
                                         '$id_prov',
                                         '$id',
                                         '$numero_albaran_p',
                                         '$total_p',
                                         '$fecha_albaran_p',
                                         'no',
                                         0
                               )";
    $qry_albaran = mysqli_query($conex, $sql_albaran);

    if ($qry_albaran) {
        $idAlbaranPedido = mysqli_insert_id($conex);

        foreach ($itemsAlbaran as $itemAlbaran) {
            $idPedidoDet = $itemAlbaran['id_pedido_det'];
            $cantidadRecibida = $itemAlbaran['cantidad'];

            $sqlDetallePedido = "SELECT * FROM pedidos_det WHERE id_pedido_det = '$idPedidoDet' LIMIT 1";
            $resDetallePedido = mysqli_query($conex, $sqlDetallePedido);
            $detallePedido = mysqli_fetch_assoc($resDetallePedido);

            if (!$detallePedido) {
                continue;
            }

            $importeLinea = 0;
            if ($detallePedido['cantidad'] != 0) {
                $importeLinea = ($detallePedido['importe'] / $detallePedido['cantidad']) * $cantidadRecibida;
            }

            $sqlDetalleAlbaran = "INSERT INTO albaranes_pedidos_det (
                                    id_albaran_pedido,
                                    id_articulo,
                                    descripcion,
                                    coste,
                                    cantidad,
                                    precio_uni,
                                    dto,
                                    importe,
                                    iva
                                  ) VALUES (
                                    '$idAlbaranPedido',
                                    '" . $detallePedido['id_articulo'] . "',
                                    '" . mysqli_real_escape_string($conex, $detallePedido['descripcion']) . "',
                                    '" . $detallePedido['coste'] . "',
                                    '$cantidadRecibida',
                                    '" . $detallePedido['precio_uni'] . "',
                                    '" . $detallePedido['dto'] . "',
                                    '$importeLinea',
                                    '" . $detallePedido['iva'] . "'
                                  )";
            mysqli_query($conex, $sqlDetalleAlbaran);
        }
    }
}

echo json_encode(['success' => true, 'id_pedido' => $id]);