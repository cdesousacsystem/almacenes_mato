<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idManoObra = $_REQUEST["id_mano_obra"];
$nombre = $_REQUEST["nombre"];
$descripcion = $_REQUEST["descripcion"];
$valor = $_REQUEST["valor"];

$sqlInsertar = "UPDATE mano_obra SET nombre='$nombre', descripcion='$descripcion', valor=$valor WHERE id_mano_obra='$idManoObra'";

$resultInsertar = mysqli_query($conexion, $sqlInsertar);