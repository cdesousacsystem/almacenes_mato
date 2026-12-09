<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idFamilia = $_REQUEST["id_familia"];
$nombre = $_REQUEST["nombre"];
$descripcion = $_REQUEST["descripcion"];
$gama = $_REQUEST["gama"];

$sqlInsertar = "UPDATE familias SET nombre='$nombre', descripcion='$descripcion', id_gama='$gama' WHERE id_familia='$idFamilia'";

$resultInsertar = mysqli_query($conexion, $sqlInsertar);