<?php
//control errores
include("../../includes/conex.php");

$id_albaranes = $_REQUEST['id_albaran']; // Suponiendo que id_albaran es un array
echo json_encode($id_albaranes);
$response = array();

foreach ($id_albaranes as $id_albaran) {
    $sqlc = "select * from albaranes where id_albaran='$id_albaran'";
    $resc = mysqli_query($conex, $sqlc);
    $filac = mysqli_fetch_array($resc);
    $cliente = $filac['codigo_cliente'];

    $sqln = mysqli_query($conex, "select numero_factura from facturas where id_general='" . $_SESSION['id_general'] . "' order by numero_factura desc limit 1");
    $filan = mysqli_fetch_array($sqln);
    if (!isset($filan['numero_factura'])) {
        $filan['numero_factura'] = 0;
    }
    $numero_factura = $filan['numero_factura'];
    $numero_factura++;

    $sqlnd = "insert into facturas (codigo_cliente, tipo_dato_fact, id_general, iva, numero_factura, fecha, estado, id_almacen, id_sub_almacen, total, id_vendedor) values ('$cliente', 'a', '1', '" . $filac['iva'] . "', '$numero_factura', '" . date('Y-m-d') . "', 'abierto', '1', '" . $filac['id_sub_almacen'] . "', '" . $filac['total'] . "', '" . $filac['id_vendedor'] . "')";
    $resnd = mysqli_query($conex, $sqlnd);

    //idfactura
    $id_factura = mysqli_insert_id($conex);

    //obtengo los detalles del aviso
    $sqld = "select * from albaranes_det where id_albaran='$id_albaran'";
    $resd = mysqli_query($conex, $sqld);
    while ($filad = mysqli_fetch_array($resd)) {
        $sqlndd = "insert into facturas_det (
            id_factura,
            id_articulo,
            lote,
            descripcion,
            coste,
            univen,
            cantidad,
            precio_uni,
            dto,
            importe,
            tarifa,
            iva,
            fabricante,
            codigo_fabricante,
            tipoa,
            quitar,
            linea,
            lorigen,
            idorigen
        ) values (
            '" . $id_factura . "',
            '" . $filad['id_articulo'] . "',
            '" . $filad['lote'] . "',
            '" . $filad['descripcion'] . "',
            '" . $filad['coste'] . "',
            '" . $filad['univen'] . "',
            '" . $filad['cantidad'] . "',
            '" . $filad['precio_uni'] . "',
            '" . $filad['dto'] . "',
            '" . $filad['importe'] . "',
            '" . $filad['tarifa'] . "',
            '" . $filad['iva'] . "',
            '" . $filad['fabricante'] . "',
            '" . $filad['codigo_fabricante'] . "',
            '" . $filad['tipoa'] . "',
            '" . $filad['quitar'] . "',
            '" . $filad['linea'] . "',
            '" . $filad['lorigen'] . "',
            '" . $filad['idorigen'] . "'
        )";
        $resndd = mysqli_query($conex, $sqlndd);
    }

    //INSERTAR EN CONVERTIDOS
    $sqlc = "insert into convertidos (id_factura, id_albaran) values ('$id_factura', '$id_albaran')";
    $resc = mysqli_query($conex, $sqlc);

    if ($resnd) {
        $response[] = array('id_albaran' => $id_albaran, 'success' => true, 'id_factura' => $id_factura);
    } else {
        $response[] = array('id_albaran' => $id_albaran, 'success' => false, 'message' => 'Error al insertar en la base de datos');
    }
}
//si todos los renposnse son true
$success = true;
foreach ($response as $r) {
    if (!$r['success']) {
        $success = false;
        break;
    }
}
if ($success) {
    $respuesta = true;
} else {
    $respuesta = false;
}

echo json_encode($respuesta);
?>