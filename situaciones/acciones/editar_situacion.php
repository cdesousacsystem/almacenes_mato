<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idSituacion = $_REQUEST["id_situacion"];
$nombre = $_REQUEST["nombre"];
$descripcion = $_REQUEST["descripcion"];

$sqlInsertar = "UPDATE situaciones SET nombre='$nombre', descripcion='$descripcion' WHERE id_situacion='$idSituacion'";

$resultInsertar = mysqli_query($conexion, $sqlInsertar);