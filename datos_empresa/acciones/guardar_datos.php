<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$ejercicio = $_REQUEST['ejercicio'];
$nombre_comercial = $_REQUEST['nombre_comercial'];
$nombre_fiscal = $_REQUEST['nombre_fiscal'];
$cif = $_REQUEST['cif'];
$iban = $_REQUEST['iban'];
$direccion = $_REQUEST['direccion'];
$cp = $_REQUEST['cp'];
$provincia = $_REQUEST['provincia'];
$poblacion = $_REQUEST['poblacion'];
$telefono = $_REQUEST['telefono'];
$movil = $_REQUEST['movil'];
$fax = $_REQUEST['fax'];
$web = $_REQUEST['web'];
$email = $_REQUEST['email'];
$iva = $_REQUEST['iva'];

$sql = "UPDATE generales SET ejercicio = '$ejercicio', nombre_comercial = '$nombre_comercial', nombre_fiscal = '$nombre_fiscal', cif = '$cif', iban = '$iban', direccion = '$direccion', cp = '$cp', provincia = '$provincia', poblacion = '$poblacion', telefono = '$telefono', movil = '$movil', fax = '$fax', web = '$web', email = '$email', session_iva = '$iva' WHERE id_general = '1'";
$result = mysqli_query($conexion, $sql);