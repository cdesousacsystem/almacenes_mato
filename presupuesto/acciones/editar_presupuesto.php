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
    'total' => $_POST['total'],
    'iva_incluido' => (isset($_POST['iva_incluido']) && $_POST['iva_incluido'] === '1') ? 1 : 0
];

$estado = $values['estado'];

// Un presupuesto con precios IVA incluido no puede llevar recargo de equivalencia (el recargo sale del cliente)
$clienteConRecargo = false;
if ($values['iva_incluido'] === 1 && !empty($values['codigoCliente'])) {
    $codigoClienteRecargo = mysqli_real_escape_string($conex, $values['codigoCliente']);
    $resultadoRecargo = $conex->query("SELECT recargo FROM clientes WHERE codigo_cliente = '$codigoClienteRecargo'");
    $filaRecargo = $resultadoRecargo ? $resultadoRecargo->fetch_assoc() : null;
    $clienteConRecargo = $filaRecargo && $filaRecargo['recargo'] === 'si';
}

if (!isset($values['codigoCliente']) || !isset($values['iva'])) {
    echo json_encode(['success' => false, 'mensaje' => 'Rellene los campos obligatorios']);
} elseif ($clienteConRecargo) {
    echo json_encode(['success' => false, 'mensaje' => 'Este cliente tiene recargo de equivalencia: el presupuesto no puede ser IVA incluido']);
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
            vbase = '{$values['base']}',
            iva_incluido = '{$values['iva_incluido']}'
        WHERE id_presupuesto = '$id_presupuesto'";
    $resultActualizar = $conex->query($sql);

    if ($resultActualizar) {
        echo json_encode(['success' => true, 'id_presupuesto' => $id_presupuesto]);
    } else {
        echo json_encode(['success' => false, 'mensaje' => 'Error al guardar el presupuesto']);
    }
}

