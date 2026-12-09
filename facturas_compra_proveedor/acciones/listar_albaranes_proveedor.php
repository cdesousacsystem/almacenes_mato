<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

mysqli_set_charset($conex, "utf8");

$idProveedor = $_POST['id_proveedor'] ?? '';
$idPago = $_POST['id_pago'] ?? '';
$htmlContent = "";

$condicionFacturado = "facturado != 'si' OR facturado IS NULL OR facturado = ''";
if ($idPago !== '') {
    $condicionFacturado .= " OR id_pago = '$idPago'";
}

$sqlAlbaranes = "SELECT
                    id,
                    numero_albaran,
                    total_albaran,
                    fecha,
                    id_pedido,
                    id_pago
                FROM albaranes_pedidos
                WHERE codigo_proveedor = '$idProveedor'
                    AND ($condicionFacturado)
                ORDER BY fecha DESC, id DESC";
$resultadoAlbaranes = mysqli_query($conex, $sqlAlbaranes);

if ($resultadoAlbaranes) {
    while ($filaAlbaran = mysqli_fetch_array($resultadoAlbaranes)) {
        $checked = $idPago !== '' && $filaAlbaran['id_pago'] == $idPago ? 'checked' : '';
        $total = number_format((float)$filaAlbaran['total_albaran'], 2, '.', '');
        $fecha = $filaAlbaran['fecha'] != '0000-00-00' ? formatearFechaDmy($filaAlbaran['fecha']) : '';

        $htmlContent .= "<tr>";
        $htmlContent .= "<td><input type='checkbox' class='check-albaran-proveedor' value='" . $filaAlbaran['id'] . "' data-total='" . $total . "' onchange='actualizarTotalAlbaranes()' $checked></td>";
        $htmlContent .= "<td>" . htmlspecialchars($filaAlbaran['numero_albaran'], ENT_QUOTES, 'UTF-8') . "</td>";
        $htmlContent .= "<td>" . $total . "€</td>";
        $htmlContent .= "<td>" . $fecha . "</td>";
        $htmlContent .= "</tr>";
    }

    if ($htmlContent === "") {
        $htmlContent = "<tr><td colspan='5' class='text-center'>No hay albaranes pendientes para este proveedor.</td></tr>";
    }

    echo json_encode(['success' => true, 'html' => $htmlContent]);
} else {
    echo json_encode(['success' => false, 'message' => $conex->error]);
}
