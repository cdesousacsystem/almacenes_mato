<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

mysqli_set_charset($conex, "utf8");

$values = [
    'codigoCliente' => $_POST['codigo_cliente'],
    'fecha' => $_POST['fecha'],
    'iva' => $_POST['iva'],
    'almacen' => $_POST['id_almacen'],
    'sub_almacen' => $_POST['id_sub_almacen'],
    'vendedor' => $_POST['id_vendedor'],
    'forma_pago' => $_POST['forma_pago'],
    'estado' => $_POST['estado'],
    'tarifa' => $_POST['tarifa_activa'],
    'notas' => $_POST['notas']
];

$ejercicio = date('Y');

//COMPROBAMOS EL ULTIMO NUMERO ANTES DE INSERTAR
$sqlUltimoNumero = "SELECT numero_borrador FROM facturas ORDER BY numero_borrador DESC LIMIT 1";
$resultadoUltimoNumero = $conex->query($sqlUltimoNumero);
if ($resultadoUltimoNumero->num_rows > 0) {
    $filaUltimoNumero = $resultadoUltimoNumero->fetch_assoc();
    $ultimoNumero = $filaUltimoNumero['numero_borrador'] + 1;
} else {
    $ultimoNumero = 1;
}

//si cliente o iva vienen vacios, no se puede crear el presupuesto
if (empty($values['codigoCliente']) || !isset($values['iva']) || !isset($values['sub_almacen']) || empty($values['sub_almacen'])) {
    echo json_encode(['success' => false]);
} else {
    // Construimos la consulta SQL
    $sql = "INSERT INTO facturas (
                id_verifactu,
                numero_factura,
                numero_borrador,
                fecha,
                codigo_cliente,
                id_almacen,
                id_sub_almacen,
                tarifa_activa,
                forma_pago,
                id_vendedor,
                iva,
                estado,
                notas,
                ejercicio_contable,
                viva,
                vdto,
                vbase,
                total,
                vmano,
                vmat
            ) VALUES (
                '0',
                '0',
                '$ultimoNumero',
                '{$values['fecha']}',
                '{$values['codigoCliente']}',
                '{$values['almacen']}',
                '{$values['sub_almacen']}',
                '{$values['tarifa']}',
                '{$values['forma_pago']}',
                '{$values['vendedor']}',
                '{$values['iva']}',
                '{$values['estado']}',
                '{$values['notas']}',
                '$ejercicio',
                '0',
                '0',
                '0',
                '0',
                '0',
                '0'
            )";

    $resultInsertar = $conex->query($sql);
    if ($resultInsertar) {
        // Obtener el ID del último registro insertado
        $ultimoId = strval(mysqli_insert_id($conex));
        echo json_encode(['success' => true, "ultimoId" => $ultimoId]);
    } else {
        echo json_encode(['success' => false, 'error' => $conex->error]);
    }
} 
