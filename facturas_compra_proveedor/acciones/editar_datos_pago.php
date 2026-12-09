<?php
require_once "../../includes/conex.php";

$id = $_REQUEST["id"];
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


$sql = "UPDATE pagos_facturas_proveedor SET
            numero_factura = '$numFactura',
            serie = '$serie',
            codigo_proveedor = '$proveedor',
            id_banco = '$banco',
            concepto = '$concepto',

            fecha_pago_1 = '$fechaVencimiento1',
            valor_pago_1 = '$valor1',
            pago1 = '$fechaPago1',

            fecha_pago_2 = '$fechaVencimiento2',
            valor_pago_2 = '$valor2',
            pago2 = '$fechaPago2',

            fecha_pago_3 = '$fechaVencimiento3',
            valor_pago_3 = '$valor3',
            pago3 = '$fechaPago3',

            fecha_pago_4 = '$fechaVencimiento4',
            valor_pago_4 = '$valor4',
            pago4 = '$fechaPago4',

            fecha_pago_5 = '$fechaVencimiento5',
            valor_pago_5 = '$valor5',
            pago5 = '$fechaPago5',

            fecha_pago_6 = '$fechaVencimiento6',
            valor_pago_6 = '$valor6',
            pago6 = '$fechaPago6',

            total = '$total',
            fecha_factura = '$fechaFactura'

        WHERE id = '$id'";
$result = mysqli_query($conex, $sql);

if ($result) {
    if (is_array($registrosAlbaranes)) {
        foreach ($registrosAlbaranes as $registro) {
            $sqlRegistros = "UPDATE albaranes_pedidos SET facturado = 'si', id_pago = '$id' WHERE id = '$registro'";
            mysqli_query($conex, $sqlRegistros);
        }
    }

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $conex->error]);
}
