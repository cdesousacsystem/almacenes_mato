<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

mysqli_set_charset($conex, "utf8");

$id = $_REQUEST["id"];

$sql = "DELETE FROM lecturas WHERE id = '$id'";
$resultado = mysqli_query($conex, $sql);

if ($resultado) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}