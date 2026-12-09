<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$compras = $_REQUEST['compras'];
$descuentos = $_REQUEST['descuentos'];
$portes = $_REQUEST['portes'];
$cargos = $_REQUEST['cargos'];
$punto_verde = $_REQUEST['punto_verde'];
$caja = $_REQUEST['caja'];
$ret_irpf = $_REQUEST['ret_irpf'];
$reducido = $_REQUEST['reducido'];
$normal  = $_REQUEST['normal'];
$super_reducido = $_REQUEST['super_reducido'];
$agricola = $_REQUEST['agricola'];
$iva_5 = $_REQUEST['iva_5'];
$reducido_2 = $_REQUEST['reducido_2'];
$normal_2 = $_REQUEST['normal_2'];
$super_reducido_2 = $_REQUEST['super_reducido_2'];
$agricola_2 = $_REQUEST['agricola_2'];
$rec_eq_5 = $_REQUEST['rec_eq_5'];

$sql = "UPDATE cuentas_enlace_proveedor SET compras = '$compras', descuentos = '$descuentos', portes = '$portes', 
                                   cargos = '$cargos', punto_verde = '$punto_verde', caja = '$caja', ret_irpf = '$ret_irpf',
                                   reducido = '$reducido', normal = '$normal', super_reducido = '$super_reducido',
                                   agricola = '$agricola', iva_5 = '$iva_5', reducido_2 = '$reducido_2',
                                   normal_2 = '$normal_2', super_reducido_2 = '$super_reducido_2', 
                                   agricola_2 = '$agricola_2', rec_eq_5 = '$rec_eq_5' WHERE id = '1'";
if ($conexion->query($sql) === TRUE) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Error en la base de datos: " . $conexion->error]);
}