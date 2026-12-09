<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idSubFamilia = $_REQUEST["id_sub_familia"];
$nombre = $_REQUEST["nombre"];
$idFamilia = $_REQUEST["familia"];

$sqlInsertar = "UPDATE sub_familia SET id_familia='$idFamilia', nombre='$nombre' WHERE id_sub_familia='$idSubFamilia'";

$resultInsertar = mysqli_query($conexion, $sqlInsertar);