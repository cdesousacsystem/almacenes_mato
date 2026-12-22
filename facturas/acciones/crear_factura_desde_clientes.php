<?php
// Crea una factura en borrador para el cliente (botón "Nueva Factura" de la ficha del cliente)
session_start();
require_once "../../includes/conex.php";
require_once "../../clientes/acciones/datos_nuevo_documento.php";

$d = datosNuevoDocumentoCliente($conex, $_REQUEST['codigo_cliente'] ?? '', 'una factura');
if (!$d['ok']) {
    echo json_encode(['success' => false, 'message' => $d['message']]);
    exit;
}

// Como el botón "Nueva factura": se crea en borrador, con número de borrador; el número de factura se da al cerrarla
$numeroBorrador = siguienteNumeroDocumento($conex, 'facturas', 'numero_borrador');

$sql = "INSERT INTO facturas (
            id_verifactu, numero_factura, numero_borrador, fecha, codigo_cliente, id_almacen, id_sub_almacen,
            tarifa_activa, forma_pago, id_vendedor, iva, estado, notas, ejercicio_contable,
            viva, vdto, vbase, total, vmano, vmat
        ) VALUES (
            '0', '0', '$numeroBorrador', '{$d['fecha']}', '{$d['codigo_cliente']}', '{$d['id_almacen']}', '{$d['id_sub_almacen']}',
            '{$d['tarifa']}', '{$d['forma_pago']}', '{$d['id_vendedor']}', '{$d['iva']}', 'abierto', '', '{$d['ejercicio']}',
            '0', '0', '0', '0', '0', '0'
        )";

if (mysqli_query($conex, $sql)) {
    echo json_encode(['success' => true, 'id_factura' => mysqli_insert_id($conex)]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al crear la factura']);
}
