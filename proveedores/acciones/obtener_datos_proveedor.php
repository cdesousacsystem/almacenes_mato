<?php
require_once "../../includes/conex.php";

$id = $_REQUEST["id"];
$fecha = $_REQUEST["fecha"];

// Obtener la forma de pago del proveedor
$sql = "SELECT forma_pago FROM proveedores WHERE codigo_proveedor = '$id'";
$result = $conex->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $forma_pago = $row['forma_pago'];

    // Obtener los detalles de la forma de pago
    $sqlFp = "SELECT * FROM formas_pago WHERE forma_pago = '$forma_pago'";
    $resultFp = $conex->query($sqlFp);

    if ($resultFp->num_rows > 0) {
        $rowFp = $resultFp->fetch_assoc();
        $veces = (int)$rowFp['veces']; // Número de vencimientos

        // Array para almacenar las fechas de vencimiento
        $fechas_vencimiento = [];

        // Calcular las fechas de vencimiento
        for ($i = 1; $i <= $veces; $i++) {
            $dias_vencimiento = (int)$rowFp["p$i"]; // Obtener los días de vencimiento (p1, p2, ..., p6)

            // Calcular la nueva fecha sumando los días
            $nueva_fecha = date('Y-m-d', strtotime("+$dias_vencimiento days", strtotime($fecha)));

            // Guardar la fecha en el array
            $fechas_vencimiento["fecha_vencimiento_$i"] = $nueva_fecha;
        }

        // Enviar las fechas de vencimiento como respuesta JSON
        echo json_encode(array('success' => true, 'fechas_vencimiento' => $fechas_vencimiento));
    } else {
        // Error si no se encuentra la forma de pago
        echo json_encode(array('success' => false, 'message' => 'No se encontraron detalles para la forma de pago.'));
    }
} else {
    // Error si no se encuentra el proveedor
    echo json_encode(array('success' => false, 'message' => 'No se encontró el proveedor.'));
}
?>
