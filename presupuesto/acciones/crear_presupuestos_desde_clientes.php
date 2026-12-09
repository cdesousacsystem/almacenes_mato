<?php
//control errores

session_start();
include("../../includes/conex.php");
$cliente = $_REQUEST['codigo_cliente'];
$sqlc = "select * from clientes where codigo_cliente='$cliente'";
$resc = mysqli_query($conex, $sqlc);
$filac = mysqli_fetch_array($resc);
$nom = $filac['nombre_fiscal'];
$forma_pago = $filac['forma_pago'];
$tarifa = $filac['tarifa'];
$cif = $filac['cif'];
$telefono = $filac['telefono'];
$valorar  = $filac['activo'];
if ($nom == "") {
    $nom = $filac['nombre_comercial'];
}
if($filac['bloquear_ventas']!= 's'){
    $vendedor = $_SESSION['login_id'];

    $sqln = mysqli_query($conex, "select numero_presupuesto from presupuestos  where id_general='" . $_SESSION['id_general'] . "' order by numero_presupuesto desc limit 1");
    $filan = mysqli_fetch_array($sqln);
    if ($filan['numero_presupuesto'] == 0) {
        $filan['numero_presupuesto'] = 1;
    }
    //obtener el valor del iva
    $sqliva = "select valor from tipos_iva where id_iva='" . $filac['iva'] . "'";
    $resiva = mysqli_query($conex, $sqliva);
    $filaiva = mysqli_fetch_array($resiva);
    $iva = $filaiva['valor'];
    $numero_presupuesto = $filan['numero_presupuesto'];
    $numero_presupuesto++;
    $sqlnd = "insert into presupuestos (estado, codigo_cliente,nombre_cliente, cif_cliente, tel_cliente,tipo_dato_fact,id_general,iva,numero_presupuesto,fecha_pedido,fecha,forma_pago,tarifa_activa,id_vendedor,valorar)values('abierto', '$cliente','$nom', '$cif', '$telefono','c','1','" . $iva . "','" . $numero_presupuesto . "','" . date('Y-m-d') . "','" . date('Y-m-d') . "','$forma_pago','$tarifa','$vendedor','$valorar')";
    $resnd = mysqli_query($conex, $sqlnd);

    $response = array();
    if ($resnd) {
        $response['success'] = true;
    } else {
        $response['success'] = false;
        $response['message'] = 'Error al insertar en la base de datos';
    }
    //devulelve la id del aviso creado
    $response['id_presupuesto'] = mysqli_insert_id($conex);

    echo json_encode($response);
}else {
    $response = array(
        'success' => false,
        'message' => 'El cliente está bloqueado, no se puede crear un presupuesto.'
    );
    echo json_encode($response);
}
?>