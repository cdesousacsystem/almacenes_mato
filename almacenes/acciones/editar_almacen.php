<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idAlmacen = $_REQUEST["id_sub_almacen"];
$nombre = $_REQUEST["nombre"];
$descripcion = $_REQUEST["obs"];

$sqlInsertar = "UPDATE sub_almacenes SET nombre='$nombre', obs='$descripcion' WHERE id_sub_almacen='$idAlmacen'";

$resultInsertar = mysqli_query($conexion, $sqlInsertar);