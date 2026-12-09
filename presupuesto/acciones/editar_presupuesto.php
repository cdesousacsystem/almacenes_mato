<?php

function swapCommasAndDots($value)
{
    $value = str_replace(',', '', $value);
    return $value;
}

session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";
//control de errores

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

$values = [
    'codigoCliente' => $_POST['codigo_cliente'],
    'fecha' => $_POST['fecha'],
    'iva' => $_POST['iva'],
    'almacen' => $_POST['id_almacen'],
    'sub_almacen' => $_POST['id_sub_almacen'],
    'vendedor' => $_POST['id_vendedor'],
    'formapago' => $_POST['forma_pago'],
    'estado' => $_POST['estado'],
    'tarifa' => $_POST['tarifa_activa'],
    'valorar_presupuesto' => $_POST['valorar'],
    'notas' => $_POST['notas'],
    'subtotal' => $_POST['vmat'],
    'descuentos' => $_POST['vdto'],
    'base' => $_POST['vbase'],
    'viva' => $_POST['viva'],
    'total' => $_POST['total']
];

$estado = $values['estado'];

if (!isset($values['codigoCliente']) || !isset($values['iva'])) {
    echo "Error rellene los campos obligatorios";
} else {
    $id_presupuesto = $_POST['id_presupuesto'];

    $sql = "UPDATE presupuestos SET
            codigo_cliente = '{$values['codigoCliente']}',
            id_almacen = '{$values['almacen']}',
            id_sub_almacen = '{$values['sub_almacen']}',
            tarifa_activa = '{$values['tarifa']}',
            forma_pago = '{$values['formapago']}',
            id_vendedor = '{$values['vendedor']}',
            iva = '{$values['iva']}',
            estado = '{$values['estado']}',
            notas = '{$values['notas']}',
            total = '{$values['total']}',
            valorar = '{$values['valorar_presupuesto']}',
            vmat = '{$values['subtotal']}',
            vdto = '{$values['descuentos']}',
            viva = '{$values['viva']}',
            vbase = '{$values['base']}'
        WHERE id_presupuesto = '$id_presupuesto'";
    $resultActualizar = $conex->query($sql);

    if ($resultActualizar) {
        echo json_encode(['success' => true, 'id_presupuesto' => $values['id_presupuesto']]);
    }
}

