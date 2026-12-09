<?php
require_once "../../includes/conex.php";

$id_pedido1 = $_REQUEST['id_pedido'];  //echo"popo $id_pedido1";

$sqlp = "select * from pedidos where id_pedido='$id_pedido1'";
$resp = mysqli_query($conex, $sqlp);
$filap = mysqli_fetch_array($resp);
$fecha = date("Y-m-d");

$sqln = "select numero_pedido from pedidos order by id_pedido desc limit 1 ";
$resn = mysqli_query($conex, $sqln);
$filan = mysqli_fetch_array($resn);

$numero_pedido = $filan['numero_pedido'] + 1;


$sql = "insert into pedidos (codigo_proveedor,fecha,iva,estado,numero_pedido,id_almacen,id_sub_almacen) values ('" . $filap['codigo_proveedor'] . "', '$fecha', '" . $filap['iva'] . "', 'abierto', '$numero_pedido', '1', '" . $filap['id_sub_almacen'] . "')";
$res = mysqli_query($conex, $sql);

if ($res) {
    $id_pedido  = mysqli_insert_id($conex);

    $sqlp2 = "select * from pedidos_det where (id_pedido='$id_pedido1' and estado !='r')
         or (id_pedido='$id_pedido1' and estado ='r' and cantidad_recibido < cantidad)";
    $resp2 = mysqli_query($conex, $sqlp2);

    while ($filap2 = mysqli_fetch_array($resp2)) {
        $sql4 = "insert into pedidos_det
        (
         id_pedido,
         id_articulo,
         descripcion,
         coste,
         cantidad,
         precio_uni,
         cantidad_recibido,
         dto,
         importe,
         iva
        )
        values
        (
         '" . $id_pedido . "',
         '" . $filap2['id_articulo'] . "',
         '" . $filap2['descripcion'] . "',
         '" . $filap2['coste'] . "',
         '" . ($filap2['cantidad'] - $filap2['cantidad_recibido']) . "',
         '" . $filap2['precio_uni'] . "',
         '0',
         '" . $filap2['dto'] . "',
         '" . $filap2['importe'] / $filap2['cantidad'] * ($filap2['cantidad'] - $filap2['cantidad_recibido']) . "',
         '" . $filap2['iva'] . "'
         )";
        $res4 = mysqli_query($conex, $sql4);
    }

    $sqlu = "update pedidos set origen='p$id_pedido1' where id_pedido='$id_pedido'";
    $resu = mysqli_query($conex, $sqlu);

    $sqlu = "update pedidos set estado='r' where id_pedido='$id_pedido1'";
    $resu = mysqli_query($conex, $sqlu);

    $sqlDetalles = "SELECT * FROM pedidos_det WHERE id_pedido = '$id_pedido'";
    $resultadoDetalles = $conex->query($sqlDetalles);

    $total_materiales = 0;
    $total_descuentos = 0;
    $base_imponible = 0;
    $iva_importe = 0;
    $total_con_iva = 0;

    while ($filaDetalles = $resultadoDetalles->fetch_assoc()) {
        $precio = $filaDetalles['precio_uni'];
        // Calcular descuento de la línea
        $descuento_linea = ($filaDetalles['cantidad'] * $precio) * ($filaDetalles['dto'] / 100);
        $total_descuentos += $descuento_linea;


        $total_materiales += round(($filaDetalles['cantidad'] * $precio), 4);
    }

    $base_imponible = $total_materiales - $total_descuentos;

    $iva_importe = $base_imponible * ($filap['iva'] / 100);

    $total_con_iva = $base_imponible + $iva_importe;

    $sql_totales = "UPDATE pedidos SET vmat = '$total_materiales', vbase = '$base_imponible', viva = '$iva_importe',
                    vdto = '$total_descuentos', total = '$total_con_iva' WHERE id_pedido = '$id_pedido'";
    $resultado_totales = $conex->query($sql_totales);

    echo json_encode(['success' => true, 'message' => '¡Pedido generado correctamente!', 'id_pedido' => $id_pedido]);
} else {
    echo json_encode(['success' => true, 'message' => '¡Ocurrió un error!']);
}