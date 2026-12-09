<?php
require_once "../../includes/conex.php";

$numFactura = $_REQUEST["num_factura"];
$serie = $_REQUEST["serie"];
$fechaFactura = $_REQUEST["fecha_factura"];
$proveedor = $_REQUEST["proveedor"];
$concepto = $_REQUEST["concepto"];
$banco = $_REQUEST["banco"];
$total = $_REQUEST["total"];
$fechaVencimiento1 = $_REQUEST["fecha_vencimiento_1"];
$valor1 = $_REQUEST["valor_1"];
$fechaPago1 = $_REQUEST["fecha_pago_1"];
$fechaVencimiento2 = $_REQUEST["fecha_vencimiento_2"];
$valor2 = $_REQUEST["valor_2"];
$fechaPago2 = $_REQUEST["fecha_pago_2"];
$fechaVencimiento3 = $_REQUEST["fecha_vencimiento_3"];
$valor3 = $_REQUEST["valor_3"];
$fechaPago3 = $_REQUEST["fecha_pago_3"];
$fechaVencimiento4 = $_REQUEST["fecha_vencimiento_4"];
$valor4 = $_REQUEST["valor_4"];
$fechaPago4 = $_REQUEST["fecha_pago_4"];
$fechaVencimiento5 = $_REQUEST["fecha_vencimiento_5"];
$valor5 = $_REQUEST["valor_5"];
$fechaPago5 = $_REQUEST["fecha_pago_5"];
$fechaVencimiento6 = $_REQUEST["fecha_vencimiento_6"];
$valor6 = $_REQUEST["valor_6"];
$fechaPago6 = $_REQUEST["fecha_pago_6"];
$registrosAlbaranes = json_decode($_REQUEST["registros_albaranes"] ?? "[]", true);

$sql = "insert into pagos_facturas_proveedor
        (
            numero_factura,
            serie,
            codigo_proveedor,
            id_banco,
            concepto,
            fecha_pago_1,
            valor_pago_1,
            pago1,
            fecha_pago_2,
            valor_pago_2,
            pago2,
            fecha_pago_3,
            valor_pago_3,
            pago3,
            fecha_pago_4,
            valor_pago_4,
            pago4,
             fecha_pago_5,
             valor_pago_5,
             pago5,
             fecha_pago_6,
             valor_pago_6,
             pago6,
             total,
             fecha_factura
        )
        VALUES
        (
            '$numFactura',
            '$serie',
            '$proveedor',
            '$banco',
            '$concepto',
            '$fechaVencimiento1',
            '$valor1',
            '$fechaPago1',
            '$fechaVencimiento2',
            '$valor2',
            '$fechaPago2',
            '$fechaVencimiento3',
            '$valor3',
            '$fechaPago3',
            '$fechaVencimiento4',
            '$valor4',
            '$fechaPago4',
            '$fechaVencimiento5',
            '$valor5',
            '$fechaPago5',
            '$fechaVencimiento6',
            '$valor6',
            '$fechaPago6',
            '$total',
            '$fechaFactura'
        )";
$result = mysqli_query($conex, $sql);

if ($result) {
    // Obtener el ID del último registro insertado
    $ultimoId = strval(mysqli_insert_id($conex));

    if (is_array($registrosAlbaranes)) {
        foreach ($registrosAlbaranes as $registro) {
            $sqlRegistros = "UPDATE albaranes_pedidos SET facturado = 'si', id_pago = '$ultimoId' WHERE id = '$registro'";
            mysqli_query($conex, $sqlRegistros);
        }
    }

    echo json_encode(['success' => true, 'ultimoId' => $ultimoId]);
} else {
    echo json_encode(['success' => false, 'error' => $conex->error]);
}
