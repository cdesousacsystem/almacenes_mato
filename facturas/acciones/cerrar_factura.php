<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";
//control de errores

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

$id = $_POST['id_factura'];

$sql = "UPDATE facturas SET estado = 'cerrado' WHERE id_factura = '{$id}'";
$resultActualizar = $conex->query($sql);

//le asignamos un numero de factura
$sqlNumFactura = "SELECT MAX(numero_factura) + 1 AS next_num FROM facturas";
$resultNumFactura = $conex->query($sqlNumFactura);
if ($resultNumFactura && $resultNumFactura->num_rows > 0) {
    $rowNumFactura = $resultNumFactura->fetch_assoc();
    $numero_factura = $rowNumFactura['next_num'] ?? 1;
} else {
    $numero_factura = 1; // Default if query fails or no row found
}

$sqlActualizarNumero = "UPDATE facturas SET numero_factura = '{$numero_factura}', fecha  = '" . date('Y-m-d') . "'
                            WHERE id_factura = '{$id}'";
$resultActualizarNumero = $conex->query($sqlActualizarNumero);

if ($resultActualizar && $resultActualizarNumero) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $conex->error]);
}


