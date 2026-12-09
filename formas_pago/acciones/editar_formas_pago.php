<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idFormaPago = $_REQUEST["forma_pago"];
$nombre = $_REQUEST["nombre"];
$veces = $_REQUEST["veces"];
$p1 = $_REQUEST["p1"];
$p2 = $_REQUEST["p2"];
$p3 = $_REQUEST["p3"];
$p4 = $_REQUEST["p4"];
$p5 = $_REQUEST["p5"];
$p6 = $_REQUEST["p6"];

$sqlInsertar = "UPDATE formas_pago SET nombre='$nombre',veces=$veces,p1=$p1, p2=$p2, p3=$p3, p4=$p4, p5=$p5, p6=$p6 WHERE forma_pago='$idFormaPago'";

$resultInsertar = mysqli_query($conexion, $sqlInsertar);