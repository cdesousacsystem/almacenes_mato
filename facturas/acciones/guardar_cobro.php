<?php
include_once '../../includes/conex.php';

// Verificar conexión
if ($conex->connect_error) {
    die("Conexión fallida: " . $conex->connect_error);
}

// Obtener datos del POST
$cobros = $_POST['cobros'];

// Asignar valores a la consulta
$id_factura = $_POST['id_factura'];
$numero_factura = $_POST['numero_factura'];
$codigo_cliente = $_POST['codigo_cliente'];

$fecha_cobro_1 = $cobros[0]['fecha'] ?? null;
$valor_cobro_1 = $cobros[0]['valor'] ?? null;
$recibido1 = $cobros[0]['recibido'] ?? null;

$fecha_cobro_2 = $cobros[1]['fecha'] ?? null;
$valor_cobro_2 = $cobros[1]['valor'] ?? null;
$recibido2 = $cobros[1]['recibido'] ?? null;

$fecha_cobro_3 = $cobros[2]['fecha'] ?? null;
$valor_cobro_3 = $cobros[2]['valor'] ?? null;
$recibido3 = $cobros[2]['recibido'] ?? null;

$fecha_cobro_4 = $cobros[3]['fecha'] ?? null;
$valor_cobro_4 = $cobros[3]['valor'] ?? null;
$recibido4 = $cobros[3]['recibido'] ?? null;

$fecha_cobro_5 = $cobros[4]['fecha'] ?? null;
$valor_cobro_5 = $cobros[4]['valor'] ?? null;
$recibido5 = $cobros[4]['recibido'] ?? null;

$fecha_cobro_6 = $cobros[5]['fecha'] ?? null;
$valor_cobro_6 = $cobros[5]['valor'] ?? null;
$recibido6 = $cobros[5]['recibido'] ?? null;

// Preparar la consulta SQL con ON DUPLICATE KEY UPDATE
$sql = "INSERT INTO cobros_facturas (
    id_factura, numero_factura, codigo_cliente, 
    fecha_cobro_1, valor_cobro_1, recibido1, 
    fecha_cobro_2, valor_cobro_2, recibido2, 
    fecha_cobro_3, valor_cobro_3, recibido3, 
    fecha_cobro_4, valor_cobro_4, recibido4, 
    fecha_cobro_5, valor_cobro_5, recibido5, 
    fecha_cobro_6, valor_cobro_6, recibido6
) VALUES (
    '$id_factura', '$numero_factura', '$codigo_cliente', 
    '$fecha_cobro_1', '$valor_cobro_1', '$recibido1', 
    '$fecha_cobro_2', '$valor_cobro_2', '$recibido2', 
    '$fecha_cobro_3', '$valor_cobro_3', '$recibido3', 
    '$fecha_cobro_4', '$valor_cobro_4', '$recibido4', 
    '$fecha_cobro_5', '$valor_cobro_5', '$recibido5', 
    '$fecha_cobro_6', '$valor_cobro_6', '$recibido6'
)
ON DUPLICATE KEY UPDATE 
    codigo_cliente = VALUES(codigo_cliente),
    fecha_cobro_1 = VALUES(fecha_cobro_1),
    valor_cobro_1 = VALUES(valor_cobro_1),
    recibido1 = VALUES(recibido1),
    fecha_cobro_2 = VALUES(fecha_cobro_2),
    valor_cobro_2 = VALUES(valor_cobro_2),
    recibido2 = VALUES(recibido2),
    fecha_cobro_3 = VALUES(fecha_cobro_3),
    valor_cobro_3 = VALUES(valor_cobro_3),
    recibido3 = VALUES(recibido3),
    fecha_cobro_4 = VALUES(fecha_cobro_4),
    valor_cobro_4 = VALUES(valor_cobro_4),
    recibido4 = VALUES(recibido4),
    fecha_cobro_5 = VALUES(fecha_cobro_5),
    valor_cobro_5 = VALUES(valor_cobro_5),
    recibido5 = VALUES(recibido5),
    fecha_cobro_6 = VALUES(fecha_cobro_6),
    valor_cobro_6 = VALUES(valor_cobro_6),
    recibido6 = VALUES(recibido6)";

// Ejecutar la consulta
if ($conex->query($sql) === TRUE) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $conex->error]);
}

// Cerrar la conexión
$conex->close();
?>
