<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";
//control de errores

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

$values = [
    'id_factura' => $_POST['id_factura'] ?? '',
    'codigoCliente' => $_POST['codigo_cliente'],
    'fecha' => $_POST['fecha'],
    'iva' => $_POST['iva'],
    'cif' => $_POST['cif'],
    'telefono' => $_POST['telefono'],
    'vendedor' => $_POST['id_vendedor'],
    'forma_pago' => $_POST['forma_pago'],
    'estado' => $_POST['estado'],
    'tarifa' => $_POST['tarifa_activa'],
    'almacen' => $_POST['id_almacen'],
    'sub_almacen' => $_POST['id_sub_almacen'],
    'notas' => $_POST['notas'],
    'recibo' => $_POST['recibo'],
    'total' => $_POST['total']
];

if (!isset($values['codigoCliente']) || !isset($values['iva']) || !isset($values['cif'])) {
    echo json_encode(['success' => false]);
} else {
    $sql = "UPDATE facturas_rect SET
                fecha = '{$values['fecha']}',
                codigo_cliente = '{$values['codigoCliente']}',
                id_almacen = '{$values['almacen']}',
                id_sub_almacen = '{$values['sub_almacen']}',
                tarifa_activa = '{$values['tarifa']}',
                forma_pago = '{$values['forma_pago']}',
                id_vendedor = '{$values['vendedor']}',
                iva = '{$values['iva']}',
                estado = '{$values['estado']}',
                recibo = '{$values['cerrado']}',
                notas = '{$values['notas']}',
                total = '{$values['total']}'
            WHERE id_factura = '{$values['id_factura']}'";
    $resultActualizar = $conex->query($sql);

    if ($resultActualizar) {
        echo json_encode(['success' => true, 'estado' => $values['estado'], 'id_factura' => $values['id_factura']]);
    } else {
        echo json_encode(['success' => false, 'error' => $conex->error]);
    }
}

