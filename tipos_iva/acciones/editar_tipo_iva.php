<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idTipoIva = $_REQUEST["id_iva"];
$descripcion = $_REQUEST["descripcion"];
$valor = $_REQUEST["valor"];
$recargo = $_REQUEST["recargo"];

$sqlInsertar = "UPDATE tipos_iva SET descripcion='$descripcion', valor=$valor, recargo=$recargo WHERE id_iva='$idTipoIva'";

$resultInsertar = mysqli_query($conexion, $sqlInsertar);