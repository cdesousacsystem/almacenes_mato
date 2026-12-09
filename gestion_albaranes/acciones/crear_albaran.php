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
    'formapago' => $_POST['forma_pago'],
    'estado' => $_POST['estado'],
    'tarifa' => $_POST['tarifa_activa'],
    'contado' => $_POST['contado'],
    'notas' => $_POST['notas']
];

//COMPROBAMOS EL ULTIMO NUMERO ANTES DE INSERTAR
$sqlUltimoNumero = "SELECT numero_albaran FROM albaranes ORDER BY numero_albaran DESC LIMIT 1";
$resultadoUltimoNumero = $conex->query($sqlUltimoNumero);
if ($resultadoUltimoNumero->num_rows > 0) {
    $filaUltimoNumero = $resultadoUltimoNumero->fetch_assoc();
    $ultimoNumero = $filaUltimoNumero['numero_albaran'] + 1;
} else {
    $ultimoNumero = 1;
}

date_default_timezone_set('Europe/Madrid');
$hora = date('H:i:s');

//si cliente o iva vienen vacios, no se puede crear el albaran
if (empty($values['codigoCliente']) || !isset($values['iva'])) {
    echo json_encode(['success' => false, 'mensaje' => 'Rellene los campos']);
} else {
// Construimos la consulta SQL
    $sql = "INSERT INTO albaranes 
            (
                numero_albaran,
                fecha,
                hora,
                codigo_cliente,
                id_almacen,
                id_sub_almacen,
                tarifa_activa,
                forma_pago,
                id_vendedor,
                iva,
                ejercicio_contable,
                estado,
                notas,
                total,
                contado,
                vmat,
                vmano,
                vdto,
                viva,
                vbase
            ) VALUES (
                '$ultimoNumero',
                '{$values['fecha']}',
                '$hora',
                '{$values['codigoCliente']}',
                '{$values['almacen']}',
                '{$values['sub_almacen']}',
                '{$values['tarifa']}',
                '{$values['formapago']}',
                '{$values['vendedor']}',
                '{$values['iva']}',
                '" . date('Y') . "',
                '{$values['estado']}',
                '{$values['notas']}',
                '0',
                '{$values['contado']}',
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
        echo json_encode(['success' => true, 'ultimoId' => $ultimoId]);
    } else {
        echo json_encode(['success' => false, 'mensaje' => 'Error al insertar el albaran']);
    }
}
