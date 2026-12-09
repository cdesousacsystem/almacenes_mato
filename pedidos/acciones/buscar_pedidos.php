<?php
require_once "../../includes/conex.php";

$numero = $_REQUEST["numero"];
$proveedor = $_REQUEST["proveedor"];

// Buscar albaranes con el número especificado
$sql = "SELECT * FROM albaranes_pedidos WHERE numero_albaran='$numero'";
$result = $conex->query($sql);

if ($result->num_rows > 0) {
    $sumaTotal = 0;
    $pedido = "";

    // Recorrer todos los albaranes asociados
    while ($row = $result->fetch_array()) {
        $idPedido = $row['id_pedido'];

        // Comprobar que el pedido pertenece al proveedor especificado
        $sqlPedido = "SELECT iva, codigo_proveedor FROM pedidos WHERE id_pedido='$idPedido'";
        $resultPedido = $conex->query($sqlPedido);

        if ($resultPedido->num_rows > 0) {
            $rowPedido = $resultPedido->fetch_assoc();

            // Validar que el proveedor coincida
            if ($rowPedido['codigo_proveedor'] == $proveedor) {
                // Calcular el total del pedido
                $sqlDetalles = "SELECT * FROM pedidos_det WHERE id_pedido = '$idPedido'";
                $resultDetalles = $conex->query($sqlDetalles);
                $sumaImportes = 0;

                while ($rowDetalles = $resultDetalles->fetch_array()) {
                    $sumaImportes += $rowDetalles['importe'];
                }

                $iva = $rowPedido['iva'] / 100;
                $totalPedido = $sumaImportes + ($sumaImportes * $iva);

                // Acumular el total y registrar el ID del pedido procesado
                $sumaTotal += $totalPedido;
                $pedido = $idPedido;
            }
        }
    }

    // Verificar si se procesó algún pedido válido
    if (!empty($pedido)) {
        echo json_encode(array('success' => true, 'total' => number_format($sumaTotal, 2), 'id_pedido' => $pedido));
    } else {
        // Si no hay pedidos válidos
        echo json_encode(array('success' => false, 'message' => 'No hay pedidos para el proveedor especificado.'));
    }
} else {
    echo json_encode(array('success' => false, 'message' => 'No se encontraron albaranes con el número especificado.'));
}
?>
