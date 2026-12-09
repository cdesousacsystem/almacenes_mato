<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idTipoCliente = $_REQUEST["id_tipo_cliente"];
$nombre = $_REQUEST["nombre"];
$descripcion = $_REQUEST["descripcion"];

$sqlInsertar = "UPDATE tipos_cliente SET nombre='$nombre', descripcion='$descripcion' WHERE id_tipo_cliente='$idTipoCliente'";

$resultInsertar = mysqli_query($conexion, $sqlInsertar);