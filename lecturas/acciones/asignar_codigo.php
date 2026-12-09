<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

mysqli_set_charset($conex, "utf8");

$id_articulo = $_POST["id_articulo"];
$codigo = $_POST["codigo"];

$sql = "UPDATE articulos SET cod_barra = '$codigo' WHERE id_articulo = '$id_articulo'";
$resultado = mysqli_query($conex, $sql);

if ($resultado) {
    echo json_encode(["success" => true, "message" => "Codigo asignado correctamente"]);
} else {
    echo json_encode(["success" => false, "message" => "Error al asignar codigo"]);
}