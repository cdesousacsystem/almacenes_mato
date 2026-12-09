<?php
//control errores

session_start();
include("../../includes/conex.php");
$cliente = $_REQUEST['codigo_cliente'];
$sqlc = "select * from clientes where codigo_cliente='$cliente'";
$resc = mysqli_query($conex, $sqlc);
$filac = mysqli_fetch_array($resc);
$valorar  = $filac['activo'];
$nom = $filac['nombre_fiscal'];
if ($nom == "") {
    $nom = $filac['nombre_comercial'];
}
if($filac['bloquear_ventas']!= 's'){
    $vendedor = $_SESSION['login_id'];

    $sqln = mysqli_query($conex, "select numero_borrador from facturas  where id_general='" . $_SESSION['id_general'] . "' order by numero_borrador desc limit 1");
    $filan = mysqli_fetch_array($sqln);
    //obtener valor del iva
    $sqliva = "select valor from tipos_iva where id_iva='" . $filac['iva'] . "'";
    $resiva = mysqli_query($conex, $sqliva);
    $filaiva = mysqli_fetch_array($resiva);
    $iva = $filaiva['valor'];
    $forma_pago = $filac['forma_pago'];
    $tarifa = $filac['tarifa'];

    if (!isset($filan['numero_borrador'])) {
        $filan['numero_borrador'] = 0;
    }
    $numero_borrador = $filan['numero_borrador'];
    $numero_borrador++;
    $sqlnd = "insert into facturas (codigo_cliente,tipo_dato_fact,id_general,iva,numero_borrador,fecha,estado,forma_pago, id_almacen, tarifa_activa, id_vendedor, valorar)values('$cliente','c','1','" . $iva . "','" . $numero_borrador . "','" . date('Y-m-d') . "','abierto','$forma_pago', '1', '$tarifa', '$vendedor', '$valorar')";
    $resnd = mysqli_query($conex, $sqlnd);

    $response = array();
    if ($resnd) {
        $response['success'] = true;
    } else {
        $response['success'] = false;
        $response['message'] = 'Error al insertar en la base de datos';
    }
    //devulelve la id del aviso creado
    $response['id_factura'] = mysqli_insert_id($conex);

    echo json_encode($response);
}else{
    $response['success'] = false;
    $response['message'] = 'El cliente está bloqueado, no se puede crear una factura.';
    echo json_encode($response);
}
?>