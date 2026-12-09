<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

mysqli_set_charset($conex, "utf8");

$item = json_decode($_POST['item'], true);
$sql = "INSERT INTO lecturas (codigo_barras, cantidad) VALUES ('" . $item['barcode'] . "', ". $item['quantity'] .")";
$result = mysqli_query($conex, $sql);
if ($result) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}