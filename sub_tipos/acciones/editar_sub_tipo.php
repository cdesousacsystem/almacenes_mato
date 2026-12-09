<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idSubTipo = $_REQUEST["id_sub_tipo"];
$nombre = $_REQUEST["nombre"];
$idTipo = $_REQUEST["tipo"];
$descripcion = $_REQUEST["descripcion"];

$sqlInsertar = "UPDATE sub_tipo SET id_tipo='$idTipo', nombre='$nombre', descripcion='$descripcion' WHERE id_sub_tipo='$idSubTipo'";

$resultInsertar = mysqli_query($conexion, $sqlInsertar);