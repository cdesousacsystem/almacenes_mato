<?php
// Crea un albarán vacío para el cliente (botón "Nuevo Albarán" de la ficha del cliente)
session_start();
require_once "../../includes/conex.php";
require_once "../../clientes/acciones/datos_nuevo_documento.php";

$d = datosNuevoDocumentoCliente($conex, $_REQUEST['codigo_cliente'] ?? '', 'un albarán');
if (!$d['ok']) {
    echo json_encode(['success' => false, 'message' => $d['message']]);
    exit;
}

$numero = siguienteNumeroDocumento($conex, 'albaranes', 'numero_albaran');
date_default_timezone_set('Europe/Madrid');
$hora = date('H:i:s');

// iva_incluido no se indica: queda en NO (valor por defecto de la columna)
$sql = "INSERT INTO albaranes (
            numero_albaran, fecha, hora, codigo_cliente, id_almacen, id_sub_almacen, tarifa_activa,
            forma_pago, id_vendedor, iva, ejercicio_contable, estado, notas, total, contado,
            vmat, vmano, vdto, viva, vbase
        ) VALUES (
            '$numero', '{$d['fecha']}', '$hora', '{$d['codigo_cliente']}', '{$d['id_almacen']}', '{$d['id_sub_almacen']}', '{$d['tarifa']}',
            '{$d['forma_pago']}', '{$d['id_vendedor']}', '{$d['iva']}', '{$d['ejercicio']}', 'abierto', '', '0', '{$d['contado']}',
            '0', '0', '0', '0', '0'
        )";

if (mysqli_query($conex, $sql)) {
    echo json_encode(['success' => true, 'id_albaran' => mysqli_insert_id($conex)]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al crear el albarán']);
}
