<?php

function swapCommasAndDots($value)
{
    $value = str_replace(',', '', $value);
    return $value;
}

function postValue($key, $default = '')
{
    return $_POST[$key] ?? $default;
}

session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";
//control de errores

if ($conex->connect_error) {
    die("Error de conexion: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

$values = [
    'id_factura' => postValue('id_factura'),
    'codigoCliente' => postValue('codigo_cliente'),
    'fecha' => postValue('fecha'),
    'iva' => postValue('iva'),
    'almacen' => postValue('id_almacen'),
    'sub_almacen' => postValue('id_sub_almacen'),
    'vendedor' => postValue('id_vendedor'),
    'formapago' => postValue('forma_pago'),
    'estado' => postValue('estado'),
    'tarifa' => postValue('tarifa_activa'),
    'notas' => postValue('notas'),
    'subtotal' => swapCommasAndDots(postValue('vmat', 0)),
    'mano_obra' => swapCommasAndDots(postValue('vmano', 0)),
    'descuentos' => swapCommasAndDots(postValue('vdto', 0)),
    'base' => swapCommasAndDots(postValue('vbase', 0)),
    'viva' => swapCommasAndDots(postValue('viva', 0)),
    'total' => swapCommasAndDots(postValue('total', 0))
];

if (empty($values['codigoCliente']) || $values['iva'] === '' || empty($values['id_factura'])) {
    echo "Error rellene los campos obligatorios";
} else {
    $numeroFactura = 0;
    $fechaFactura = $values['fecha'];

    if ($values['estado'] === 'cerrado') {
        $sqlFacturaActual = "SELECT numero_factura FROM facturas WHERE id_factura = '{$values['id_factura']}'";
        $resultFacturaActual = $conex->query($sqlFacturaActual);
        $rowFacturaActual = $resultFacturaActual ? $resultFacturaActual->fetch_assoc() : null;
        $numeroFacturaActual = $rowFacturaActual['numero_factura'] ?? 0;

        if (!empty($numeroFacturaActual)) {
            $numeroFactura = $numeroFacturaActual;
        } else {
            $sqlNumFactura = "SELECT MAX(numero_factura) + 1 AS next_num FROM facturas";
            $resultNumFactura = $conex->query($sqlNumFactura);
            if ($resultNumFactura && $resultNumFactura->num_rows > 0) {
                $rowNumFactura = $resultNumFactura->fetch_assoc();
                $numeroFactura = $rowNumFactura['next_num'] ?? 1;
            } else {
                $numeroFactura = 1;
            }

            $fechaFactura = date('Y-m-d');
        }
    }

    $id_factura = $values['id_factura'];

    $sql = "UPDATE facturas SET
                numero_factura = '$numeroFactura',
                codigo_cliente = '{$values['codigoCliente']}',
                id_almacen = '{$values['almacen']}',
                id_sub_almacen = '{$values['sub_almacen']}',
                tarifa_activa = '{$values['tarifa']}',
                forma_pago = '{$values['formapago']}',
                id_vendedor = '{$values['vendedor']}',
                iva = '{$values['iva']}',
                fecha = '$fechaFactura',
                estado = '{$values['estado']}',
                notas = '{$values['notas']}',
                total = '{$values['total']}',
                vmat = '{$values['subtotal']}',
                vmano = '{$values['mano_obra']}',
                vdto = '{$values['descuentos']}',
                viva = '{$values['viva']}',
                vbase = '{$values['base']}'
            WHERE id_factura = '$id_factura'";
    $resultActualizar = $conex->query($sql);

    if ($resultActualizar) {
        echo json_encode(['success' => true, 'id_factura' => $id_factura, 'estado' => $values['estado'], 'numero_factura' => $numeroFactura]);
    } else {
        echo json_encode(['success' => false, 'error' => $conex->error]);
    }
}
