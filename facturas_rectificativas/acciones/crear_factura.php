<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

mysqli_set_charset($conex, "utf8");
//si viene vacio id_vendedor poner ""
$_POST['id_vendedor'] = isset($_POST['id_vendedor']) ? $_POST['id_vendedor'] : '';

$values = [
    'numeroBorrador' => $_POST['numero_factura'],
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
    'ejercicio' => date('Y')
];

//COMPROBAMOS SI EL ULTIMO NUMERO SIGUE SIENDO EL MISMO ANTES DE INSERTAR
$sqlUltimoNumero = "SELECT numero_factura FROM facturas_rect ORDER BY numero_factura DESC LIMIT 1";
$resultadoUltimoNumero = $conex->query($sqlUltimoNumero);
$filaUltimoNumero = $resultadoUltimoNumero->fetch_assoc();
$ultimoNumero = $filaUltimoNumero['numero_factura'] + 1;

if ($ultimoNumero != $values['numeroBorrador']) {
    $values['numeroBorrador'] = $ultimoNumero;
}

//si cliente o iva vienen vacios, no se puede crear el presupuesto
if (empty($values['codigoCliente']) || !isset($values['iva']) || empty($values['cif'])) {
    echo json_encode(['success' => false]);
} else {
    // Construimos la consulta SQL
    $sql = "INSERT INTO facturas_rect (
                      origen,
                      numero_factura,
                      fecha,
                      codigo_cliente,
                      id_almacen,
                      id_sub_almacen,
                      tarifa_activa,
                      forma_pago,
                      dto,
                      id_vendedor,
                      iva,
                      ejercicio_contable,
                      estado,
                      notas,
                      recibo,
                      total
                  ) VALUES (
                    '',
                    '{$values['numeroBorrador']}',
                    '{$values['fecha']}',
                    '{$values['codigoCliente']}',
                    '{$values['almacen']}',
                    '{$values['sub_almacen']}',
                    '{$values['tarifa']}',
                    '{$values['forma_pago']}',
                    '0',
                    '{$values['vendedor']}',
                    '{$values['iva']}',
                    '{$values['ejercicio']}',
                    '{$values['estado']}',
                    '{$values['notas']}',
                    '',
                    '0'
                )";
    $resultInsertar = $conex->query($sql);
    if ($resultInsertar) {
        // Obtener el ID del último registro insertado
        $ultimoId = strval(mysqli_insert_id($conex));

        echo json_encode(['success' => true, 'ultimoId' => $ultimoId]);
    } else {
        echo json_encode(['success' => false, 'error' => $conex->error]);
    }
} 
