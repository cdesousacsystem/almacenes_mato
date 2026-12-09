<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

mysqli_set_charset($conex, "utf8");

$html_content = "";

$sql = "SELECT * FROM lecturas";
$resultado = mysqli_query($conex, $sql);
if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $html_content .= '<div class="stock-item">';
        $html_content .= '<div class="stock-item-info">';
        $html_content .= '<div class="stock-item-barcode">Código: '. $row["codigo_barras"] .'</div>';
        $html_content .= '<div class="stock-item-quantity">'. $row["cantidad"] . ' unidades</div>';
        $html_content .= '</div>';
        $html_content .= '<button class="stock-item-delete" onclick="deleteFromUI('. $row["id"] .')">Eliminar</button>';
        $html_content .= '</div>';
    }
} else {
    $html_content = '<div class="empty-state">Sin artículos agregados</div>';
}

echo json_encode(['html' => $html_content]);